<?php

/*
 * Teknoo Space.
 *
 * LICENSE
 *
 * This source file is subject to the 3-Clause BSD license
 * it is available in LICENSE file at the root of this package
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to richard@teknoo.software so we can send you a copy immediately.
 *
 *
 * @copyright   Copyright (c) EIRL Richard Déloge (https://deloge.io - richard@deloge.io)
 * @copyright   Copyright (c) SASU Teknoo Software (https://teknoo.software - contact@teknoo.software)
 *
 * @link        https://teknoo.software/applications/space Project website
 *
 * @license     http://teknoo.software/license/bsd-3         3-Clause BSD License
 * @author      Richard Déloge <richard@teknoo.software>
 */

declare(strict_types=1);

namespace Teknoo\Space\Tests\Behat;

use Behat\Behat\Context\Context;
use Behat\Hook\AfterScenario;
use Behat\Hook\BeforeScenario;
use Behat\Step\Given;
use Behat\Step\Then;
use DateTime;
use DateTimeInterface;
use DI\Container as DiContainer;
use Doctrine\ODM\MongoDB\Query\Query;
use Doctrine\ODM\MongoDB\Repository\DocumentRepository;
use Doctrine\Persistence\ObjectManager;
use phpseclib4\Crypt\RSA;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\MockObject\Generator\Generator;
use PHPUnit\Framework\MockObject\Rule\AnyInvokedCount as AnyInvokedCountMatcher;
use PHPUnit\TextUI\Configuration\Builder as PhpUnitConfigBuilder;
use Psr\Cache\CacheItemPoolInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Google\GoogleAuthenticatorInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\EventListener\MessageLoggerListener;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Process\Process;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\Router;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Teknoo\East\Common\Contracts\Object\ObjectInterface;
use Teknoo\East\Foundation\Liveness\TimeoutServiceInterface;
use Teknoo\East\Foundation\Time\DatesService;
use Teknoo\East\Paas\Contracts\Hook\HooksCollectionInterface;
use Teknoo\East\Paas\Infrastructures\Image\Contracts\ProcessFactoryInterface;
use Teknoo\East\Paas\Infrastructures\PhpSecLib\Configuration\Algorithm;
use Teknoo\East\Paas\Job\History\SerialGenerator;
use Teknoo\Space\Infrastructures\Symfony\Form\Type\Account\SpaceSubscriptionType;
use Teknoo\Space\Tests\Behat\Traits\ApiTrait;
use Teknoo\Space\Tests\Behat\Traits\AuthenticationTrait;
use Teknoo\Space\Tests\Behat\Traits\BrowserActionTrait;
use Teknoo\Space\Tests\Behat\Traits\BrowserCrawlingTrait;
use Teknoo\Space\Tests\Behat\Traits\BuilderTrait;
use Teknoo\Space\Tests\Behat\Traits\DashboardTrait;
use Teknoo\Space\Tests\Behat\Traits\DockerComposeTrait;
use Teknoo\Space\Tests\Behat\Traits\HistoryReaderTrait;
use Teknoo\Space\Tests\Behat\Traits\HttpTrait;
use Teknoo\Space\Tests\Behat\Traits\JwtTrait;
use Teknoo\Space\Tests\Behat\Traits\KubernetesTrait;
use Teknoo\Space\Tests\Behat\Traits\PasskeyTrait;
use Teknoo\Space\Tests\Behat\Traits\NotificationTrait;
use Teknoo\Space\Tests\Behat\Traits\PersistenceOperationTrait;
use Teknoo\Space\Tests\Behat\Traits\PersistenceStepsTrait;
use Teknoo\Space\Tests\Behat\Traits\WorkerTrait;
use Zenstruck\Messenger\Test\Transport\TestTransport;
use Zenstruck\Messenger\Test\Transport\TestTransportRegistry;

use function ceil;
use function file_exists;
use function gc_collect_cycles;
use function is_readable;
use function pcntl_alarm;
use function str_replace;
use function strtolower;

/**
 * @copyright Copyright (c) EIRL Richard Déloge (https://deloge.io - richard@deloge.io)
 * @copyright Copyright (c) SASU Teknoo Software (https://teknoo.software - contact@teknoo.software)
 * @author Richard Déloge <richard@teknoo.software>
 */
