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

namespace Teknoo\Space\Tests\Behat\Traits;

use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use PHPUnit\Framework\Assert;
use Teknoo\East\Common\Object\Passkey;
use Teknoo\East\Common\Object\PasskeysAuth;
use Teknoo\East\Common\Object\User;
use Teknoo\East\CommonBundle\Object\PasskeyAuthenticatedUser;
use Teknoo\East\CommonBundle\Security\Authentication\Token\PasskeyToken;
use Teknoo\Space\Tests\Behat\WebAuthn\VirtualAuthenticator;

use function json_decode;
use function random_bytes;
use function trim;

/**
 * Steps of the passkeys of a user, with a software authenticator in place of the browser.
 *
 * @copyright Copyright (c) EIRL Richard Déloge (https://deloge.io - richard@deloge.io)
 * @copyright Copyright (c) SASU Teknoo Software (https://teknoo.software - contact@teknoo.software)
 * @author Richard Déloge <richard@teknoo.software>
 */
trait PasskeyTrait
{
    private ?VirtualAuthenticator $passkeyAuthenticator = null;

    private function getPasskeyAuthenticator(): VirtualAuthenticator
    {
        if (null === $this->passkeyAuthenticator) {
            $this->passkeyAuthenticator = new VirtualAuthenticator('https://' . $this->appHostname);
        }

        return $this->passkeyAuthenticator;
    }

    private function getPasskeyOfTheUser(): ?Passkey
    {
        $user = $this->recall(User::class);
        Assert::assertInstanceOf(User::class, $user);

        $passkeysAuth = $user->getOneAuthData(PasskeysAuth::class);
        if (!$passkeysAuth instanceof PasskeysAuth) {
            return null;
        }

        return $passkeysAuth->getPasskey($this->getPasskeyAuthenticator()->getCredentialId());
    }

    #[When('the user registers a passkey :name from its settings')]
    public function theUserRegistersAPasskeyFromItsSettings(string $name): void
    {
        $url = $this->getPathFromRoute('_teknoo_common_passkeys_manage');
        $this->executeRequest(method: 'GET', url: $url);
        $this->isAFinalResponse();

        $crawler = $this->createCrawler();
        $options = (string) $crawler->filter('[data-teknoo-passkey-register]')->attr('data-options');
        Assert::assertNotEmpty($options);

        $this->executeRequest(
            method: 'POST',
            url: $url,
            params: [
                'passkey' => [
                    'name' => $name,
                    'credential' => $this->getPasskeyAuthenticator()->create($options),
                    '_token' => $this->getCSRFToken(crawler: $crawler, formName: 'passkey'),
                ],
            ],
        );
    }

    #[Then('the user has the passkey :name')]
    public function theUserHasThePasskey(string $name): void
    {
        $passkey = $this->getPasskeyOfTheUser();
        Assert::assertInstanceOf(Passkey::class, $passkey);
        Assert::assertSame($name, $passkey->getName());
    }

    #[Then('the user has no passkey')]
    public function theUserHasNoPasskey(): void
    {
        Assert::assertNull($this->getPasskeyOfTheUser());
    }

    #[Then('the passkey :name is listed in the settings of the user')]
    public function thePasskeyIsListedInTheSettingsOfTheUser(string $name): void
    {
        $this->executeRequest(method: 'GET', url: $this->getPathFromRoute('_teknoo_common_passkeys_manage'));
        $this->isAFinalResponse();

        $names = $this->createCrawler()->filter('table tbody td:first-child')->each(
            static fn ($node): string => trim($node->text()),
        );

        Assert::assertContains($name, $names);
    }

    #[When('the user removes its passkey from its settings')]
    public function theUserRemovesItsPasskeyFromItsSettings(): void
    {
        $this->executeRequest(method: 'GET', url: $this->getPathFromRoute('_teknoo_common_passkeys_manage'));
        $this->isAFinalResponse();

        $button = $this->createCrawler()->filter('button.passkey-delete');
        Assert::assertCount(1, $button);

        $this->executeRequest(
            method: 'POST',
            url: (string) $button->attr('formaction'),
            params: ['_token' => (string) $button->attr('value')],
        );
    }

    #[When('the user removes its passkey without CSRF token')]
    public function theUserRemovesItsPasskeyWithoutCsrfToken(): void
    {
        $this->executeRequest(
            method: 'POST',
            url: $this->getPathFromRoute(
                '_teknoo_common_passkeys_delete',
                ['credentialId' => $this->getPasskeyAuthenticator()->getCredentialId()],
            ),
        );
    }

    #[Given('the authenticator of the user does not verify the user')]
    public function theAuthenticatorOfTheUserDoesNotVerifyTheUser(): void
    {
        $this->getPasskeyAuthenticator()->setUserVerified(false);
    }

    #[Given('the authenticator of the user gives a wrong signature')]
    public function theAuthenticatorOfTheUserGivesAWrongSignature(): void
    {
        $this->getPasskeyAuthenticator()->setWrongSignature(true);
    }

    #[Given('the user has a passkey unknown by Space')]
    public function theUserHasAPasskeyUnknownBySpace(): void
    {
        $this->passkeyAuthenticator = null;
        $this->getPasskeyAuthenticator()->setUserHandle(random_bytes(32));
    }

    #[When('the user signs in with its passkey')]
    public function theUserSignsInWithItsPasskey(): void
    {
        $this->executeRequest(method: 'GET', url: $this->getPathFromRoute('space_account_login'));
        $crawler = $this->createCrawler();

        $button = $crawler->filter('[data-teknoo-passkey-sign-in]');
        Assert::assertCount(1, $button);
        $csrfToken = $this->getCSRFToken(
            crawler: $crawler->filter('#passkey-sign-in-form'),
            fieldName: '_csrf_token',
        );

        $this->executeRequest(method: 'POST', url: (string) $button->attr('data-options-url'));
        Assert::assertSame(200, $this->response?->getStatusCode());
        $options = (string) $this->response?->getContent();
        Assert::assertIsArray(json_decode($options, true));

        $this->executeRequest(
            method: 'POST',
            url: $this->getPathFromRoute('space_account_passkey_check'),
            params: [
                '_passkey_credential' => $this->getPasskeyAuthenticator()->get($options),
                '_csrf_token' => $csrfToken,
            ],
        );
    }

    #[Then('a passkey session is opened')]
    public function aPasskeySessionIsOpened(): void
    {
        $token = $this->getTokenStorageService->tokenStorage?->getToken();
        Assert::assertInstanceOf(PasskeyToken::class, $token);
        Assert::assertInstanceOf(PasskeyAuthenticatedUser::class, $token->getUser());
    }

    #[Then('the page gives the button and the script of the passkeys')]
    public function thePageGivesTheButtonAndTheScriptOfThePasskeys(): void
    {
        $crawler = $this->createCrawler();
        Assert::assertCount(1, $crawler->filter('[data-teknoo-passkey-sign-in]'));
        Assert::assertCount(1, $crawler->filter('#passkey-sign-in-form [data-teknoo-passkey-credential]'));

        $script = $crawler->filter('script[src*="passkey"]');
        Assert::assertCount(1, $script);

        //The minifier builds the set `passkey` from the script installed by East Common in public/bundles
        $this->executeRequest(method: 'GET', url: (string) $script->attr('src'));
        Assert::assertSame(200, $this->response?->getStatusCode());
        Assert::assertStringContainsString('data-teknoo-passkey-sign-in', (string) $this->response?->getContent());
    }
}
