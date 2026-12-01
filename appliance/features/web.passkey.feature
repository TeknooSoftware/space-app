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

  Scenario: From the UI, remove a passkey from my settings
    Given a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the platform is booted
    When the user sign in with "dupont@teknoo.space" and the password "Test2@Test"
    And the user registers a passkey "My phone" from its settings
    And the user removes its passkey from its settings
    Then the user has no passkey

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