class SpaceContext implements Context
{
    use ApiTrait;
    use AuthenticationTrait;
    use BrowserActionTrait;
    use BrowserCrawlingTrait;
    use BuilderTrait;
    use DashboardTrait;
    use DockerComposeTrait;
    use HistoryReaderTrait;
    use HttpTrait;
    use JwtTrait;
    use KubernetesTrait;
    use NotificationTrait;
    use PasskeyTrait;
    use PersistenceOperationTrait;
    use PersistenceStepsTrait;
    use WorkerTrait;

    public const int STR_REPEAT_FOR_SIMULATION = 100000;

    private array $cookies = [];

    private string $clientIp = '127.0.0.1';

    private ?Request $request = null;

    private ?Response $response = null;

    private ?ContainerInterface $sfContainer = null;

    private ?ObjectManager $objectManager = null;

    /**
     * @var DocumentRepository[]
     */
    private array $repositories = [];

    /**
     * @var array<string, ObjectInterface>
     */
    private array $objects = [];

    /**
     * @var array<string, ObjectInterface>
     */
    private array $removedObjects = [];

    private ?string $currentUrl = null;

    /**
     * @var array<string, mixed>
     */
    private array $workMemory = [];

    private array $quotasAllowed = [];

    private string $quotasMode = '';

    private bool $jobsEnabled = false;

    private bool $exposeShortcutsEnabled = false;

    private bool $sharedVolumesEnabled = false;

    private string $defaultsMode = '';

    private bool $hasBeenRedirected = false;

    /**
     * First response of the last chain of redirections: the page it redirects to replaces its headers
     */
    private ?Response $redirection = null;

    private bool $isApiCall = false;

    private ?string $formName = null;

    private ?string $originalProjectName = null;

    private ?string $paasFile = null;

    private ?string $projectPrefix = null;

    public bool $slowBuilder = false;

    private bool $useHnc = false;

    private string $hncSuffix = '';

    private string $ingressProvider = '';

    private string $kubernetesVersionLevel = '1.30';

    private ?string $clusterGitVersion = null;

    private array $manifests = [];

    private array $deletedManifests = [];

    private ?string $jwtToken = null;

    private ?string $nextJwtToken = null;

    private ?DatesService $datesService = null;

    private ?DateTimeInterface $currentDate = null;

    private ?int $itemsPerPages = null;

    private ?HooksCollectionInterface $hookCollection = null;

    private ?string $apiPendingJobUrl = null;

    private bool $clearJobMemory = false;

    private string $messagePrivateKey = __DIR__ . '/../var/keys/messages/private.pem';

    private string $messagePublicKey = __DIR__ . '/../var/keys/messages/public.pem';

    private string $varPrivateKey = __DIR__ . '/../var/keys/variables/private.pem';

    private string $varPublicKey = __DIR__ . '/../var/keys/variables/public.pem';

    private readonly string $defaultClusterName;

    private readonly string $defaultClusterAddress;

    private static ?self $currentInstance = null;

    public readonly int $loopCountToWait;

    public function __construct(
        private readonly KernelInterface $kernel,
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly GoogleAuthenticatorInterface $authenticator,
        private readonly TranslatorInterface $translator,
        private readonly GetTokenStorageService $getTokenStorageService,
        private readonly TestTransportRegistry $testTransport,
        private readonly TimeoutServiceInterface $timeoutService,
        private readonly CacheItemPoolInterface $cacheExpiredLinks,
        private readonly NormalizerInterface $normalizer,
        private readonly ?MessageLoggerListener $messageLoggerListener,
        private readonly string $appHostname,
        string $defaultClusterName,
        private readonly string $defaultClusterType,
        string $defaultClusterAddress,
        int $timeoutSeconds,
    ) {
        $this->defaultClusterName = str_replace('Legacy ', '', $defaultClusterName);
        $this->defaultClusterAddress = str_replace('legacy-', '', $defaultClusterAddress);

        self::$currentInstance = $this;

        $this->calibration($timeoutSeconds);

        // Initialize PHPUnit Configuration Registry for Assert usage in Behat
        new PhpUnitConfigBuilder()->build([]);
    }

    private function calibration(int $timeoutSeconds): void
    {
        //Calibrates the number needed to simulate operations that are too long using str_repeat. Depending on the
        // machines, str_repeat can take more or less time and tests may fail.
        $t0 = microtime(true);
        for ($i = 0; $i < 100; ++$i) {
            $x = str_repeat('x', self::STR_REPEAT_FOR_SIMULATION);
        }

        $t1 = microtime(true);
        $duration = ($t1 - $t0) / 100;

        if (0.0 === $duration) {
            $duration = 1;
        }

        $timeoutMicroSecond = $timeoutSeconds * 1000000;
        $this->loopCountToWait = (int) (ceil($timeoutMicroSecond / $duration));
    }

