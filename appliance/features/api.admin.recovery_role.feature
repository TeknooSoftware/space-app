@api @admin
Feature: API endpoints of the administration, refused with the recovery role
  In order to keep the administration out of reach of an access recovery
  As the owner of a Space instance
  I want the admin endpoints to refuse every user having the recovery role, also an administrator

  Scenario: From the API, an administrator having also the recovery role is refused on the admin endpoints
    Given a Space app instance
    And a memory document database
    And an admin, called "Space" "Admin" with the "admin@teknoo.space" with the password "Test2@Test"
    And the 2FA authentication is enabled for the last user
    And the last user has also the role "ROLE_RECOVERY"
    And the platform is booted
    And the user is authenticated on the API with "admin@teknoo.space" and the password "Test2@Test"
    When the API is called to list of users as admin
    Then get a JSON response
    But an 403 error
