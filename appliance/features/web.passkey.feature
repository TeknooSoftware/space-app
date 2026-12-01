@web
Feature: Web interface to register passkeys and to sign in with them
  In order to sign in without my password
  As a user of Space
  I want to register passkeys in my settings and to sign in with one of them

  A passkey is a new method to sign in: the password, the 2FA, OAuth and the recovery access do not change. After a
  passkey, the TOTP code is still asked when the 2FA is enabled.

  Background:
    Given a Space app instance
    And a memory document database
    And an account for "My Company" with the account namespace "my-company"

  Scenario: From the UI, register a passkey in my settings
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    Then the user has the passkey "My phone"
    And the passkey "My phone" is listed in the settings of the user

  Scenario: From the UI, sign in with a passkey, without email and password
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user logs out
    And the user signs in with its passkey
    Then it is redirected to the dashboard
    And a passkey session is opened
    And It has a welcome message with "Jean Dupont" in the dashboard header

  Scenario: From the UI, sign in with a passkey, the TOTP code is asked when the 2FA is enabled
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the 2FA authentication is enabled for the last user
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user enter a valid TOTP code
    And the user registers a passkey "My phone" from its settings
    And the user logs out
    And the user signs in with its passkey
    Then it must be redirected to the TOTP code page
    When the user enter a valid TOTP code
    Then it is redirected to the dashboard
    And a passkey session is opened

  Scenario: From the UI, the login page gives the button and the script of the passkeys
    Given the platform is booted
    When it opens the page of the route "space_account_login"
    Then the page gives the button and the script of the passkeys

  Scenario Outline: From the UI, a session opened with a passkey reaches the security pages of the user
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user logs out
    And the user signs in with its passkey
    Then a passkey session is opened
    When it opens the page of the route "<route>"
    Then get a valid web page

    Examples:
      | route                            |
      | space_my_settings                |
      | space_update_password            |
      | _teknoo_common_2fa_google_enable |
      | _teknoo_common_api_keys_manage   |
      | _teknoo_common_jwt_create        |
      | _teknoo_common_passkeys_manage   |

  Scenario: From the UI, a recovery session can not manage the passkeys
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When a user goes to the recovery request page
    And it submits the form:
      | field             | value               |
      | email_form.email  | dupont@teknoo.space |
      | email_form._token | <auto>              |
    And the user click on the link in the notification
    Then a recovery session is opened
    When it opens the page of the route "_teknoo_common_passkeys_manage"
    Then the user must have a 403 error

  Scenario: From the UI, the password still works with a registered passkey
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user logs out
    And the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    Then it is redirected to the dashboard
    And a session is opened

  Scenario: From the UI, a passkey is refused when the authenticator does not verify the user
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user logs out
    And the authenticator of the user does not verify the user
    And the user signs in with its passkey
    Then it is redirected to the login page with an error
    And a session must be not opened

  Scenario: From the UI, a passkey is refused with a wrong signature
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user logs out
    And the authenticator of the user gives a wrong signature
    And the user signs in with its passkey
    Then it is redirected to the login page with an error
    And a session must be not opened

  Scenario: From the UI, a passkey unknown by Space is refused
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the user has a passkey unknown by Space
    And the platform is booted
    When the user signs in with its passkey
    Then it is redirected to the login page with an error
    And a session must be not opened

  Scenario: From the UI, remove a passkey from my settings, it can not sign in anymore
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user removes its passkey from its settings
    Then the user has no passkey
    When the user logs out
    And the user signs in with its passkey
    Then it is redirected to the login page with an error
    And a session must be not opened

  Scenario: From the UI, a passkey is not removed without CSRF token
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user removes its passkey without CSRF token
    Then the user has the passkey "My phone"

  Scenario: From the UI, a user attached to no account registers a passkey
    Given a pending, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    Then the user has the passkey "My phone"