    public static function current(): self
    {
        return self::$currentInstance;
    }

    public function kernel(): KernelInterface
    {
        return $this->kernel;
    }

    public function transportRegistry(): TestTransportRegistry
    {
        return $this->testTransport;
    }

    private function clear(): void
    {
        $this->request = null;
        $this->response = null;
        $this->sfContainer = null;
        $this->objectManager = null;
        $this->repositories = [];
        $this->objects = [];
        $this->removedObjects = [];
        $this->savedByTheLastRequest = [];
        $this->cookies = [];
        $this->clientIp = '127.0.0.1';
        $this->currentUrl = null;
        $this->workMemory = [];
        $this->quotasAllowed = [];
        $this->quotasMode = '';
        $this->ingressProvider = '';
        $this->defaultsMode = '';
        $this->hasBeenRedirected = false;
        $this->redirection = null;
        $this->formName = null;
        $this->originalProjectName = null;
        $this->paasFile = null;
        $this->composeExpectedDirectory = null;
        $this->composeNetworkInternal = false;
        $this->slowBuilder = false;
        $this->useHnc = false;
        $this->hncSuffix = '';
        $this->kubernetesVersionLevel = '1.30';
        $this->clusterGitVersion = null;
        $this->manifests = [];
        $this->deletedManifests = [];
        $this->projectPrefix = null;
        $this->datesService = null;
        $this->currentDate = null;
        Query::$testsContext = $this;
        Query::$testsObjectManager = null;
        $this->hookCollection = null;
        $this->jwtToken = null;
        $this->nextJwtToken = null;
        $this->itemsPerPages = null;
        $this->getTokenStorageService->tokenStorage?->setToken(null);
        $this->apiPendingJobUrl = null;
        $this->clearJobMemory = false;
        $this->jobsEnabled = false;
        $this->exposeShortcutsEnabled = false;
        $this->sharedVolumesEnabled = false;
        $this->timeoutService->disable();

        $envVarsNames = [
            'TEKNOO_PAAS_SECURITY_ALGORITHM',
            'TEKNOO_PAAS_SECURITY_PRIVATE_KEY',
            'TEKNOO_PAAS_SECURITY_PRIVATE_KEY_PASSPHRASE',
            'TEKNOO_PAAS_SECURITY_PUBLIC_KEY',
            'SPACE_PERSISTED_VAR_SECURITY_ALGORITHM',
            'SPACE_PERSISTED_VAR_SECURITY_PRIVATE_KEY',
            'SPACE_PERSISTED_VAR_SECURITY_PRIVATE_KEY_PASSPHRASE',
            'SPACE_PERSISTED_VAR_SECURITY_PUBLIC_KEY',
            'SPACE_PERSISTED_VAR_AGENT_MODE',
            'SPACE_HOOKS_COLLECTION_JSON',
            'SPACE_HOOKS_COLLECTION_FILE',
            'SPACE_INGRESS_PROVIDER_JSON',
            'SPACE_INGRESS_PROVIDER_FILE',
            'SPACE_KUBERNETES_VERSION_LEVEL',
            'SPACE_SHOW_HNC_FIELD',
        ];

        foreach ($envVarsNames as $name) {
            if (!empty($_ENV[$name])) {
                unset($_ENV[$name]);
            }
        }

        if (!empty($_ENV['SPACE_SUBSCRIPTION_DEFAULT_PLAN'])) {
            $this->clearRouterCache();
            unset($_ENV['SPACE_SUBSCRIPTION_DEFAULT_PLAN']);
        }

        gc_collect_cycles();
        pcntl_alarm(0);

        TestTransport::disableResetOnKernelShutdown();
    }

    #[BeforeScenario]
    public function prepareScenario(): void
    {
        $this->clear();
    }

    #[AfterScenario]
    public function cleanAfterScenario(): void
    {
        $this->clear();
        TestTransport::resetAll();
    }

    public function clearRouterCache(): void
    {
        //Hack to reset router cache to update attribute from env value
        // (not needed on dev or prod env, only in behat)
        $rc = new \ReflectionClass(Router::class);
        $rc->setStaticPropertyValue('cache', []);
    }

