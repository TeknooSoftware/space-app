@web
Feature: Documentation of the API
  In order to call the API of Space
  As a user of an account
  I want to open the documentation of the API from the menu of my user

  The documentation of the API is a page of Swagger UI, which reads the OpenAPI document of the API. The menu of the
  user gives a link to it, under the API keys. A user attached to no account has no link to it.
  East Common builds the document from the routes of the API: their templates and loaders give the data of the answers,
  the class of their object gives the tag and the summary of the operations. No route has an option for it.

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

  Scenario: From the UI, a user reads the OpenAPI document, with the operations of the API and their data
    Given the user is signed in with "dupont@teknoo.space" and the password "Test2@Test"
    When it opens the page of the route "_teknoo_common_openapi_document"
    Then get a JSON response
    And the JSON response contains:
      """
      {
        "openapi": "3.1.0",
        "info": {"title": "Teknoo Space", "version": "2.7.0"},
        "paths": {
          "/api/v1/projects": {
            "get": {
              "tags": ["Space Project"],
              "summary": "List Space Project",
              "responses": {
                "200": {
                  "content": {
                    "application/json": {
                      "schema": {
                        "$ref": "#/components/schemas/CollectionEnvelope",
                        "properties": {
                          "data": {"type": "array", "items": {"$ref": "#/components/schemas/SpaceProject.api"}}
                        }
                      }
                    }
                  }
                }
              }
            }
          },
          "/api/v1/project/{id}": {
            "put": {
              "tags": ["Space Project"],
              "summary": "Edit Space Project"
            }
          },
          "/api/v1/project/{projectId}/job/{id}/delete": {
            "delete": {
              "tags": ["Job"],
              "summary": "Delete Job"
            }
          },
          "/api/v1/admin/users": {
            "get": {
              "tags": ["Space User"],
              "summary": "List Space User"
            }
          }
        },
        "components": {
          "securitySchemes": {
            "bearerAuth": {"type": "http", "scheme": "bearer", "bearerFormat": "JWT"}
          },
          "schemas": {
            "SpaceProject.api": {
              "type": "object",
              "properties": {
                "project": {
                  "type": "object",
                  "properties": {
                    "id": {"type": ["string", "null"]},
                    "name": {"type": ["string", "null"]}
                  }
                }
              }
            }
          }
        }
      }
      """

  Scenario: From the UI, an anonymous user is redirected to the login page, instead of the OpenAPI document
    When it opens the page of the route "_teknoo_common_openapi_document"
    Then it is redirected to the login page
