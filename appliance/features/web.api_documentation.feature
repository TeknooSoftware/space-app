@web
Feature: Documentation of the API
  In order to call the API of Space
  As a user of an account
  I want to open the documentation of the API from the menu of my user

  The documentation of the API is a page of Swagger UI, which reads the OpenAPI document of the API. The menu of the
  user gives a link to it, under the API keys. A user attached to no account has no link to it.

  Background:
    Given a Space app instance
    And a memory document database
    And an account for "My Company" with the account namespace "my-company"
    And a user, called "Dupont" "Jean" with the "dupont@teknoo.space" with the password "Test2@Test"
    And the 2FA authentication is enabled for the last user

  Scenario: From the UI, a user opens the documentation of the API from its menu
    Given the user is signed in with "dupont@teknoo.space" and the password "Test2@Test"
    When it opens the page of the route "space_dashboard"
    Then get a valid web page
    And the page has a link to the route "_teknoo_common_openapi_ui"
    When it opens the page of the route "_teknoo_common_openapi_ui"
    Then get a valid web page

  Scenario: From the UI, a pending user has no link to the documentation of the API
    Given a pending, called "Martin" "Paul" with the "martin@teknoo.space" with the password "Test2@Test"
    When the user sign in with "martin@teknoo.space" and the password "Test2@Test"
    Then it is redirected to the dashboard
    When it opens the page of the route "space_dashboard"
    Then get a valid web page
    And the page has no link to the route "_teknoo_common_openapi_ui"