    #[AfterScenario]
    public function cleanScenario(): void
    {
        Query::$testsContext = $this;
        Query::$testsObjectManager = null;
        $this->getTokenStorageService->tokenStorage?->setToken(null);
        $this->timeoutService->disable();
        $this->cacheExpiredLinks->clear();

        if (!empty($_ENV['SPACE_SUBSCRIPTION_DEFAULT_PLAN'])) {
            $this->clearRouterCache();
            unset($_ENV['SPACE_SUBSCRIPTION_DEFAULT_PLAN']);
        }
    }

    public function getResponse(): Response
    {
        return $this->response;
    }

    public function getJwtToken(): ?string
    {
        return $this->jwtToken;
    }

    public function setDateTime(DateTimeInterface $dateTime): void
    {
        $this->datesService = $this->sfContainer?->get(DatesService::class);
        $this->datesService->setCurrentDate($dateTime);
    }

    public function setSerialGenerator(callable $generator): void
    {
        $this->sfContainer?->get(SerialGenerator::class)
            ->setGenerator($generator);
    }

    #[Given('A Space app instance')]
    public function aSpaceAppInstance(): void
    {
        $this->kernel->boot();
        $this->sfContainer = $this->kernel->getContainer();

        $now = $this->currentDate;

        if (null === $now) {
            $now = new DateTime('now', new \DateTimeZone('UTC'));
            $now->modify('1 year')->setDate((int)$now->format('Y'), 10, 01)->setTime(2, 3, 4);
        }

        $this->setDateTime($now);
        $counter = 0;
        $this->setSerialGenerator(
            function () use (&$counter): int {
                return ++$counter;
            }
        );
    }

    #[Given('encryption capacities between servers and agents')]
    public function encryptionCapacitiesBetweenServersAndAgents(): void
    {
        if (!file_exists($this->messagePrivateKey) || !is_readable($this->messagePrivateKey)) {
            $pk = RSA::createKey(2048);

            file_put_contents($this->messagePrivateKey, $pk->toString('PKCS8'));
            file_put_contents($this->messagePublicKey, $pk->getPublicKey()->toString('PKCS8'));
        }

        $_ENV['TEKNOO_PAAS_SECURITY_ALGORITHM'] = Algorithm::RSA->value;
        $_ENV['TEKNOO_PAAS_SECURITY_PRIVATE_KEY'] = $this->messagePrivateKey;
        $_ENV['TEKNOO_PAAS_SECURITY_PUBLIC_KEY'] = $this->messagePublicKey;
    }

    #[Given('encryption of persisted variables in the database')]
    public function encryptionOfPersistedVariablesInTheDatabase(): void
    {
        if (!file_exists($this->varPrivateKey) || !is_readable($this->varPrivateKey)) {
            $pk = RSA::createKey(2048);

            file_put_contents($this->varPrivateKey, $pk->toString('PKCS8'));
            file_put_contents($this->varPublicKey, $pk->getPublicKey()->toString('PKCS8'));
        }

        $_ENV['SPACE_PERSISTED_VAR_SECURITY_ALGORITHM'] = Algorithm::RSA->value;
        $_ENV['SPACE_PERSISTED_VAR_SECURITY_PRIVATE_KEY'] = $this->varPrivateKey;
        $_ENV['SPACE_PERSISTED_VAR_SECURITY_PUBLIC_KEY'] = $this->varPublicKey;
        $_ENV['SPACE_PERSISTED_VAR_AGENT_MODE'] = false;
    }

    private function getEncryptAlgoForVar(): ?string
    {
        return $_ENV['SPACE_PERSISTED_VAR_SECURITY_ALGORITHM'] ?? null;
    }

    #[Given('a subscription plan :id is selected')]
    public function aSubscriptionPlanIsSelected(string $id): void
    {
        $_ENV['SPACE_SUBSCRIPTION_DEFAULT_PLAN'] = $id;
        $this->quotasMode = $id;

        $this->clearRouterCache();
    }

    #[Given('the platform is booted')]
    public function thePlatformIsBooted(): void
    {
    }

    #[Given('the kubernetes cluster runs version :version')]
    public function theKubernetesClusterRunsVersion(string $version): void
    {
        $this->kubernetesVersionLevel = $version;
        $_ENV['SPACE_KUBERNETES_VERSION_LEVEL'] = $version;
    }

    #[Given('the kubernetes cluster reports gitVersion :gitVersion')]
    public function theKubernetesClusterReportsGitVersion(string $gitVersion): void
    {
        $this->clusterGitVersion = $gitVersion;
    }

