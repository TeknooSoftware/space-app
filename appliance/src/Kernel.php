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

namespace Teknoo\Space\App;

use Composer\InstalledVersions;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Teknoo\East\FoundationBundle\Extension\Bundles as BundlesExtension;
use Teknoo\East\FoundationBundle\Extension\Routes as RoutesExtension;

use function is_file;
use function version_compare;

/**
 * @copyright   Copyright (c) EIRL Richard Déloge (https://deloge.io - richard@deloge.io)
 * @copyright   Copyright (c) SASU Teknoo Software (https://teknoo.software - contact@teknoo.software)
 * @license     http://teknoo.software/license/bsd-3         3-Clause BSD License
 * @author      Richard Déloge <richard@teknoo.software>
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait {
        configureRoutes as protected configureRoutesTrait;
        registerContainerConfiguration as protected registerContainerConfigurationTrait;
    }

    /**
     * Overload to load the options that only some of the supported Symfony versions accept without deprecation
     */
    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $this->registerContainerConfigurationTrait($loader);

        $file = 'profiler_serializer_data.yaml';
        if (version_compare((string) InstalledVersions::getVersion('symfony/framework-bundle'), '8.2', '>=')) {
            $file = 'messenger_signed_transports.yaml';
        }

        $loader->load($this->getProjectDir() . '/config/compatibility/' . $file);
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
        $this->configureRoutesTrait($routes);

        RoutesExtension::extendsRoutes($routes, $this->getEnvironment());
    }

    /**
     * Overload to enable BundlesExtension
     */
    public function registerBundles(): iterable
    {
        $contents = [
            FrameworkBundle::class => ['all' => true],
        ];

        if (is_file($bundlesPath = $this->getBundlesPath())) {
            $contents = require $bundlesPath;
        }

        /** @var array<class-string<BundleInterface>, array<string, bool>> $contents  */
        BundlesExtension::extendsBundles($contents);

        foreach ($contents as $class => $envs) {
            if ($envs[$this->environment] ?? $envs['all'] ?? false) {
                yield new $class();
            }
        }
    }
}