    #[Given('the kubernetes cluster cannot return its version')]
    public function theKubernetesClusterCannotReturnItsVersion(): void
    {
        $this->clusterGitVersion = '';
    }

    public function getClusterGitVersion(): ?string
    {
        return $this->clusterGitVersion;
    }

    #[Given('the project has a complete paas file')]
    public function theProjectHasACompletePaasFile(): void
    {
        $this->paasFile = __DIR__ . '/Project/Basic/paas.yaml';
        $this->quotasMode = '';
        $this->defaultsMode = '';
    }

    #[Given('the project has a complete paas file with defaults')]
    public function theProjectHasACompletePaasFileWithDefaults(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithDefaults/paas.yaml';
        $this->quotasMode = '';
        $this->defaultsMode = 'generic';
    }

    #[Given('the project has a complete paas file with defaults and no isolation')]
    public function theProjectHasACompletePaasFileWithDefaultsAndNoIsolation(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithDefaults/paas.with-no-isolation.yaml';
        $this->quotasMode = '';
        $this->defaultsMode = 'no-isolation';
    }

    #[Given('the project has a complete paas file with defaults for the cluster')]
    public function theProjectHasACompletePaasFileWithDefaultsForCluster(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithDefaults/paas.with-clusters.yaml';
        $this->quotasMode = '';
        $this->defaultsMode = 'cluster';
    }

    #[Given('the project has a complete paas file using extends')]
    public function aProjectWithAPaasFileUsingExtends(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithExtends/paas.yaml';
        $this->quotasMode = '';
    }

    #[Given('the project has a complete paas file using conditions')]
    public function aProjectWithAPaasFileUsingConditions(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithConditions/paas.yaml';
        $this->quotasMode = '';
    }

    #[Given('the project has a complete paas file using conditions with wrong version')]
    public function aProjectWithAPaasFileUsingConditionsWithWrongVersion(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithConditions/paas.wrong-version.yaml';
        $this->quotasMode = '';
    }

    #[Given('the project has a complete paas file with jobs')]
    public function aProjectWithAPaasFileWithJobs(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithJobs/paas.yaml';
        $this->quotasMode = '';
        $this->jobsEnabled = true;
    }

    #[Given('the project has a complete paas file with :provider HTTPS backend')]
    public function theProjectHasACompletePaasFileWithHttpsBackend(string $provider): void
    {
        $providerLower = strtolower($provider);
        $this->paasFile = __DIR__ . "/Project/WithHttpsBackend/paas.with-{$providerLower}-backend.yaml";
        $this->quotasMode = '';
        $this->ingressProvider = $providerLower;
    }

    /**
     * The paas file with jobs, in `v1.2`, where a persistent volume is shared by two containers of the same pod and
     * by a scheduled job, which also uses the options of the Kubernetes CronJobs (East PaaS 5.8).
     */
    #[Given('the project has a complete paas file with shared volumes')]
    public function aProjectWithAPaasFileWithSharedVolumes(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithSharedVolumes/paas.yaml';
        $this->quotasMode = '';
        $this->jobsEnabled = true;
        $this->sharedVolumesEnabled = true;
    }

    /**
     * Test API for the extensions, not a step: a context of an extension uses a paas file of its own fixtures
     * through `SpaceContext::current()`, with the flags selecting the manifests expected from the core. The job
     * workspace agent holds the paas file by reference, so this method can be called before or after it.
     */
    public function useProjectPaasFile(
        string $paasFile,
        bool $jobsEnabled = false,
        bool $sharedVolumesEnabled = false,
    ): void {
        Assert::assertFileExists($paasFile);

        $this->paasFile = $paasFile;
        $this->quotasMode = '';
        $this->jobsEnabled = $jobsEnabled;
        $this->sharedVolumesEnabled = $sharedVolumesEnabled;
    }

    #[Given('the project has a complete paas file with jobs with wrong version')]
    public function aProjectWithAPaasFileWithJobsWithWrongVersion(): void
    {
        $this->paasFile = __DIR__ . '/Project/WithJobs/paas.wrong-version.yaml';
        $this->quotasMode = '';
        $this->jobsEnabled = true;
    }

    /**
     * The paas files of the East PaaS `v1.2` expose shortcuts, which change the names of the generated service and
     * ingress manifests.
     */
    private function useExposeShortcutsPaasFile(string $fileName): void
    {
        $this->paasFile = __DIR__ . '/Project/WithExposeShortcuts/' . $fileName;
        Assert::assertFileExists($this->paasFile);

        $this->quotasMode = '';
        $this->exposeShortcutsEnabled = true;
    }

    #[Given('the project has a complete paas file using expose shortcuts')]
    public function aProjectWithAPaasFileUsingExposeShortcuts(): void
    {
        $this->useExposeShortcutsPaasFile('paas.yaml');
    }

    #[Given('the project has a complete paas file using expose shortcuts with wrong version')]
    public function aProjectWithAPaasFileUsingExposeShortcutsWithWrongVersion(): void
    {
        $this->useExposeShortcutsPaasFile('paas.wrong-version.yaml');
    }

    #[Given('the project has a complete paas file using expose shortcuts with a duplicated :type')]
    public function aProjectWithAPaasFileUsingExposeShortcutsWithADuplicated(string $type): void
    {
        $this->useExposeShortcutsPaasFile('paas.with-duplicated-' . $type . '.yaml');
    }

    #[Given('the project has a complete paas file without resources')]
    public function aProjectWithAPaasFileWithoutResource(): void
    {
        $this->paasFile = __DIR__ . '/Project/Basic/paas.yaml';
        $this->quotasMode = 'automatic';
    }

    #[Given('the project has a complete paas file with partial resources')]
    public function aProjectWithAPaasFileWithPartialResources(): void
    {
        $this->paasFile = __DIR__ . '/Project/Basic/paas.with-partial-resources.yaml';
        $this->quotasMode = 'partial';
    }

    #[Given('the project has a complete paas file with resources')]
    public function aProjectWithAPaasFileWithResources(): void
    {
        $this->paasFile = __DIR__ . '/Project/Basic/paas.with-resources.yaml';
        $this->quotasMode = 'full';
    }

    #[Given('the project has a complete paas file with limited quota')]
    public function aProjectWithAPaasFileWithLimitedQuota(): void
    {
        $this->paasFile = __DIR__ . '/Project/Basic/paas.with-quotas-exceeded.yaml';
        $this->quotasMode = 'limited';
    }

    #[Then('with the subscription plan :id')]
    public function withTheSubscriptionPlan(string $id): void
    {
        $this->quotasMode = $id;
    }

    #[Given('simulate a too long image building')]
    public function simulateATooLongImageBuilding(): void
    {
        $this->slowBuilder = true;
    }

    #[Given('a cluster supporting hierarchical namespace')]
    public function aClusterSupportingHierarchicalNamespace(): void
    {
        $this->useHnc = true;
    }

    #[Given('the hierarchical namespaces field is shown in the web interface')]
    public function theHierarchicalNamespacesFieldIsShownInTheWebInterface(): void
    {
        //Must precede the first request of the scenario: the form extension is built once per kernel
        $_ENV['SPACE_SHOW_HNC_FIELD'] = '1';
    }

    #[Given('a subscription restriction')]
    public function aSubscriptionRestriction(): void
    {
        $type = $this->sfContainer->get(SpaceSubscriptionType::class);
        $type->setEnableCodeRestriction(true);
    }

    #[Given('without a subscription restriction')]
    public function withoutAaSubscriptionRestriction(): void
    {
        $type = $this->sfContainer->get(SpaceSubscriptionType::class);
        $type->setEnableCodeRestriction(false);
    }

    #[Given('an OCI builder')]
    public function anOciBuilder(): void
    {
        $generator = new Generator();
        $mock = $generator->testDouble(
            type: Process::class,
            mockObject: true,
            callOriginalConstructor: false,
            callOriginalClone: false,
        );

        $mock->expects(new AnyInvokedCountMatcher())
            ->method('isSuccessful')
            ->willReturnCallback(
                function (): true {
                    if ($this->slowBuilder) {
                        for ($i = 0; $i <= $this->loopCountToWait; ++$i) {
                            $x = str_repeat('x', self::STR_REPEAT_FOR_SIMULATION);
                        }
                    }

                    return true;
                }
            );

        $this->sfContainer->set(
            ProcessFactoryInterface::class,
            new readonly class ($mock) implements ProcessFactoryInterface {
                public function __construct(
                    private Process $process,
                ) {
                }

                public function __invoke(string $cwd): Process
                {
                    return $this->process;
                }
            }
        );

        /** @noinspection PhpParamsInspection */
        $this->sfContainer->get(DiContainer::class)->set(
            'teknoo.east.paas.img_builder.build.platforms',
            'space',
        );
    }
}
