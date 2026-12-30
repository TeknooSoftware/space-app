# Teknoo Software - Space - Change Log

## [2.7.8] - 2026-12-30
### Stable Release

#### Evolutions
- The env var `SPACE_PASSKEY_RP_NAME` is no longer used: the authenticators receive the domain of Space
  (`SPACE_PASSKEY_RP_ID`) in its place. It can be removed once this version is deployed
- Updated components
  - East Common 4.14.1 and `web-auth/webauthn-lib` 6.0.0
  - Illuminate 13.50.0, League OAuth2 Client 2.10.1, OTPHP 11.6.2 and PHP-DI 7.1.3
- Updated development tools
  - PHPUnit 13.5.7 with PHP Code Coverage 14.7.3

## [2.7.7] - 2026-12-29
### Stable Release

#### Security
- Update of Email Validator to 4.0.7: SMTP command injection and quadratic CPU use (GHSA-gqww-hx7q-rvqm,
  GHSA-8fc8-4g95-gg3h)
- Update of PHP-HTTP Client Common to 2.8.1 and PHP-HTTP Message to 1.17.0: cookies of unrelated domains are no longer
  accepted or sent (GHSA-c864-42vw-6fh2, GHSA-3586-q26c-8wh6)
- Update of Masterminds HTML5 to 2.15.1, used by the tests (GHSA-c8mh-53w2-xfxq, GHSA-87m3-7x6p-7883,
  GHSA-qx53-78cf-2vg2)

#### Evolutions
- Updated components
  - Doctrine MongoDB ODM 2.18.0 and Doctrine MongoDB ODM Bundle 5.7.0
  - Guzzle 8.9.1 and Guzzle Promises 3.3.0
  - `phpdocumentor/type-resolver` 2.1.1 and `web-auth/webauthn-lib` 5.4.2

## [2.7.6] - 2026-12-25
### Stable Release

#### Security
- Update of PKI Framework to 1.7.0, used by the passkeys (GHSA-p4fv-3wh4-fgcj)

#### Evolutions
- Updated components
  - East PaaS 5.11.11
  - Guzzle Promises 3.2.1, Guzzle PSR-7 3.8.0 and Illuminate 13.49.0
  - PHP-HTTP Client Common 2.8.0 and PHP-HTTP Discovery 1.22.0
  - `web-auth/webauthn-lib` 5.4.1, `web-auth/cose-lib` 4.9.1, CBOR PHP 3.5.1 and AES Key Wrap 7.0.2
  - OTPHP 11.6.1
- Updated development tools
  - PHPUnit 13.5.6 with PHP Code Coverage 14.7.2 and `sebastian/global-state` 9.0.3
  - PHPStan 2.4.1

## [2.7.5] - 2026-12-21
### Stable Release

#### Security
- Update of Twig to 3.32.1: fixes of the sandbox mode, and of the `autoescape` strategy in macros and `embed` tags
  (CVE-2026-156285, CVE-2026-156286, CVE-2026-156287, CVE-2026-156288)
- Update of phpseclib to 4.0.5 (GHSA-r4vx-8c4x-f5m8, GHSA-3c9g-3m49-9wp6, GHSA-v9pj-8jqg-p4f2, GHSA-mh3j-5pvc-v99p,
  GHSA-h45f-634f-m67v)

#### Evolutions
- Updated components
  - East Common 4.14.0
  - Doctrine MongoDB ODM 2.17.5 and Doctrine MongoDB ODM Bundle 5.6.3
  - PHP-DI 7.1.2, Scheb 2FA 8.11.0 and Twig Extra Bundle 3.32.0
- Updated development tools
  - PHP Code Coverage 14.6.4, `sebastian/diff` 9.0.2 and `staabm/side-effects-detector` 1.0.6

## [2.7.4] - 2026-12-17
### Stable Release

#### Security
- Update of Scheb 2FA to 8.10.0: `IS_AUTHENTICATED` is no longer granted while the two-factor authentication is in
  progress (GHSA-mm2v-6mcw-h2p4), with other security fixes
- Update of Guzzle to 8.8.1 (GHSA-jxpx-53gf-mvvw)
- Update of Laminas Diactoros to 3.10.2 (GHSA-7g2x-rqrq-p53h)

#### Fixes
- API: when a project is updated, the fields of its Git repository and of its image registry that are not sent keep
  their value. They were reset. To empty a field, send `""` or `null`
- `make update` and `make dev-update` now update the dependencies: they only installed the locked versions

#### Evolutions
- Updated components
  - East Common 4.13.1
  - Guzzle PSR-7 3.7.0 and Illuminate 13.48.0
  - KnpU OAuth2 Client Bundle 2.20.4

## [2.7.3] - 2026-12-16
### Stable Release

#### Security
- Update of Symfony to 8.2.2, and 7.4.27 as minimum for Symfony 7.4 (CVE-2026-149632)

#### Evolutions
- The "Remember me" checkbox is removed from the login page: it had no effect. Use a passkey to sign in without a
password
- The env var `APP_REMEMBER_SECRET` is no longer used: it can be removed once this version is deployed
- Updated development tools
- PHPUnit 13.5.4 with PHP Code Coverage 14.6.3
- East Foundation 9.6.1

## [2.7.2] - 2026-12-16
### Stable Release

#### Security
- Update of Monolog to 3.14.0: the default store of `DeduplicationHandler` is no longer shared between the users of a
  host, and a log message can no longer turn a plain-text mail of `MailHandler` into HTML

#### Evolutions
- Updated components
  - Guzzle 8.8.0 and Guzzle PSR-7 3.6.2
  - Illuminate 13.47.0
- Updated development tools
  - PHPUnit 13.5.3 with PHP Code Coverage 14.6.2 and `sebastian/complexity` 6.0.1
  - Composer Xdebug Handler 3.1.1

## [2.7.1] - 2026-12-15
### Stable Release

#### Fixes
- Kubernetes Deployments: a pod can change from `rolling-upgrade` to `recreate`
- Kubernetes StatefulSets: the upgrade strategy was ignored. With `on-delete`, pods are now replaced only when they are
  deleted
- Kubernetes CronJobs: a deployment no longer kills the running jobs
- Kubernetes Jobs: jobs with `success-on` or `fail-on` were refused. Only `0` is allowed in `success-on`, other codes
  are refused before the images are built
- Kubernetes volumes: pods using the section `volumes` were refused with `SPACE_KUBERNETES_VERSION_LEVEL` at `1.32`+

#### Evolutions
- Support Kubernetes 1.37: `max-unavailable-pods` is applied to StatefulSets with `SPACE_KUBERNETES_VERSION_LEVEL` at
  `1.37`
- Updated components
  - East PaaS 5.11.10
  - Doctrine MongoDB ODM Bundle 5.6.2, Endroid QR Code 6.4.0 and KnpU OAuth2 Client Bundle 2.20.3
  - PHP-HTTP Client Common 2.7.4 and `web-auth/webauthn-lib` 5.3.19
- Updated development tools
  - `sebastian/comparator` 8.4.1

#### Documentation
- NFS volumes need `disable-user-isolation: true` with `SPACE_KUBERNETES_VERSION_LEVEL` at `1.36`+

## [2.7.0] - 2026-12-11
### Stable Release

#### Security
- Query parameters and request bodies can no longer override the view a page renders

#### Fixes
- Users can now create a project through the web interface or the API even if their account has no image registry.
  In that case, the project inherits no registry from the account

#### Evolutions
- Signed-in users can open the API documentation from the user menu. Swagger UI is at `/documentation/api` and the
  OpenAPI 3.1 document is at `/documentation/api/openapi.json`
- Users can register passkeys at `/my-settings/passkeys` and sign in without entering an email address or password.
  Set `SPACE_PASSKEY_RP_ID` to enable passkeys. Users with two-factor authentication enabled still enter a TOTP code
- Teknoo's "System Modern Normandie" theme uses Bootstrap 5.3.9 and system fonts. It supports the Landrick classes
  used by extensions and follows the system preference for light or dark mode. Users can switch modes in the header
- A skip link takes keyboard users to the main content. On screens narrower than 992 px, page actions appear above
  the content. On phones, header buttons show only their icons
- Updated components
  - East Common 4.13.0, East Foundation 9.6.0 and Teknoo States 7.1.15
  - Symfony 8.2.1, with maintenance releases 8.1.14 and 7.4.26 on the earlier branches
  - Symfony polyfills 1.44.1 for APCu, DeepClone, Intl Grapheme, Intl ICU, Mbstring and PHP 8.6
  - Guzzle 8.7.0, Guzzle PSR-7 3.6.1 and Laminas Diactoros 3.10.1
  - Illuminate 13.46.0 and Webmozart Assert 2.6.0
  - Scheb 2FA 8.9.1, Endroid QR Code 6.3.0, `web-auth/webauthn-lib` 5.3.18 and `web-auth/cose-lib` 4.9.0
  - Spomky-Labs `cbor-php` 3.5.0, OTPHP 11.6.0 and PKI Framework 1.6.4, with AES Key Wrap 7.0.1
- Updated development tools
  - PHPUnit 13.5.2 with PHP Code Coverage 14.6.1 and `sebastian/version-requirement` 1.0.0
  - PHPStan 2.4.0, PHPStan Extension Installer 1.4.4 and PHPDoc Parser 2.6.1
  - Masterminds HTML5 2.13.0

## [2.7.0-beta4] - 2026-12-03
### Beta Release

#### Fixes
- A project can be created, from the web and the API, on an account without a registry: the creation was refused. The
  project then gets no image registry from the account

#### Evolutions
- New look with the theme "System Modern Normandie" of Teknoo, in place of the charte overlay: Bootstrap 5.3.9 and the
  fonts of the system. A night mode follows the system, and a button of the header forces the day or the night

## [2.7.0-beta3] - 2026-12-03
### Beta Release

#### Evolutions
- New look following the graphic charte "Normandie": Bootstrap 5.3.8, Outfit and Figtree fonts hosted by Space, a skip
  link to the content. The classes of the Landrick theme used by the extensions are kept
- Small screens: below 992 px the actions of a page are above its content, and on a phone the buttons of the header
  show their icon only

## [2.7.0-beta2] - 2026-12-03
### Beta Release

#### Evolutions
- Passkeys: a user registers passkeys in `/my-settings/passkeys` and signs in with one of them, without email and
  password. The TOTP code is still asked when the 2FA is enabled. Disabled without `SPACE_PASSKEY_RP_ID`. Requires
  East Common 4.13 and `web-auth/webauthn-lib`

## [2.7.0-beta1] - 2026-12-02
### Beta Release

#### Security
- The query and the body of a request cannot change the view rendered by a page anymore (East Common 4.10.6)

#### Evolutions
- Documentation of the API for the signed in users, linked in the menu of the user: Swagger UI at `/documentation/api`,
  and the OpenAPI 3.1 document at `/documentation/api/openapi.json`
- Update of East Foundation to 9.6.0 and of East Common to 4.12.0

Assisted by Claude

## [2.6.6] - 2026-11-28
### Stable Release

#### Security
- The worker transports sign every message, and refuse a message without a valid signature before reading it
  (Symfony 8.2)

#### Evolutions
- Update of Symfony to 8.2.0 and of Scheb 2FA to 8.9.0

## [2.6.5] - 2026-11-27
### Stable Release

#### Evolutions
- Remove the translations of the admin and media pages removed in 2.6.4: custom templates must no longer use them
- Remove the dead administrator branches of the account variables and project edit pages
- Update of Symfony to 8.1.13 (bug fixes)

## [2.6.4] - 2026-11-27
### Stable Release

#### Security
- A new secret variable of an account or of a project with the value `0` is encrypted: it was taken as empty, and
  saved without encryption

#### Fixes
- The API list of the accounts (`GET /api/v1/admin/accounts`) gives the `id` and the `name` of each account. The
  answers of an account, of its settings and of its environments gain them too
- The API lists of the clusters of an account give the `id` of each cluster
- A list refuses with a `400` every `direction` other than `ASC` or `DESC`: a wrong value answered a `500`, and a non
  scalar value was ignored (East Common 4.10.5)

#### Evolutions
- `TaskUrlPublisher::publish()` accepts as `job` an object implementing the new `TaskJobInterface`, besides the East
  PaaS `Job`. A subclass overriding `publish()` must widen its parameter `$job`
- **Breaking**: the admin routes forbidden since 2.6.0 and the media ones are removed (`404` or `405`, in HTML on
  the API), with `MediaSearchType`, `teknoo.space.endpoint.admin.account.edit_without_steps` and
  `EditAccountEndPointInterface:without-steps`. Custom templates must no longer call `path()` on these routes

## [2.6.3] - 2026-11-25
### Stable Release

#### Security
- Update of Symfony to 8.1.12, and 7.4.24 as minimum for Symfony 7.4 (CVE), notably:
  - Security: the host of a redirect target is parsed like a browser does, and the `unanimous` strategy requires
    every attribute to be granted
  - Routing and FrameworkBundle: a generated URL or a redirect of the router (path starting with `//`) can no longer
    point to another host
  - HttpFoundation and HttpKernel: `127.0.0.1` is trusted only for sub-requests, and IPv4-mapped addresses match IPv4
    subnets
  - Mailer: `require_tls` and `STARTTLS` resist a man in the middle
  - HttpClient: `HTTP_PROXY` is read from the environment on the CLI, and no default credentials are added to the
    cross-origin redirects of `NoPrivateNetworkHttpClient`
  - FrameworkBundle: the CLI error renderer is used only in debug mode
  - ExpressionLanguage and Serializer: bounded processing (denial of service)
- Update of Twig to 3.31.1: a variable named as a macro import alias is escaped, and several bypasses of the sandbox
  are fixed (the sandbox is not used by Space)

#### Fixes
- An exception thrown by the success callback of a promise without failure callback reaches the failure callback of
  its next promise (`next()`) instead of being thrown (Recipe 7.3.4, East PaaS 5.11.9)

#### Evolutions
- Update of Scheb 2FA (8.8.1), Illuminate (13.44.1) and Twig Extra Bundle (3.31)

## [2.6.2] - 2026-11-23
### Stable Release

#### Evolutions
- Support of Guzzle 8 (Guzzle 7.17 still supported): the Kubernetes client uses Guzzle without adapter,
  `php-http/guzzle7-adapter` is removed (Teknoo Kubernetes Client 2.2, East PaaS 5.11.8)
- Update of JWT (5.7), OAuth2 Client (2.10), Scheb 2FA (8.8) and Behat (4.1.1)

## [2.6.1] - 2026-11-19
### Stable Release

#### Security
- A Symfony UX Live request runs the recipe of its route only with the headers of Symfony UX
  (`X-Requested-With: XMLHttpRequest` and `Accept: application/vnd.live-component+html`), and its props and updated
  fields can no longer define a protected parameter or an ingredient named by a class (East Foundation 9.5.3)
  - **Breaking**: tests sending Live requests must add these headers
- `JumpIf` and `JumpIfNot` call `expectedJumpValue` only when it is a `Closure`: wrap any other callable in a closure
  (East Common 4.10.2)

#### Fixes
- With Doctrine ODM, a `NotEqual` criteria is converted into a filter MongoDB accepts (`{field: {$ne: value}}`), it was
  refused (East Common 4.10.4)
- The HTTP status of an error page is the code of the error only when it is an HTTP error code, `500` otherwise: the
  code of a SMTP server or of MongoDB made an invalid status (East Common 4.10.3)

#### Evolutions
- The account task DTOs (`DeleteEnvironmentsTask`, `InstallEnvironmentTask`, `InstallRegistryTask`,
  `RefreshQuotaTask`, `ReinstallEnvironmentTask`, `ReinstallRegistryTask`) are no longer `final`
- Update of Guzzle (7.16.3), Monolog (3.13), Illuminate (13.43) and States (7.1.14)

## [2.6.0] - 2026-11-12
### Stable Release

#### Security
- The dashboard relay can not send the token to another host: the requested path is always appended after a `/`
  closing the dashboard address (a path like `@evil.test/x` turned the dashboard host into user info), and a path
  going up from the dashboard address (`..`, encoded or not) is refused
- A request with side effects relayed to the dashboard must be issued by Space itself (`Sec-Fetch-Site:
  same-origin`, or an `Origin` of the Space host), otherwise `403` (CSRF)
- The dashboards of the clusters registered by the accounts, whose address is supplied by the client, are relayed
  only when the new env var `SPACE_DASHBOARD_EXTERNAL_ENABLED` (default `false`) is enabled, and then only over https
  to a host whose addresses are all public (SSRF). Their address must be an https URL in the cluster form
- The relay never forwards the cookies nor the credentials of Space, nor the cookies or framing headers of the
  dashboard
- A dashboard is relayed only with a credential to inject (`403` otherwise)
- Residual risk, documented with the recommended mitigation (egress `NetworkPolicy`): a DNS rebinding between the
  check of the addresses of an external dashboard and the connection
- The deletions from the web interface (projects, jobs, clusters of an account, and in the administration accounts,
  projects, jobs, users and media), of an API key, and the disabling of the 2FA check a CSRF token (`403` without
  it). The API, authenticated by JWT, is not concerned
  - **Breaking**: custom templates must add `_token` to the deleting links, and disable the 2FA from a `POST` form
- The logout asks the browser to clear all the data of the site
- A member can no longer choose its subscription plan with a `subscriptionPlanId` sent in the request of its account
  settings: the default plan of a subscription comes from the new step `SetDefaultSubscriptionPlan`
- The namespace and its prefix can no longer be changed on the edit of an account by the administration: with
  `namespaceIsReadonly`, the fields are disabled, not only read-only in the page (East PaaS 5.11.5)
- The refresh of the quota and the reinstall of the registry from the web administration require a `POST` with a CSRF
  token (`403` without it, `405` with a `GET`). The API is not concerned
  - **Breaking**: custom templates must send a `POST` with `_token` (token id `teknoo_space_admin_account_task`)
- **Breaking**: a refusal of the firewall of the API (`403`, rules of `access_control`) has the JSON error envelope
  (`meta` and `data`), as the other errors of the API, not an HTML body
- **Breaking**: `ROLE_ADMIN` is restricted to the accounts (data, plan, users, status, quotas, registry), the users
  (without password), the lists of projects and jobs, the jobs (open, delete) and the dashboard. The other admin
  pages and endpoints (variables, clusters, environments, projects, start of jobs, media) and the members area
  answer `403`
  - The reinstall of an environment moves to the members area, always on the account of the user: a button beside the
    deletion in the account settings (`POST` with the CSRF token `teknoo_space_account_task`) and
    `POST /api/v1/account/environment/{envName}/{clusterName}/reinstall`
  - The administration still reads the environments and the clusters of an account, without changing them: in the
    edit of the account (name, type and master address of a cluster), and with
    `GET /api/v1/admin/account/{id}/environments` and `GET /api/v1/admin/account/{accountId}/clusters` (without
    credentials)
- **Breaking**: an administrator of Space has no member rights, and a user of an account can not get `ROLE_ADMIN`:
  remove the role or detach the user from its account first. The error is shown on the users field
- The admin user form has no password: a user created by the administration signs in through the recovery or OAuth
- The dashboard of a user without account, not administrator, no longer shows the clusters of the platform, their
  health and their version, but a message (new step `RenderWithoutAccount`)
- The query or the body of a request can no longer define the options of a form (like `csrf_protection`) or an
  ingredient named by a class: only the attributes of the request (route defaults) can (East Foundation 9.5.1)
- The logout clears the Mercure subscriber cookie: the browser can no longer subscribe to the private topics of the
  user (Mercure Bundle 0.7)

#### Fixes
- For a cluster without configured dashboard (docker-compose clusters), the dashboard page no longer embeds a frame,
  and the dashboard frame answers a `404` instead of a `500`
- The dashboard page failed for an environment hosted on a cluster registered by the account
- The dashboard relay forwarded neither the query string nor the body of the requests
- `DashboardFrameInterface` did not declare the environment name read by its implementation
- The API returns the errors of every field of a form, not only the ones of the form itself
- Out of the dev environment, the Content Security Policy blocked the inline handlers: the deleting links ask their
  confirmation again (and cancelling it no longer deletes), the copy buttons no longer submit their form, and the
  cluster selector of the dashboard works again
- The help of a form field is shown under it
- The restart of a job through the API (`/api/v1/project/{projectId}/job/{jobId}/restart` and its admin twin)
  answered a `500`
  - **Breaking**: these endpoints are removed, create the job with `job/new`. The web restart does not change
- A value that can not be converted to the type of a form field (e.g. `abc` in an integer field) shows the form again
  with its error, instead of a `500` (East Common 4.9.1)
- Remove doctrine/common

#### Evolutions
- **Headlamp replaces the archived Kubernetes Dashboard**, as the web dashboard embedded in Space. Space still
  relays it and injects the credentials of the environment: users never sign in on the dashboard, and only see the
  namespace of their environment. Headlamp is served under a base path included in the dashboard address (Helm value
  `config.baseURL`, e.g. `http://headlamp.headlamp.svc/__headlamp/`)
  - **Breaking**: a cluster has a dashboard only with a dashboard address and a dashboard type, there is no default
    type: `dashboard_type` in the clusters catalog, for every type of cluster (`headlamp`, or `kubernetes-dashboard`
    for the legacy dashboard), `SPACE_CLUSTER_DASHBOARD_TYPE` for the cluster configured by environment variables
  - **Deprecated**: `SPACE_KUBERNETES_DASHBOARD` is replaced by `SPACE_CLUSTER_DASHBOARD`, and still read when the
    new one is empty
  - **Known limitation**: the relay works request by request, websockets and streamed requests are refused at once
    (`501`): pod logs, terminals and live updates of the dashboard are not available
- **Generic dashboard relay**, for any web dashboard and any type of cluster, driven by dashboard profiles
  (`DashboardProfile`): the templates of the headers injected (`Authorization: Bearer {token}`), the entry path, the
  HTML snippet inserted in the relayed pages, the rewriting of the base path, the path aliases
  - Built-in profiles: `headlamp`, `kubernetes-dashboard`; extensions can add their own by decorating
    `teknoo.space.dashboard.profiles`
  - New dashboard profile option `localResponses`: `GET` paths answered by Space with a JSON body, without reaching
    the dashboard. The `headlamp` profile answers `{}` on `/me`, Headlamp reads the user from a `SelfSubjectReview`
  - `ConfigClusterInterface` exposes the dashboard type and the credential of an administrator on the dashboard
    (`dashboardType`, `dashboardAdminToken`)
  - New field `dashboardType` on the clusters registered by the accounts (form, API, MongoDB). A cluster registered
    before has no dashboard type, so no dashboard, until a type is chosen in its form
  - The resolution of the dashboard to relay (new step `ResolveDashboardTarget`) is separated from the HTTP transport
    (`DashboardFrameInterface`)
  - **Breaking**: `ClustersInfoInterface` and `DashboardFrameInterface` move to
    `Teknoo\Space\Contracts\Recipe\Step\Cluster`, their implementations `ClustersInfo` and `DashboardFrame` to
    `Teknoo\Space\Infrastructures\Symfony\Recipe\Step\Cluster`
- `ROLE_PENDING`: a user attached to no account, limited to the dashboard (a message), its settings, its password
  and its 2FA. The API, the API keys and the JWT are refused to it
  - **Breaking**: the first sign-in with OAuth creates a user with `ROLE_PENDING` (before: no role)
  - The admin user form gives the choice `pending`: alone, and refused to a user of an account
  - Attached to an account by the administration, the user gets `ROLE_USER` and must sign in again
- Hooks: `AbstractHook` passes the called command, without its options, as second argument of the success of the
  promise.
- `HookingDeployment` logs the command called by the hook in the history, under the key `hook_command` (`null` if the
  hook does not provide it), next to `hook_output`.
- A hook defined without timeout has 600 seconds instead of 240, the network can be slow
- East Common 4.9 adds a unique sparse index on `authData.tokens.token_digest` to `User`: create it and clear the
  Doctrine metadata cache when upgrading
- New optional env var `MERCURE_COOKIE_NAME`, the name of the subscriber cookie, by default the one of the protocol
  of the hub
- Dev stack: MongoDB 9, as in production
- Update `teknoo.space.assets.version`
- Tests: Behat coverage of the dashboard page and of the dashboard relay
- Tests: valid cron expression in the jobs fixtures, and Behat coverage of a persistent volume shared by two
  containers of a pod and by a scheduled job, with the options of the Kubernetes CronJobs
- Tests: Behat coverage of the CSRF checks and of the scheduled jobs on Docker Compose, new helpers for the tests of
  the extensions (`useProjectPaasFile()`, `useComposeExpectedDirectory()`)
- Update libs
  - East PaaS 5.11.7 (scheduled jobs on the Docker Compose hosts), East Common 4.10.1, East Foundation 9.5.2
  - Recipe 7.3.2, States 7.1.13, PHP-DI Symfony Bridge 7.2, Kubernetes Client 2.1.1
  - Symfony 7.4.23/8.1.11, Symfony Flex 2.12
  - Symfony Mercure 0.10, Mercure Bundle 0.7
  - Doctrine MongoDB ODM 2.17.4
  - Scheb 2FA 8.7
  - Illuminate 13.42, Laravel Serializable Closure 2.2, Laminas Diactoros 3.10, Lcobucci Clock 3.7
  - Endroid QR Code 6.2, Guzzle 7.16
  - PHPUnit 13.4.6, PHPStan 2.3.5, Behat PHPUnit Assertions 1.1

#### Docs
- `documentation/configuration.md`: web dashboard, new env vars (including `MERCURE_COOKIE_NAME`) and catalog key,
  residual risk of the relay of the external dashboards
- The `404` logged by Headlamp on `apis/<group>/<version>` are its probes of the API versions the cluster does not
  serve, with or without Space

## [2.6.0-beta6] - 2026-11-10
### Beta Release
#### Fix
- Remove doctrine/common

## [2.6.0-beta5] - 2026-11-07
### Beta Release

#### Evolutions
- A hook defined without timeout has 600 seconds instead of 240, the network can be slow

## [2.6.0-beta4] - 2026-11-04
### Beta Release

#### Security
- The query or the body of a request can no longer define the options of a form (like `csrf_protection`) or an
  ingredient named by a class: only the attributes of the request (route defaults) can (East Foundation 9.5.1)
- The logout clears the Mercure subscriber cookie: the browser can no longer subscribe to the private topics of the
  user (Mercure Bundle 0.7)

#### Fixes
- A value that can not be converted to the type of a form field (e.g. `abc` in an integer field) shows the form again
  with its error, instead of a `500` (East Common 4.9.1)

#### Evolutions
- East Common 4.9 adds a unique sparse index on `authData.tokens.token_digest` to `User`: create it and clear the
  Doctrine metadata cache when upgrading
- Update libs
  - East Common 4.9.1, East Foundation 9.5.1
  - Symfony 7.4.23/8.1.11, Symfony Flex 2.12
  - Symfony Mercure 0.10, Mercure Bundle 0.7
  - Scheb 2FA 8.7
  - Illuminate 13.40, Laminas Diactoros 3.10, Lcobucci Clock 3.7, Endroid QR Code 6.2
  - PHPUnit 13.4.6, PHPStan 2.3.5

## [2.6.0-beta3] - 2026-10-28
### Beta Release

**Security**
- A member can no longer choose its subscription plan with a `subscriptionPlanId` sent in the request of its account
  settings: the default plan of a subscription comes from the new step `SetDefaultSubscriptionPlan`
- The namespace and its prefix can no longer be changed on the edit of an account by the administration: with
  `namespaceIsReadonly`, the fields are disabled, not only read-only in the page (East PaaS 5.11.5)
- The refresh of the quota and the reinstall of the registry from the web administration require a `POST` with a CSRF
  token (`403` without it, `405` with a `GET`). The API is not concerned
  - **Breaking**: custom templates must send a `POST` with `_token` (token id `teknoo_space_admin_account_task`)
- **Breaking**: a refusal of the firewall of the API (`403`, rules of `access_control`) has the JSON error envelope
  (`meta` and `data`), as the other errors of the API, not an HTML body
- **Breaking**: `ROLE_ADMIN` is restricted to the accounts (data, plan, users, status, quotas, registry), the users
  (without password), the lists of projects and jobs, the jobs (open, delete) and the dashboard. The other admin
  pages and endpoints (variables, clusters, environments, projects, start of jobs, media) and the members area answer `403`
  - The reinstall of an environment moves to the members area, always on the account of the user: a button beside the
    deletion in the account settings (`POST` with the CSRF token `teknoo_space_account_task`) and
    `POST /api/v1/account/environment/{envName}/{clusterName}/reinstall`
  - The administration still reads the environments and the clusters of an account, without changing them: in the
    edit of the account (name, type and master address of a cluster), and with
    `GET /api/v1/admin/account/{id}/environments` and `GET /api/v1/admin/account/{accountId}/clusters` (without
    credentials)
- **Breaking**: an administrator of Space has no member rights, and a user of an account can not get `ROLE_ADMIN`:
  remove the role or detach the user from its account first
- The admin user form has no password: a user created by the administration signs in through the recovery or OAuth
- The dashboard of a user without account, not administrator, no longer shows the clusters of the platform, their
  health and their version, but a message (new step `RenderWithoutAccount`)

**Fixes**
- The restart of a job through the API (`/api/v1/project/{projectId}/job/{jobId}/restart` and its admin twin)
  answered a `500`
  - **Breaking**: these endpoints are removed, create the job with `job/new`. The web restart does not change

**Evolutions**
- Hooks: `AbstractHook` passes the called command, without its options, as second argument of the success of the
  promise.
- `HookingDeployment` logs the command called by the hook in the history, under the key `hook_command` (`null` if the
  hook does not provide it), next to `hook_output`.
- `ROLE_PENDING`: a user attached to no account, limited to the dashboard (a message), its settings, its password
  and its 2FA. The API, the API keys and the JWT are refused to it
  - **Breaking**: the first sign-in with OAuth creates a user with `ROLE_PENDING` (before: no role)
  - The admin user form gives the choice `pending`: alone, and refused to a user of an account
  - Attached to an account by the administration, the user gets `ROLE_USER` and must sign in again

## [2.6.0-beta2] - 2026-10-22
### Beta Release

#### Fixes
- Headlamp logged a `401` on `/me`: its backend reads the user from the expiry claim of the token, absent from the
  service-account tokens. Space answers `{}` itself and Headlamp reads the user from a `SelfSubjectReview`, as before

#### Evolutions
- New dashboard profile option `localResponses`: `GET` paths answered by Space with a JSON body, without reaching the
  dashboard

#### Docs
- The `404` logged by Headlamp on `apis/<group>/<version>` are its probes of the API versions the cluster does not
  serve, with or without Space

## [2.6.0-beta1] - 2026-10-09
### Beta Release

#### Security
- The dashboard relay can not send the token to another host: the requested path is always appended after a `/`
  closing the dashboard address (a path like `@evil.test/x` turned the dashboard host into user info), and a path
  going up from the dashboard address (`..`, encoded or not) is refused
- A request with side effects relayed to the dashboard must be issued by Space itself (`Sec-Fetch-Site:
  same-origin`, or an `Origin` of the Space host), otherwise `403` (CSRF)
- The dashboards of the clusters registered by the accounts, whose address is supplied by the client, are relayed
  only when the new env var `SPACE_DASHBOARD_EXTERNAL_ENABLED` (default `false`) is enabled, and then only over https
  to a host whose addresses are all public (SSRF). Their address must be an https URL in the cluster form
- The relay never forwards the cookies nor the credentials of Space, nor the cookies or framing headers of the
  dashboard
- A dashboard is relayed only with a credential to inject (`403` otherwise)
- Residual risk, documented with the recommended mitigation (egress `NetworkPolicy`): a DNS rebinding between the
  check of the addresses of an external dashboard and the connection
- The deletions from the web interface (projects, jobs, clusters of an account, and in the administration accounts,
  projects, jobs, users and media), of an API key, and the disabling of the 2FA check a CSRF token (`403` without
  it). The API, authenticated by JWT, is not concerned
  - **Breaking**: custom templates must add `_token` to the deleting links, and disable the 2FA from a `POST` form
- The logout asks the browser to clear all the data of the site

#### Fixes
- The dashboard page embedded a frame for a cluster without configured dashboard (docker-compose clusters)
- The dashboard page failed for an environment hosted on a cluster registered by the account
- The dashboard relay forwarded neither the query string nor the body of the requests
- `DashboardFrameInterface` did not declare the environment name read by its implementation
- The dashboard frame of a cluster without dashboard (docker-compose clusters) answered a `500`, now a `404`
- An administrator of Space can not be a user of an account, the error is shown on the users field
- The API returns the errors of every field of a form, not only the ones of the form itself
- Out of the dev environment, the Content Security Policy blocked the inline handlers: the deleting links ask their
  confirmation again (and cancelling it no longer deletes), the copy buttons no longer submit their form, and the
  cluster selector of the dashboard works again
- The help of a form field is shown under it

#### Evolutions
- **Headlamp replaces the archived Kubernetes Dashboard**, as the web dashboard embedded in Space. Space still
  relays it and injects the credentials of the environment: users never sign in on the dashboard, and only see the
  namespace of their environment. Headlamp is served under a base path included in the dashboard address (Helm value
  `config.baseURL`, e.g. `http://headlamp.headlamp.svc/__headlamp/`)
  - **Breaking**: a cluster has a dashboard only with a dashboard address and a dashboard type, there is no default
    type: `dashboard_type` in the clusters catalog (`headlamp`, or `kubernetes-dashboard` for the legacy dashboard),
    `SPACE_CLUSTER_DASHBOARD_TYPE` for the cluster configured by environment variables
  - **Deprecated**: `SPACE_KUBERNETES_DASHBOARD` is replaced by `SPACE_CLUSTER_DASHBOARD`, and still read when the
    new one is empty
  - **Known limitation**: the relay works request by request, websockets and streamed requests are refused at once
    (`501`): pod logs, terminals and live updates of the dashboard are not available
- **Generic dashboard relay**, for any web dashboard and any type of cluster, driven by dashboard profiles
  (`DashboardProfile`): the templates of the headers injected (`Authorization: Bearer {token}`), the entry path, the
  HTML snippet inserted in the relayed pages, the rewriting of the base path, the path aliases
  - Built-in profiles: `headlamp`, `kubernetes-dashboard`; extensions can add their own by decorating
    `teknoo.space.dashboard.profiles`
  - New catalog key `dashboard_type` (for every type of cluster) and new env var `SPACE_CLUSTER_DASHBOARD_TYPE`
  - `ConfigClusterInterface` exposes the dashboard type and the credential of an administrator on the dashboard
    (`dashboardType`, `dashboardAdminToken`)
  - New field `dashboardType` on the clusters registered by the accounts (form, API, MongoDB). A cluster registered
    before has no dashboard type, so no dashboard, until a type is chosen in its form
  - The resolution of the dashboard to relay (new step `ResolveDashboardTarget`) is separated from the HTTP transport
    (`DashboardFrameInterface`)
  - **Breaking**: `ClustersInfoInterface` and `DashboardFrameInterface` move to
    `Teknoo\Space\Contracts\Recipe\Step\Cluster`, their implementations `ClustersInfo` and `DashboardFrame` to
    `Teknoo\Space\Infrastructures\Symfony\Recipe\Step\Cluster`
- Tests: Behat coverage of the dashboard page and of the dashboard relay
- Tests: East PaaS 5.8, valid cron expression in the jobs fixtures, and Behat coverage of a persistent volume shared
  by two containers of a pod and by a scheduled job, with the options of the Kubernetes CronJobs
- Requires East PaaS 5.11.2 (scheduled jobs on the Docker Compose hosts), East Common 4.8.1 and East Foundation 9.4
- New optional env var `MERCURE_COOKIE_NAME`, the name of the subscriber cookie, by default the one of the protocol
  of the hub
- Dev stack: MongoDB 9, as in production
- Update `teknoo.space.assets.version`
- Tests: Behat coverage of the CSRF checks and of the scheduled jobs on Docker Compose, new helpers for the tests of
  the extensions (`useProjectPaasFile()`, `useComposeExpectedDirectory()`)

#### Docs
- `documentation/configuration.md`: web dashboard, new env vars and catalog key, residual risk of the relay of the
  external dashboards
- `documentation/configuration.md`: `MERCURE_COOKIE_NAME`

## [2.5.1] - 2026-10-08
### Stable Release
#### Evolutions
- Support Symfony 8.1 and last Symfony Mercure integration

## [2.5.0] - 2026-10-08
### Stable Release

#### Security
- The web process no longer operates a cluster nor a Docker host: registry and environment install / reinstall, quota
  refresh and environment removal are tasks run by the `new_task` worker
- Each service only receives the environment variables it needs (compose files and php-fpm pool whitelist)
- Jobs remove the cluster credentials written on the worker at the end of each stage
- A cluster token designating a file of the worker is refused, unless the new env var
  `SPACE_KUBERNETES_CLIENT_ALLOW_TOKEN_FILE` (default `false`) is enabled
- `/api/v1/admin` is restricted to `ROLE_ADMIN` and denied to `ROLE_RECOVERY`
- API errors only return `code`, `message` and the `previous` errors (code and message): no more class, file and line
  of the exception
- The message of a server error (`5xx`) is replaced by `Internal Server Error` in API responses, except in the `dev`
  environment (DI parameter `teknoo.east.common.rendering.api.expose_server_error_message`)

#### Fixes
- Mercure: the pending pages granted the subscription cookie on the hub URL instead of the topic, and
  `FetchJobIdFromPending` generated a token authorizing nothing
- Mercure: the development stacks and `bin/config.sh` used an unreachable or incomplete hub URL
- "Nesting level too deep" when saving an `AccountHistory`: the history is limited to 90 entries, longer ones are
  truncated on their next update
- `traefik2` no longer writes the `router.entrypoints` annotation, which pinned the router to a single entrypoint
- HNC subnamespace anchors are created on their real resource path `subnamespaceanchors`
- The `Health` step reported only the last Kubernetes cluster of the catalog
- `UserVoter` returned the wrong reason key on the granted path
- `SendEmail` did not enforce `SPACE_MAIL_MAX_ATTACHMENTS` as the real maximum
- The creation date of an API key created from the web form is now stored
- The login (`POST /api/v1/login`) no longer requires the header `Content-Type: application/json`

#### Evolutions
- **Docker Compose deployment target**, beside Kubernetes: a remote Docker host reached by SSH and managed with
  Ansible, with cluster provisioning, job deployment, Traefik v3 routing, DNS and TLS
  - New `SPACE_DC_*` env vars (SSH, Traefik, Docker); `SPACE_DC_TIMEOUT` is `900` seconds by default
  - Public TCP/UDP services are published as host ports
  - The account registry is exposed through the host's Traefik as `<namespace>-registry.<docker host>`; it requires a
    DNS record and a certificate on Traefik
  - Scripts `dc-start`, `dc-stop`, `dc-status`, `dc-logs` and `dc-cleanup`
  - Enterprise extension: `InstallDockerHost` plan, Trivy vulnerability and audit reports (web UI and CLI command)
- **Tasks**: the `new_job` worker becomes `new_task` and runs any task, not only the creation of jobs
  - `MESSENGER_NEW_JOB_DSN` becomes `MESSENGER_NEW_TASK_DSN`
  - `NewJob*` / `CallNewJob*` become `NewTask*` / `CallNewTask*`, `JobUrlPublisher` becomes `TaskUrlPublisher`,
    `new_job_id` / `newJobId` become `task_id` / `taskId`, `newJobResult` becomes `taskResult`
  - The admin provisioning pages and their API twins queue a task (`AccountTaskDispatch` plan) and record it in the
    account history; the API response returns the `taskId`
  - `AccountRegistry` records the cluster hosting it (`cluster_name`, nullable), reused by a reinstall
- **Mercure hub 1.0** support
  - New env var `MERCURE_PROTOCOL_VERSION` (`0.x` by default), read at container compilation: a warmup is needed
    after a change, and every PHP process needs the same value
  - New env var `MERCURE_JWT_ISSUER` (default `https://localhost`), the `iss` claim of the tokens: it must match the
    issuer trusted by the hub (`MERCURE_TRUSTED_ISSUERS`)
  - New env var `INTERNAL_SERVER_NAME` (default `https://web`), the internal name of the FrankenPHP web server
  - Every development stack runs a 1.0 hub: `dunglas/mercure:v1` (`MERCURE_IMAGE_TAG` to override) or the module
    embedded in FrankenPHP 1.13
- **Valkey replaces Redis** as the session store (Redis licence change); `phpredis` and Symfony
  `RedisSessionHandler` are kept
  - New env vars `SPACE_VALKEY_HOST` and `SPACE_VALKEY_PORT`; the session template is now
    `framework.session.backend.valkey.yaml.dist`
  - `SPACE_REDIS_HOST` and `SPACE_REDIS_PORT` are deprecated, still read when `SPACE_VALKEY_*` are not set
- **API keys and JWT tokens are provided by East Common 4.6**; paths, web pages and templates are unchanged
  - Routes renamed:
    - `space_api_v1_login_check` becomes `_teknoo_common_api_jwt_login`
    - `space_api_v1_jwt_generate_token` becomes `_teknoo_common_api_jwt_create`
    - `space_my_settings_jwt_token` becomes `_teknoo_common_jwt_create`
    - `space_my_settings_list_api_keys` becomes `_teknoo_common_api_keys_manage`
    - `space_my_settings_remove_api_keys` becomes `_teknoo_common_api_keys_delete`
  - API authentication failures (`401`) use the format of the other errors (`meta` and `data`)
  - New DI parameters `teknoo.east.common.bundle.api_keys.token_prefix` (`sp_`) and
    `teknoo.east.common.bundle.jwt.max_days_to_live` (`SPACE_JWT_MAX_DAYS_TO_TIVE`);
    `teknoo.space.api_key_authenticated_user_provider.class` is replaced by
    `teknoo.east.common.bundle.api_keys_authenticated_user_provider.class`
  - Translation keys renamed to `teknoo.east.common.api_keys.*` and `teknoo.east.common.jwt.*`
  - No database migration; the Doctrine metadata cache must be cleared when upgrading
- `traefik3` is accepted as an alias of `traefik2` in `SPACE_INGRESS_PROVIDER_JSON`
- **Web UI**
  - Account edit pages and user page show the account history, with refresh buttons
  - Project form: a cluster only shows the fields its type uses, with per-type labels
  - The hierarchical namespaces switch, deprecated by Kubernetes, is hidden in the cluster forms unless
    `SPACE_SHOW_HNC_FIELD` is enabled (`0` by default, web only); the API is unchanged, the flag will be removed in
    Space 3
- **Hooks**: new DI entry `teknoo.space.hooks_collection.default_timeout` (`240`); the `execute_job` worker warns at
  start-up when `SPACE_WORKER_TIME_LIMIT` is lower than a configured timeout
- **Images and development stack**
  - The `php-cli` image ships `ansible-core`, `openssh-client` and an `en_US.UTF-8` locale
  - The `cli_execute` image behaves like the production builder (rootless `buildah` / `containerd` / `nerdctl`,
    `space-run`), logs into the global registry and pre-pulls the hook images listed in the new `SPACE_BUILDER_HOOKS`
  - New `valkey` service (`valkey/valkey:9.1-alpine`); FrankenPHP image pinned on `dunglas/frankenphp:1.13-php8.5`
- Remove the unused `cleanHtml` argument from the API v1 routes
- Update `teknoo.space.assets.version`
- Tests: Behat coverage of Docker Compose deployments and of the East PaaS `v1.2` expose shortcuts, new step
  `Space executes the pending tasks`; PHPUnit 100% line coverage of `domain/`, `src/` and `infrastructures/`
- Update libs
  - East PaaS 5.7.4, East Common 4.6, East Foundation 9.2.4, Kubernetes Client 2.1, Recipe 7.3, States 7.1.12
  - Symfony 7.4.20/8.1.8, 8.0 is no longer supported; `symfony/twig-bridge` required in `^7.4.19||>=8.1.7`
  - Symfony Mercure 0.8, Mercure Bundle 0.5
  - Twig 3.30
  - Doctrine MongoDB ODM 2.17.1
  - Illuminate 13.34
  - Guzzle 7.15 (8 supported)
  - Monolog 3.12.1, Symfony Monolog Bundle 4.1
  - Flysystem 3.36
  - Scheb 2FA 8.6.1
  - Behat 4, Gherkin 4.18, PHPUnit 13.4.1, PHPStan 2.3

## [2.5.0-rc] - 2026-10-06
### RC Release

#### Security
- The web process no longer operates a cluster nor a Docker host: registry and environment install / reinstall, quota
  refresh and environment removal are tasks run by the `new_task` worker
- Each service only receives the environment variables it needs (compose files and php-fpm pool whitelist)
- Jobs remove the cluster credentials written on the worker at the end of each stage
- A cluster token designating a file of the worker is refused, unless the new env var
  `SPACE_KUBERNETES_CLIENT_ALLOW_TOKEN_FILE` (default `false`) is enabled
- `/api/v1/admin` is restricted to `ROLE_ADMIN` and denied to `ROLE_RECOVERY`
- API errors only return `code`, `message` and the `previous` errors (code and message): no more class, file and line
  of the exception
- The message of a server error (`5xx`) is replaced by `Internal Server Error` in API responses, except in the `dev`
  environment (DI parameter `teknoo.east.common.rendering.api.expose_server_error_message`)

#### Fixes
- Mercure: the pending pages granted the subscription cookie on the hub URL instead of the topic, and
  `FetchJobIdFromPending` generated a token authorizing nothing
- Mercure: the development stacks and `bin/config.sh` used an unreachable or incomplete hub URL
- "Nesting level too deep" when saving an `AccountHistory`: the history is limited to 90 entries, longer ones are
  truncated on their next update
- `traefik2` no longer writes the `router.entrypoints` annotation, which pinned the router to a single entrypoint
- HNC subnamespace anchors are created on their real resource path `subnamespaceanchors`
- The `Health` step reported only the last Kubernetes cluster of the catalog
- `UserVoter` returned the wrong reason key on the granted path
- `SendEmail` did not enforce `SPACE_MAIL_MAX_ATTACHMENTS` as the real maximum
- The creation date of an API key created from the web form is now stored
- The login (`POST /api/v1/login`) no longer requires the header `Content-Type: application/json`

#### Evolutions
- **Docker Compose deployment target**, beside Kubernetes: a remote Docker host reached by SSH and managed with
  Ansible, with cluster provisioning, job deployment, Traefik v3 routing, DNS and TLS
  - New `SPACE_DC_*` env vars (SSH, Traefik, Docker); `SPACE_DC_TIMEOUT` is `900` seconds by default
  - Public TCP/UDP services are published as host ports
  - The account registry is exposed through the host's Traefik as `<namespace>-registry.<docker host>`; it requires a
    DNS record and a certificate on Traefik
  - Scripts `dc-start`, `dc-stop`, `dc-status`, `dc-logs` and `dc-cleanup`
  - Enterprise extension: `InstallDockerHost` plan, Trivy vulnerability and audit reports (web UI and CLI command)
- **Tasks**: the `new_job` worker becomes `new_task` and runs any task, not only the creation of jobs
  - `MESSENGER_NEW_JOB_DSN` becomes `MESSENGER_NEW_TASK_DSN`
  - `NewJob*` / `CallNewJob*` become `NewTask*` / `CallNewTask*`, `JobUrlPublisher` becomes `TaskUrlPublisher`,
    `new_job_id` / `newJobId` become `task_id` / `taskId`, `newJobResult` becomes `taskResult`
  - The admin provisioning pages and their API twins queue a task (`AccountTaskDispatch` plan) and record it in the
    account history; the API response returns the `taskId`
  - `AccountRegistry` records the cluster hosting it (`cluster_name`, nullable), reused by a reinstall
- **Mercure hub 1.0** support
  - New env var `MERCURE_PROTOCOL_VERSION` (`0.x` by default), read at container compilation: a warmup is needed
    after a change, and every PHP process needs the same value
  - New env var `MERCURE_JWT_ISSUER` (default `https://localhost`), the `iss` claim of the tokens: it must match the
    issuer trusted by the hub (`MERCURE_TRUSTED_ISSUERS`)
  - New env var `INTERNAL_SERVER_NAME` (default `https://web`), the internal name of the FrankenPHP web server
  - Every development stack runs a 1.0 hub: `dunglas/mercure:v1` (`MERCURE_IMAGE_TAG` to override) or the module
    embedded in FrankenPHP 1.13
- **Valkey replaces Redis** as the session store (Redis licence change); `phpredis` and Symfony
  `RedisSessionHandler` are kept
  - New env vars `SPACE_VALKEY_HOST` and `SPACE_VALKEY_PORT`; the session template is now
    `framework.session.backend.valkey.yaml.dist`
  - `SPACE_REDIS_HOST` and `SPACE_REDIS_PORT` are deprecated, still read when `SPACE_VALKEY_*` are not set
- **API keys and JWT tokens are provided by East Common 4.6**; paths, web pages and templates are unchanged
  - Routes renamed:
    - `space_api_v1_login_check` becomes `_teknoo_common_api_jwt_login`
    - `space_api_v1_jwt_generate_token` becomes `_teknoo_common_api_jwt_create`
    - `space_my_settings_jwt_token` becomes `_teknoo_common_jwt_create`
    - `space_my_settings_list_api_keys` becomes `_teknoo_common_api_keys_manage`
    - `space_my_settings_remove_api_keys` becomes `_teknoo_common_api_keys_delete`
  - API authentication failures (`401`) use the format of the other errors (`meta` and `data`)
  - New DI parameters `teknoo.east.common.bundle.api_keys.token_prefix` (`sp_`) and
    `teknoo.east.common.bundle.jwt.max_days_to_live` (`SPACE_JWT_MAX_DAYS_TO_TIVE`);
    `teknoo.space.api_key_authenticated_user_provider.class` is replaced by
    `teknoo.east.common.bundle.api_keys_authenticated_user_provider.class`
  - Translation keys renamed to `teknoo.east.common.api_keys.*` and `teknoo.east.common.jwt.*`
  - No database migration; the Doctrine metadata cache must be cleared when upgrading
- `traefik3` is accepted as an alias of `traefik2` in `SPACE_INGRESS_PROVIDER_JSON`
- **Web UI**
  - Account edit pages and user page show the account history, with refresh buttons
  - Project form: a cluster only shows the fields its type uses, with per-type labels
  - The hierarchical namespaces switch, deprecated by Kubernetes, is hidden in the cluster forms unless
    `SPACE_SHOW_HNC_FIELD` is enabled (`0` by default, web only); the API is unchanged, the flag will be removed in
    Space 3
- **Hooks**: new DI entry `teknoo.space.hooks_collection.default_timeout` (`240`); the `execute_job` worker warns at
  start-up when `SPACE_WORKER_TIME_LIMIT` is lower than a configured timeout
- **Images and development stack**
  - The `php-cli` image ships `ansible-core`, `openssh-client` and an `en_US.UTF-8` locale
  - The `cli_execute` image behaves like the production builder (rootless `buildah` / `containerd` / `nerdctl`,
    `space-run`), logs into the global registry and pre-pulls the hook images listed in the new `SPACE_BUILDER_HOOKS`
  - New `valkey` service (`valkey/valkey:9.1-alpine`); FrankenPHP image pinned on `dunglas/frankenphp:1.13-php8.5`
- Remove the unused `cleanHtml` argument from the API v1 routes
- Update `teknoo.space.assets.version`
- Tests: Behat coverage of Docker Compose deployments and of the East PaaS `v1.2` expose shortcuts, new step
  `Space executes the pending tasks`; PHPUnit 100% line coverage of `domain/`, `src/` and `infrastructures/`
- Update libs
  - East PaaS 5.7.3, East Common 4.6, East Foundation 9.2.4, Kubernetes Client 2.1, Recipe 7.3, States 7.1.12
  - Symfony 7.4.20/8.1.8, 8.0 is no longer supported; `symfony/twig-bridge` required in `^7.4.19||>=8.1.7`
  - Symfony Mercure 0.8, Mercure Bundle 0.5
  - Twig 3.30
  - Doctrine MongoDB ODM 2.17.1
  - Illuminate 13.34
  - Guzzle 7.15 (8 supported)
  - Monolog 3.12.1, Symfony Monolog Bundle 4.1
  - Flysystem 3.36
  - Scheb 2FA 8.6.1
  - Behat 3.34, Gherkin 4.18, PHPUnit 13.4.1, PHPStan 2.3

#### Docs
- Docker Compose deployment target, its `SPACE_DC_*` variables, and which process reads which variable
- Mercure 1.0: hub of each stack and `MERCURE_*` variables (`documentation/configuration.md`, `requirements.md`)
- `documentation/api.md`: format of errors and organization of the route files
- `documentation/domain.md`: API keys and JWT configuration are provided by East Common

## [2.5.0-beta8] - 2026-09-30
### Beta Release

#### Security
- API errors only return `code`, `message` and the `previous` errors (code and message): no more class, file and line
  of the exception.
- The message of a server error (`5xx`) is replaced by `Internal Server Error` in API responses, except in the `dev`
  environment (DI parameter `teknoo.east.common.rendering.api.expose_server_error_message`).

#### Fixes
- The creation date of an API key created from the web form is now stored.
- The login (`POST /api/v1/login`) no longer requires the header `Content-Type: application/json`.

#### Evolutions
- API keys and JWT tokens are provided by East Common 4.6: objects, Symfony user and provider, forms, steps, plans,
  endpoints, routes and Doctrine mapping. The Space classes are removed. Paths, web pages and templates are unchanged.
- The routes are imported from East Common, their names change:
  - `space_api_v1_login_check` becomes `_teknoo_common_api_jwt_login`.
  - `space_api_v1_jwt_generate_token` becomes `_teknoo_common_api_jwt_create`.
  - `space_my_settings_jwt_token` becomes `_teknoo_common_jwt_create`.
  - `space_my_settings_list_api_keys` becomes `_teknoo_common_api_keys_manage`.
  - `space_my_settings_remove_api_keys` becomes `_teknoo_common_api_keys_delete`.
- Authentication failures of the API (`401`) use the format of the other errors (`meta` and `data`), instead of
  `{"error": "..."}` for the login and `{"code": 401, "message": "..."}` for the JWT token.
- No database migration: API keys already persisted keep the class name `Teknoo\Space\Object\Persisted\ApiKeysAuth`
  in `users.authData`, mapped to the East Common class by the Doctrine listener `AuthDataDiscriminatorMapListener`.
  The Doctrine metadata cache must be cleared when upgrading.
- DI parameters:
  - New `teknoo.east.common.bundle.api_keys.token_prefix` (`sp_`) and
    `teknoo.east.common.bundle.jwt.max_days_to_live` (`SPACE_JWT_MAX_DAYS_TO_TIVE`).
  - `teknoo.space.api_key_authenticated_user_provider.class` is replaced by
    `teknoo.east.common.bundle.api_keys_authenticated_user_provider.class`.
- Translation keys of the API key and JWT forms are renamed to `teknoo.east.common.api_keys.*` and
  `teknoo.east.common.jwt.*`.

#### Docs
- `documentation/api.md`: format of errors and organization of the route files.
- `documentation/domain.md`: API keys and JWT configuration are provided by East Common.

## [2.5.0-beta7] - 2026-09-28
### Beta Release
- Update libs
  - East PaaS 5.7.3

## [2.5.0-beta6] - 2026-09-28
### Beta Release
- New env var `SPACE_KUBERNETES_CLIENT_ALLOW_TOKEN_FILE` (default `false`), for the DI parameter
  `teknoo.east.paas.kubernetes.token.allow_file`
- Fix `SPACE_DC_HTTPS_BACKEND_INSECURE_SKIP_VERIFY` and `SPACE_DC_REGISTRY_TLS`: the value `false` was read as `true`

## [2.5.0-beta5] - 2026-09-28
### Beta Release
- Jobs remove the cluster credentials written on the worker at the end of each stage (East PaaS 5.7.2)
- A cluster token designating a file of the worker is refused, unless the DI parameter
  `teknoo.east.paas.kubernetes.token.allow_file` is enabled (East PaaS 5.7.2)
- HNC subnamespace anchors are created on their real resource path `subnamespaceanchors` (Kubernetes Client 2.1)
- Behat: Docker Compose runner doubles adapted to the East PaaS 5.7.2 `RunnerFactory`
- Update libs
  - East PaaS 5.7.2
  - Kubernetes Client 2.1.0
  - Recipe 7.3.0
  - Twig 3.30
  - Behat 3.34, Gherkin 4.18

## [2.5.0-beta4] - 2026-09-25
### Beta Release
- **Cluster operations move to the `new_task` worker**: the web process no longer talks to Kubernetes or to a
  Docker host, it queues a task and records a "task queued" line in the account history
  - Registry install / reinstall, environment install / reinstall, quota refresh and environment removal are
    tasks, run by the new `AccountProvisioningTask` and `AccountEnvironmentsDeletionTask` plans
  - The admin provisioning pages and their API twins share the new `AccountTaskDispatch` plan; the API
    response returns the `taskId`
  - The Kubernetes and Docker Compose provisioning plans are pure sub-recipes, without HTTP or access control
- **Each service only receives the variables it needs** (compose files and php-fpm pool whitelist)
  - `web` loses the OCI registry, cluster issuer, registry root namespace, HNC, storage, job root and
    Kubernetes version level settings
  - `cli_new_task` gains the clusters catalog, Kubernetes client, namespaces, OCI registry, storage and
    `SPACE_DC_*` settings
  - The `php-cli` image ships `ansible-core`, `openssh-client` and an `en_US.UTF-8` locale
  - The documentation lists which process reads which variable and where the asymmetric keys go
- **Mercure hub 1.0** support
  - New env var `MERCURE_PROTOCOL_VERSION` (`0.x` by default), read at container compilation: a warmup is
    needed after a change, and every PHP process needs the same value
  - New env var `MERCURE_JWT_ISSUER` (default `https://localhost`), the `iss` claim of the tokens
  - `compose.fpm.yml` and the legacy stack run `dunglas/mercure:v1` (`MERCURE_IMAGE_TAG` to override) in
    `1.0`; the FrankenPHP stacks stay in `0.x` (embedded Mercure 0.24 module)
  - New env var `INTERNAL_SERVER_NAME` (default `https://web`), the internal name of the FrankenPHP web
    server the workers publish to
- **Valkey replaces Redis** as the session store (Redis licence change); `phpredis` and Symfony
  `RedisSessionHandler` are kept
  - The dev stack builds a `valkey` service (`valkey/valkey:9.1-alpine`)
  - New env vars `SPACE_VALKEY_HOST` and `SPACE_VALKEY_PORT`; the session template is now
    `framework.session.backend.valkey.yaml.dist`
  - `SPACE_REDIS_HOST` and `SPACE_REDIS_PORT` are deprecated, still read when `SPACE_VALKEY_*` are not set
- **Docker Compose**
  - The stacks generated with East PaaS 5.7 really run: per-key `secrets`/`configs`, per-container
    `env_file`, `<project>-private` network, service DNS aliases, project-prefixed Traefik resources
  - The account registry is exposed through the host's Traefik as `<namespace>-registry.<docker host>` (the
    account `registryUrl`); it requires a DNS record and a certificate on Traefik
  - A `docker-compose` account cluster no longer forces the registry support on: the form value is honoured
  - New env vars `SPACE_DC_NETWORK_INTERNAL` (default `false`) and `SPACE_DC_TRAEFIK_CERTS_MOUNT_DIR`
    (default `SPACE_DC_TRAEFIK_CERTS_DIR`)
  - `SPACE_DC_TRAEFIK_ENTRYPOINT_TCP` and `SPACE_DC_TRAEFIK_ENTRYPOINT_UDP` are removed: public TCP/UDP
    services are published as host ports
  - A quota refresh on a Docker Compose cluster is recorded in the history as not applicable
- `AccountRegistry` records the cluster hosting it (`cluster_name`, nullable); a reinstall reuses it instead of
  picking the first cluster again. Existing registries get it recorded on their next reinstall
- **Ingress**
  - `traefik2` no longer writes the `router.entrypoints` annotation, which pinned the router to a single
    entrypoint (`404` on the other port)
  - `traefik3` is accepted as an alias of `traefik2` in `SPACE_INGRESS_PROVIDER_JSON`
- **Web UI**
  - Account edit pages: refresh buttons on the page and on the account history; the user page shows the
    account history too
  - Project form: a cluster only shows the fields its type uses, with per-type labels; the SSH username of a
    Docker Compose cluster is read only on a locked cluster
  - The hierarchical namespaces switch, deprecated by Kubernetes, is hidden in the cluster forms; new env var
    `SPACE_SHOW_HNC_FIELD` (`0` by default, web only) to show it. The API is unchanged; the flag will be
    removed in Space 3
- **Hooks**
  - New DI entry `teknoo.space.hooks_collection.default_timeout` (`240`), the timeout of a hook defined
    without one
  - The `execute_job` worker warns at start-up when `SPACE_WORKER_TIME_LIMIT` is lower than one of the
    configured timeouts
- **Development stack**
  - The `cli_execute` image (`build.dev/php-buildah`) behaves like the production builder: rootless
    `buildah` / `containerd` / `nerdctl`, `ansible-core`, `openssh-client` and the `space-run` hook launcher
  - `cli_execute` gets a `builder_containerd` volume, logs into the global registry
    (`SPACE_OCI_GLOBAL_REGISTRY_URL` / `_USERNAME` / `_PWD`) and pre-pulls in the background the hook images
    listed in the new `SPACE_BUILDER_HOOKS`
- **Fixes**
  - Mercure: the pending pages granted the subscription cookie on the hub URL instead of the topic, and
    `FetchJobIdFromPending` generated a token authorizing nothing
  - Mercure: the legacy and FrankenPHP stacks published to an unreachable `https://localhost` hub; on
    FrankenPHP every task failed and was dropped
  - The admin quota refresh, broken since the provisioning moved to the worker: the quota is re-applied on
    every environment of the account, with the plan of its cluster type
  - "Nesting level too deep" when saving an `AccountHistory`: the history is limited to 90 entries, longer
    ones are truncated on their next update
  - Saving a project from the web emptied the SSH username of its clusters, and was refused on a managed
    Docker Compose cluster
  - A Docker Compose deployment could not pull its images when the account registry was not hosted on the
    Docker host (`no basic auth credentials`). Existing environments need a reinstall
  - `UserVoter` returned the wrong reason key on the granted path
  - `SendEmail` did not enforce `SPACE_MAIL_MAX_ATTACHMENTS` as the real maximum
  - The `Health` step reported only the last Kubernetes cluster of the catalog
  - The Ansible inventory of the registry playbook stayed in the worker tmp dir: every playbook Space runs now
    goes through the new `PlaybookRunner`, which removes it after the run
- **Tests**
  - New Behat step `Space executes the pending tasks`
  - Behat coverage of the East PaaS `v1.2` expose shortcuts, on Kubernetes and Docker Compose
  - Docker Compose golden files regenerated for East PaaS 5.7 (`SPACE_DC_DUMP_GOLDEN=1`), the generated
    `compose.yaml` is checked with `docker compose config` when Docker is available
  - PHPUnit: 100% line coverage of `domain/`, `src/` and `infrastructures/`
- Update documentations
- Update `teknoo.space.assets.version`
- Update libs
  - East PaaS 5.7.1
  - East Foundation Symfony 9.2.3
  - Teknoo States 7.1.11
  - Symfony 7.4.19/8.1.7, and `symfony/twig-bridge` required in `^7.4.19||>=8.1.7` (older versions break the
    form rendering with Twig 3.29)
  - Twig 3.29
  - Symfony Monolog Bundle 4.1.0
  - Illuminate 13.33
  - PHPStan 2.2.16, PHPUnit 13.3.5

## [2.5.0-beta3] - 2026-09-11
### Beta Release
- Rename JobUrlPublisher to TaskUrlPublisher and `newJobResult` to `taskResult` in the pending API templates,
  to complete the Job to Task renaming started in beta2
- Restrict `/api/v1/admin` to ROLE_ADMIN and deny ROLE_RECOVERY
- Remove the unused `cleanHtml` argument from the API v1 routes
- Keep the SSH username in ClusterCredentials for Docker Compose clusters, in AddManagedEnvironmentToProject
  and UpdateProjectCredentialsFromAccount
- Expose the AccountCluster type to Twig and make the cluster form's credential fields optional
- Increase the default `SPACE_DC_TIMEOUT` from 300 to 900 seconds
- Add Behat coverage for Docker Compose deployments with user isolation disabled
- Improve Docker Compose Behat tests and clean the Makefile output
- Fix the development MongoDB Dockerfile
- Update documentations
- Update libs
  - East PaaS 5.7 beta9
  - Symfony 7.4.18/8.1.6
  - Doctrine MongoDB ODM 2.17.1
  - Illuminate 13.31
  - Monolog 3.12
  - Flysystem 3.36
  - Behat 3.33, PHPUnit 13.3.3, PHPStan 2.2.13

## [2.5.0-beta2] - 2026-08-24
### Beta Release
- Add NewTaskInterface, rework NewJob to follow t, Transform NewJobHandler/Worker to NewTask to allow execute any new task
 in worker mode not only in web like docker install or kubernetes install later
- Rename CallNewJob to CallNewTask and CallNewJobInterface to CallNewTaskInterface
- Update any reference to new_job_id / newJobId to task_id / taskId
- Fix Symfony Messenger Config
- Update libs
  - Illuminate
  - Masterming/html5
  - Symfony 7.417/8.1.4
  - Guzzle

## [2.5.0-beta1] - 2026-07-31
### Beta Release
- **Docker Compose Deployment Target** — Full parallel path alongside Kubernetes. SSH key-based auth to a remote Docker host, managed via Ansible. Supports cluster provisioning and job deployment with Traefik v3 routing, DNS management, and TLS. 73 commits, 259 new files, 84 modified, +18,640 / −780 lines. All existing Kubernetes behavior byte-for-byte unchanged; full Behat suite passes without modification.
  - 4 new plans (cluster/job provisioning + unprovisioning), 4 new steps (validate, deploy, DNS, Traefik)
  - 13 new `SPACE_DC_*` environment variables for SSH, Traefik, and Docker configuration
  - 2 new Behat features (~3,786 scenario lines), 17 PHPUnit test files (~2,938 lines)
  - Enterprise extension: InstallDockerHost plan, Trivy vulnerability/audit reports UI, CLI command
  - Shell scripts: `dc-start`, `dc-stop`, `dc-status`, `dc-logs`, `dc-cleanup`

- Update vendor (diff vs `dev`):
  - `guzzlehttp/guzzle` `^7.13.2` → `^7.15.2||^8` (major support)
  - `illuminate/collections` `^13.18` → `^13.23.0`
  - `illuminate/contracts` `^13.18` → `^13.23.0`
  - `symfony/*` : Forbid 8.0, keep only 7.4 or 8.1, upgrade to 7.4.5 or 8.1.5
  - `teknoo/east-common-symfony` `^4.5.0` → `^4.5.1`
  - `teknoo/east-paas` `^5.7.0-beta4` (new)
  - `teknoo/east-paas-symfony` `^5.6.2` → `^5.7.0-beta4`
  - `teknoo/states` `^7.1.8` → `^7.1.9`
  - `doctrine/mongodb-odm` `^2.16.2` → `^2.16.3`
  - `laravel/serializable-closure` `^2.0.13` → `^2.0.15`
  - `league/mime-type-detection` `^1.16` → `^1.17`
  - `scheb/2fa-*` `^8.6.0` → `^8.6.1` (4 packages)

## [2.4.4] - 2026-06-24
### Stable Release
- Update vendor (CVE and bugfix)
  - guzzle
  - phpseclib/phpseclib
  - illuminate
  - doctrine/mongodb-odm
  - Remove useless webmozart/assert

## [2.4.3] - 2026-06-12
### Stable Release
- Update vendor
  - scheb/2fa

## [2.4.2] - 2026-06-12
### Stable Release
- Update vendor
  - illuminates libraries
  - spomky-labs/otphp
  - guzzlehttp/guzzle
  - symfony polyfill libraries
  - phpseclib
  - teknoo/east-foundation

## [2.4.1] - 2026-06-03
### Stable Release
- Add `HTTPS` as `transport`/`protocol` for services
- If a service use HTTPS, the port implementation is prefixed by `https-`
- Update Vendor
  - Guzzle
  - Illuminate
  - Symfony Polyfill CVE
  - Allow Symfony 8.1 expected Symfony form locked to 7.4 due to several BC in 8.1

## [2.4.0] - 2026-05-28
### Stable Release
- Upgrade to **Teknoo East PaaS 5.6** and **5.6.1**:
  - New DI parameter `teknoo.east.paas.kubernernes.version_level` (default `1.30`) targeting a specific
    Kubernetes API level. Injected into Deployment / StatefulSets / Job / CronJob transcribers.
  - When `>= 1.32`, manifests emit native image-volume sources (no init-container + emptyDir).
  - When `>= 1.36`, pod specs include `hostUsers: false` for user-namespace isolation.
  - 5.6.1: transcribers now read the live cluster version via `Client::version()` and clamp the configured
    `version_level` down to the cluster's (silent downgrade against an older cluster).
- New env var `SPACE_KUBERNETES_VERSION_LEVEL` (default `1.30`) exposed via the standard 3-layer pattern
  in `parameters.yaml` (`teknoo.space.default.east.paas.kubernetes.version_level` ->
  `teknoo.space.east.paas.kubernetes.version_level` -> `teknoo.east.paas.kubernernes.version_level`).
- Vendor updates:
  - Symfony 7.4.13 / 8.0.13 (multiple CVEs across console / framework-bundle / http-client / mime /
    process / runtime / security-bundle / security-http / string / web-profiler-bundle / yaml).
  - Guzzle `^7.10.5` and guzzlehttp/psr7.
  - Illuminate (contracts + collections) `^13.12.0`.
  - Twig `^3.27.0`.
  - PHPStan `^2.2.0`, PHPUnit `^13.1.13`
  - `teknoo/states` `^7.1.6`

## [2.3.6] - 2026-05-20
### Stable Release
- Update to Symfony 7.4.12/8.4.12 (multiple CVEs)
- Upgrade to East Common 4.5 and use UUID v7

## [2.3.5] - 2026-05-15
### Stable Release
- Update about restriction of locations of RSA keys to allow also there locations into /etc
 
## [2.3.4] - 2026-05-15
### Stable Release
- Update vendor:
  - Symfony 7.4.11 and 8.4.11
  - Symfony Contract
  - QA Tools
  - Illuminates
  - League Flysystem
- Fix several minor securities issues or riskies behaviors with wrong configuration

## [2.3.3] - 2026-05-01
### Stable Release
- Update vendor
  - Symfony 8.0.9 / 7.4.9
  - PhpStan fix
  - Illuminates libraries
  - Laravel Serializable Closure
  - Doctrine/persistence
  - Teknoo East PaaS 5.4.1 
- Force signing message in symfony messenger
- Fix false positive in PHPStan
- Fix dists files names

## [2.3.2] - 2026-04-23
### Stable Release
- Update vendor
  - illuminate libraries 
  - phpunit
  - phpstan
  - symfony/property-access
  - symfony/monolog-bundle
  - bacon/bacon-qr-code
  - phpseclib
- Update to Teknoo 
  - East Foundation 9.2.1
  - East Common 4.4.1
- Normalize Twig extensions about api in Space
- Fix issue with errors from Kubernetes Dashboard
- Optimize AGENTS file

## [2.3.1] - 2026-04-01
### Stable Release
- Update to Symfony `7.4.8` and `8.0.8`

## [2.3.0] - 2026-03-31
### Stable Release
- Migrate to `Tekno East Common` 4.4 and use `EastDataMapper`.

## [2.2.0] - 2026-03-28
### Stable Release
- Migrate to `Tekno East Foundation` 9.2
  - Migrate to `AutoTrait`
- Migrate to `Tekno East Common` 4.3
- Migrate to `Tekno East PaaS` 5.3
- Update Illuminate and Scheb 2fa
- Update League Flysystem
- Enable Stateless csrf
- Fix some typo
- Remove support of PHP 8.4

## [2.1.4] - 2026-03-13
### Stable Release
- Update
  - East Foundation 9.1.1
  - East Common 4.2.3
  - Illuminates
  - Guzzle
  - Symfony 8.0.7/7/4/7

## [2.1.3] - 2026-02-27
### Stable Release
- Update logos
- Update
  - Symfony 7.4.6 and 8.0.6
  - scheb/2fa
  - illuminates
  - phpstan

## [2.1.2] - 2026-02-20
### Stable Release
- Fix deprecation and use ingressClassName instead ingress.class

## [2.1.1] - 2026-02-20
### Stable Release
- Fix some errors on tests
- Update :
  - webmozart/assert
  - phpunit
  - phpstan
  - illuminate
  - knpuniversity/oauth2-client-bundle

## [2.1.0] - 2026-02-09
### Stable Release
- Update 
  - doctrine/event-manager
  - doctrine/mongodb-odm
  - illuminates
  - PHPUnit
  - endroid/qr-code
  - Teknoo East PaaS
- Fix BCBreack introduced into patch version of endroid/qr-code
- Fix some typo in tests and use interface instead final class
- Update State and PHPStan and fix bc breaks and false positives introduced in last patch version of phpstan (again)
- Improve AGENTS.md and allow Claude
- Fix dotEnv files
- Support differents ingresses providers and annotations about backend protocole thanks to env var
  * `SPACE_INGRESS_PROVIDER_JSON` : (json string).
  * `SPACE_INGRESS_PROVIDER_FILE` : (json file).
    * Dictionary's structure : `{'pattern': 'type'}` where :
    * `pattern` : (string) Regular expression to match against the ingress class name.
    * `type` : (string) Ingress provider type. Valid values: `nginx`, `traefik`, `traefik1`,
      `traefik2`, `haproxy`, `aws`, or `gce`. Defaults to `nginx` if no match or invalid type.

## [2.0.6] - 2026-01-27
### Stable Release
- Update to Symfony 7.4.5 and 8.0.5 (CVE)
- Update phpseclib/phpseclib
- Update illuminates libraries
- Fix some typos in Behat

## [2.0.5] - 2026-01-27
### Stable Release
- Fix issue introduced by Symfony Flex in 2.0.4 (custom `bundles.php` has been altered).
- Migrate `BundlesExtension::extendsBundles` into `src/Kernel.php` by overloading the method `registerBundles` to 
  prevent these error.

## [2.0.4] - 2026-01-26
### Stable Release
- Simplify configuration
- Fix some KERNEL_CLASS constant
- Update twig and jwt configuration
- Update 
  - Symfony 7.4.4 and 8.0.4
  - Sche/2fa
  - Illuminates
  - Doctrine
  - Phpunit

## [2.0.3] - 2026-01-13
### Stable Release
- Update Symfony 7.4.3 and 8.0.3
- Fix errors in tests about wrong date format in MongoDB
- Update spomky-labs/otphp
- Update illuminates
- Update sche/2fa
- Update doctrine/collections
- Add AGENTS.md
- Complete documenation about API

## [2.0.2] - 2025-12-24
### Stable Release
- Fix issue with uninitialized lazy object with doctrine and native proxy

## [2.0.1] - 2025-12-23
### Stable Release
- Support Symfony 7.4 and 8+
  - Drop support of Symfony 7.3 (EOL)
- Migrate in Symfony Bundle config files from Resources/config to config.
- Fix methods signatures about Dependency Injection in Symfony Bundle
- Fix bc break introduced into patch of phpstan and phpunit
- Support PHPStan 2.1.33+
- Support PHPUnit 12.5.3+

## [2.0.0] - 2025-11-12
### Stable Release
- Drop support of PHP 8.3
- Requires PHP 8.4
- Support Symfony 6.4.24+ or 7.3+
- Fix some bugs and QA issues
- Switch license from MIT to 3-Clause BSD
- Remove Blackfire integration (may come back later)
- Fix issue with reused promise in NewTaskHandler
- Fix issue with Kubernetes Client Http Client discovering
- Update API 
  - Add API `/api/v1/jwt/create-token` to regenerate new JWT token before its expiration.
  - Add API `/api/v1/login` JSON login with specific keys generated by the user in the WebUI. This api endpoint is not
    protected by JWT token. The json body must contain an object with attribute `username` and `token`. The token is the
    value generated in the new API Keys view, the username must be following `[token name]:[email]`.
- Fix some issues detected from tests
- Complete coverage on unit tests on Domain
- Fix icons in right menus
- Improve AOauth connect with different ENV Key name per provider
- Prevent Env var errors
- Prevent issue with malformed mail
- Fix documentations
- Switch to FrankenPHP instead of PHP-FPM
  - PHP CLI still used for worker, because pcntl is not available in worker mode in FrankenPHP. (Used only for signals)
- Update Dockerfile for FPM for dev environment
- Update libraries:
  - doctrine/mongodb-odm
  - doctrine collection
  - last Illuminates libraries
  - Mongodb ODM
  - Symfony 7.3.6
  - State 7.1
  - Recipe 7.2
  - East Foundation 9
  - East Common 4
  - East PaaS 5
  - PHPStan 2
  - zenstruck/messenger-test

## [2.0.0-RC10] - 2025-11-09
### RC Release
- Update to Symfony 7.3.6
- Update to State 7.1
- Update to Recipe 7.2
- Update zenstruck/messenger-test
- Last RC before stable

## [2.0.0-RC9] - 2025-10-28
### RC Release
- Update to Symfony 7.3.5
- Update last Illuminates libraries
- Update Mongodb ODM
- Fix documentations
- Switch to FrankenPHP instead of PHP-FPM
  - PHP CLI still used for worker, because pcntl is not available in worker mode in FrankenPHP. (Used only for signals)

## [2.0.0-RC8] - 2025-10-25
### RC Release
- Fix icons in right menus
- Improve AOauth connect with different ENV Key name per provider
- Prevent Env var errors
- Prevent issue with malformed mail
- Update Dockerfile for FPM for dev environment
- Update doctrine/mongodb-odm
- Update doctrine collection

## [2.0.0-RC7] - 2025-10-22
### RC Release
- Add API `/api/v1/jwt/create-token` to regenerate new JWT token before its expiration.  
- Add API `/api/v1/login` JSON login with specific keys generated by the user in the WebUI. This api endpoint is not 
  protected by JWT token. The json body must contain an object with attribute `username` and `token`. The token is the
  value generated in the new API Keys view, the username must be following `[token name]:[email]`.
- Update libraries

## [2.0.0-RC6] - 2025-10-09
### RC Release
- Update documentation

## [2.0.0-RC5] - 2025-10-06
### RC Release
- Fix some issues detected from tests
- Complete coverage on unit tests on Domain
- Update libs and Symfony

## [2.0.0-RC4] - 2025-09-11
### RC Release
- Fix PHPStan issues

## [2.0.0-RC3] - 2025-09-10
### RC Release
- Fix account status templates

## [2.0.0-RC2] - 2025-09-09
### RC Release
- Remove rector from dependencies, added by mistake

## [2.0.0-RC1] - 2025-09-05
### RC Release
- Drop support of PHP 8.3
- Requires PHP 8.4
- Support Symfony 6.4.24+ or 7.3+
  - Upgrade to last Symfony 3.1
- Update illuminate libraries
- Update Doctrine MongoDb libraries
- Update to Teknoo
  - States 7
  - Recipe 7
  - East Foundation 9
  - East Common 4
  - East PaaS 5
- Update to PHPStan 2
- Fix some bugs and QA issues
- Switch license from MIT to 3-Clause BSD
- Remove Blackfire integration (may come back later)
- Fix issue with reused promise in NewTaskHandler
- Fix issue with Kubernetes Client Http Client discovering 

## [2.0.0-beta3] - 2025-09-02
### Beta Release
- Fix issue with Kubernetes Client Http Client discovering 

## [2.0.0-beta2] - 2025-09-02
### Beta Release
- Fix issue with reused promise in NewTaskHandler

## [2.0.0-beta1] - 2025-08-31
### Beta Release
- Drop support of PHP 8.3
- Requires PHP 8.4
- Support Symfony 6.4.24+ or 7.3+
  - Upgrade to last Symfony 3.1
- Update to Teknoo 
  - States 7
  - Recipe 7
  - East Foundation 9
  - East Common 4
  - East PaaS 5
- Update to PHPStan 2
- Fix some bugs and QA issues
- Switch license from MIT to 3-Clause BSD
- Remove Blackfire integration (may come back later)

## [1.2.0] - 2025-07-04
### Stable Version
- Add capability to limit the number of projects per accounts, with a behavior like limit on environments
- Add status page about account subscriptions, quota and limit allowes
- Add status API about accounts' subscriptions, quota and limit allowes
- Disable button to create new environment or project when limits are reached
- Fix some issues in DI
- Update libraries:
  - PHPSecLib
  - Symfony 7.3.1
  - Teknoo libraries
  - Illuminates libraries
  - 2FA libraries
  - League Flysystem
  - PHPUnit and Behat

## [1.1.2] - 2025-06-03
### Stable Version
Update libraries :
- Symfony 7.3
- Symfony Flex
- Symfony Contracts
- PHP-DI
- Behat Gherkin and friends-of-behat/symfony-extensio
- Doctrine Mongodb ODM
- Other dev libraries

## [1.1.1] - 2025-05-22
### Stable Version
Update libraries :
- Scheb/2fa
- PHP-DI
- Illuminate
- Doctrine ODM
- Symfony 7.2.6
- Twig
- Laminas
- Endroid QRCode
- dev libraries : Phpunit, Behat

## [1.1.0] - 2025-04-17
### Stable Version
- Update libraries:
  - Illuminate
  - Symfony 7.2.5
  - Endroid/qr-code
  - Doctrine & Mongodb Odm Bundle and Mongo extension v2
  - Require Doctrine Persistence 4 
  - Omines Oauth2
  - Teknoo States, Recipe and East Foundation
  - Teknoo East PaaS 4.4
    - PaaS version update to `1.1`
    - Fix issues when different pods use same volumes' names
    - For persisted volumes, add `name` option to allow pods to share persistent volume
    - Always for persisted volumes, add `write-many` to allow concurrent writting (else only concurrent reading is allowed).
      - By Default, only if `write-many` is not set, the value is set to false when pod's replicas it's set to 1,
        else `write-many`'s default value is at true.
    - Fix issues in Kubernetes Pods Transcriber to not define ports when it is empty.
    - Add `restart-policy` to pod, with theses available values : `always`, `never` and `on-failure`. For `pods`, this entry
      is optional, and by default is at null. For job's pods, the default value is `never`.
  - PHPUnit 12
- Support of PHP 8.4
- Rename `Managed Cluster` as `Managed Environment`
- Rename `Plan` to `SubscriptionPlan`
- Add `Account Cluster` (with `AccountCluster` object, loader and writer, API endpoints, Web UI ) to allow users to
  register theirs owns (Kubernetes) clusters like defined clusters in the space configuration. Users can create
  `Accounts Environments` on these clusters, to be used as `Managed Environment`.
- Migrate `ClusterCatalog` to ingredient into cookbooks and recipes instead of constructors arguments to allow update
  it with account's clusters
  - `Teknoo\Space\Object\Config\Cluster` has a new property `isExternal`
    - If it is at `false`, the cluster is defined in the `Space` configuration
    - If it is at `true`, the cluster come from an `Account Cluster`
- Rename `$catalog` variables to `$clusterCatalog`
- Improve error response on API endpoints
- Add support of `Job` and cronjob:


    #Job
    jobs:
          <job-name>:
              pods: #mandatory, one or several pods. Keep the same syntax like pods
                  <pod name>: 
                       <pod definition>
              extends: <name> #optional to extends a job from the library
              completions: #optional
                  mode: common or indexed #similar to indexed completion in kubernetes
                  count: 3 #to launch 3 jobs
                  time-limit: 10 #time limit in second to set timeout the job (not a pod, but all pods)
                  success-on: [0, 4] #list of exit int status for a successful job
                  fail-on: [0, 4] #list of exit int status for a failed job
                  limit-on: nameof container to listen
              is-parallel: true #To launch 3*2 pods in parallel or sequential
              planning: during-deployment or scheduled
              schedule: 'crontab syntax' only if planning is set to 'scheduled'

- Support conditions in `*.paas.yaml`. Conditions can be used in anywhere in the file, expected scalar value.
  - The pattern is `if{<VARIABLE_NAME><OPERAND><EXPECTED VALUE>}`
    - With `<VARIABLE_NAME>` is a name of a variable passed to the job at its creation
    - `<OPERAND>` must be one of these :
      - `=`
      - `!=`
      - `<`
      - `>`
      - `<=`
      - `>=`
      - `is empty`
      - `isnot empty`
      - `is null`
      - `isnot null`
    - `<EXPECTED VALUE>` any value, can be wrapped by `"` but is not mandatory
  - If the condition is validated, all nodes under the condition will be merged with the parent node, else nodes will
    be dropped.
  - Nested conditions are allowed
    - Example:


      paas: #Dedicated to compiler
        version: v1
        requires:
          - set1
    
      #Defaults
      defaults:
        storage-provider: foo
    
      if{ENV=prod}:
        paas: #Dedicated to compiler
          version: v1.22
          quotas:
            -   category: compute
                type: cpu
                capacity: 3
                requires: 4
                if{PROVIDER=AWS}:
                  capacity: 2
                  requires: 1

- Fix ACL errors on subscribing user
- Fix issue in project editing vars in non executable project
- Fix error when Project is not fully completed and it is runned or with last Doctrine version
- Improve and fixes Behat tests
- Fix memory leaks in Behat
- Enable parallel tests in Behat
- Rewrite Behat features and scenario to be more understable
- Add status label on jobs list and job view to help developpers to know status.
- Update docker dev images : Update to PHP8.4 and RabbitMq 4. Fix compose.yml
- Fix issues in Kubernetes Pods Transcriber to not define ports when it is empty
- Add `restart-policy` to pod, with theses available values : `always`, `never` and `on-failure`. For `pods`, this entry
  is optional, and by default is at null. For job's pods, the default value is `never`
- Fix `write-many` behavior, by default it is at false when replica is to one, else it set to true. The defined value by
  developpers is always kept and used by PaaS.
- Improve Form options validation
- Fix doctrine odm mapping types
- Fix some issue in compose.yml and Makefile
- Fix typo in AbstractVarsMapper.php
- Fix CronJob and Job transcribers to delete existant jobs before replace them
- Add option `shelf-life` to job to define the TTL to keep the executed job after its completion, in second.
  By default, the value is set to 1h. If the option is set to null, no TTL will be applied.
- Fix behavior, jobs options and conditions require `paas.version` define to `v1.1`. If the PaaS file is set to the `v1`
  version, conditions and jobs are not available, compilers are disabled, conditions are not filtered, and error will be
  thrown by the validator.
- Replace DI parameter `teknoo.east.paas.compilation.yaml_validation.xsd_file` to
  `teknoo.east.paas.compilation.yaml_validation.xsd_path`.

## [1.0.6] - 2025-01-07
### Stable Version
- Require Twig 3.20 to avoid CVE

## [1.1.0-rc2] - 2025-04-04
### RC Version
- Update libraries:
  - Illuminate
  - Symfony 7.2.5
  - Endroid/qr-code
  - Teknoo libraries
  - Doctrine Mongodb Odm Bundle
- Fix doctrine odm mapping types
- Fix some issue in compose.yml and Makefile
- Fix typo in AbstractVarsMapper.php
- Fix CronJob and Job transcribers to delete existant jobs before replace them
- Add option `shelf-life` to job to define the TTL to keep the executed job after its completion, in second.
  By default, the value is set to 1h. If the option is set to null, no TTL will be applied.
- Fix behavior, jobs options and conditions require `paas.version` define to `v1.1`. If the PaaS file is set to the `v1`
  version, conditions and jobs are not available, compilers are disabled, conditions are not filtered, and error will be
  thrown by the validator.
- Replace DI parameter `teknoo.east.paas.compilation.yaml_validation.xsd_file` to
  `teknoo.east.paas.compilation.yaml_validation.xsd_path`.

## [1.1.0-rc1] - 2025-03-09
### RC Version
- Update libraries:
  - Illuminate libraries 11.42
  - Symfony 7.2.2
  - Doctrine
  - Omines Oauth2
  - Teknoo States, Recipe and East Foundation
  - Teknoo East PaaS 4.3
    - PaaS version update to `1.1`
    - Fix issues when different pods use same volumes' names
    - For persisted volumes, add `name` option to allow pods to share persistent volume
    - Always for persisted volumes, add `write-many` to allow concurrent writting (else only concurrent reading is allowed).
        - By Default, only if `write-many` is not set, the value is set to false when pod's replicas it's set to 1,
          else `write-many`'s default value is at true.
    - Fix issues in Kubernetes Pods Transcriber to not define ports when it is empty.
    - Add `restart-policy` to pod, with theses available values : `always`, `never` and `on-failure`. For `pods`, this entry
      is optional, and by default is at null. For job's pods, the default value is `never`.
  - PHPUnit 12
- Support of PHP 8.4
- Rename `Managed Cluster` as `Managed Environment`
- Rename `Plan` to `SubscriptionPlan`
- Add `Account Cluster` (with `AccountCluster` object, loader and writer, API endpoints, Web UI ) to allow users to
  register theirs owns (Kubernetes) clusters like defined clusters in the space configuration. Users can create
  `Accounts Environments` on these clusters, to be used as `Managed Environment`.
- Migrate `ClusterCatalog` to ingredient into cookbooks and recipes instead of constructors arguments to allow update
  it with account's clusters
  - `Teknoo\Space\Object\Config\Cluster` has a new property `isExternal`
    - If it is at `false`, the cluster is defined in the `Space` configuration
    - If it is at `true`, the cluster come from an `Account Cluster`
- Rename `$catalog` variables to `$clusterCatalog`
- Improve error response on API endpoints
- Add support of `Job` and cronjob:


    #Job
    jobs:
          <job-name>:
              pods: #mandatory, one or several pods. Keep the same syntax like pods
                  <pod name>: 
                       <pod definition>
              extends: <name> #optional to extends a job from the library
              completions: #optional
                  mode: common or indexed #similar to indexed completion in kubernetes
                  count: 3 #to launch 3 jobs
                  time-limit: 10 #time limit in second to set timeout the job (not a pod, but all pods)
                  success-on: [0, 4] #list of exit int status for a successful job
                  fail-on: [0, 4] #list of exit int status for a failed job
                  limit-on: nameof container to listen
              is-parallel: true #To launch 3*2 pods in parallel or sequential
              planning: during-deployment or scheduled
              schedule: 'crontab syntax' only if planning is set to 'scheduled'

- Support conditions in `*.paas.yaml`. Conditions can be used in anywhere in the file, expected scalar value.
    - The pattern is `if{<VARIABLE_NAME><OPERAND><EXPECTED VALUE>}`
        - With `<VARIABLE_NAME>` is a name of a variable passed to the job at its creation
        - `<OPERAND>` must be one of these :
            - `=`
            - `!=`
            - `<`
            - `>`
            - `<=`
            - `>=`
            - `is empty`
            - `isnot empty`
            - `is null`
            - `isnot null`
        - `<EXPECTED VALUE>` any value, can be wrapped by `"` but is not mandatory
    - If the condition is validated, all nodes under the condition will be merged with the parent node, else nodes will
      be dropped.
    - Nested conditions are allowed
        - Example:


      paas: #Dedicated to compiler
        version: v1
        requires:
          - set1
    
      #Defaults
      defaults:
        storage-provider: foo
    
      if{ENV=prod}:
        paas: #Dedicated to compiler
          version: v1.22
          quotas:
            -   category: compute
                type: cpu
                capacity: 3
                requires: 4
                if{PROVIDER=AWS}:
                  capacity: 2
                  requires: 1

- Fix ACL errors on subscribing user
- Fix issue in project editing vars in non executable project
- Fix error when Project is not fully completed and it is runned or with last Doctrine version
- Improve and fixes Behat tests
- Fix memory leaks in Behat
- Enable parallel tests in Behat
- Rewrite Behat features and scenario to be more understable
- Add status label on jobs list and job view to help developpers to know status.
- Update docker dev images : Update to PHP8.4 and RabbitMq 4. Fix compose.yml
- Fix issues in Kubernetes Pods Transcriber to not define ports when it is empty
- Add `restart-policy` to pod, with theses available values : `always`, `never` and `on-failure`. For `pods`, this entry
  is optional, and by default is at null. For job's pods, the default value is `never`
- Fix `write-many` behavior, by default it is at false when replica is to one, else it set to true. The defined value by
  developpers is always kept and used by PaaS.
- Improve Form options validation

## [1.1.0-beta3] - 2025-03-08
### Beta Version
- Add status label on jobs list and job view to help developpers to know status. 
- Update docker dev images : Update to PHP8.4 and RabbitMq 4. Fix compose.yml
 
## [1.1.0-beta2] - 2025-03-08
### Beta Version
- Fix issues in Kubernetes Pods Transcriber to not define ports when it is empty
- Add `restart-policy` to pod, with theses available values : `always`, `never` and `on-failure`. For `pods`, this entry
  is optional, and by default is at null. For job's pods, the default value is `never`
- Fix `write-many` behavior, by default it is at false when replica is to one, else it set to true. The defined value by
  developpers is always kept and used by PaaS.
- Improve Form options validation

## [1.1.0-beta1] - 2025-03-05
### Beta Version
- Update libraries:
  - Illuminate libraries 11.42
  - Symfony 7.2.2
  - Doctrine
  - Omines Oauth2
  - Teknoo States, Recipe and East Foundation
  - Teknoo East PaaS 4.3
    - PaaS version update to `1.1`
    - Fix issues when different pods use same volumes' names
    - For persisted volumes, add `name` option to allow pods to share persistent volume
    - Always for persisted volumes, add `write-many` to allow concurrent writting (else only concurrent reading is allowed)
  - PHPUnit 12
- Support of PHP 8.4
- Rename `Managed Cluster` as `Managed Environment`
- Rename `Plan` to `SubscriptionPlan`
- Add `Account Cluster` (with `AccountCluster` object, loader and writer, API endpoints, Web UI ) to allow users to
  register theirs owns (Kubernetes) clusters like defined clusters in the space configuration. Users can create 
  `Accounts Environments` on these clusters, to be used as `Managed Environment`.
- Migrate `ClusterCatalog` to ingredient into cookbooks and recipes instead of constructors arguments to allow update
  it with account's clusters
  - `Teknoo\Space\Object\Config\Cluster` has a new property `isExternal`
    - If it is at `false`, the cluster is defined in the `Space` configuration
    - If it is at `true`, the cluster come from an `Account Cluster`
- Rename `$catalog` variables to `$clusterCatalog`
- Improve error response on API endpoints
- Add support of `Job` and cronjob:


    #Job
    jobs:
          <job-name>:
              pods: #mandatory, one or several pods. Keep the same syntax like pods
                  <pod name>: 
                       <pod definition>
              extends: <name> #optional to extends a job from the library
              completions: #optional
                  mode: common or indexed #similar to indexed completion in kubernetes
                  count: 3 #to launch 3 jobs
                  time-limit: 10 #time limit in second to set timeout the job (not a pod, but all pods)
                  success-on: [0, 4] #list of exit int status for a successful job
                  fail-on: [0, 4] #list of exit int status for a failed job
                  limit-on: nameof container to listen
              is-parallel: true #To launch 3*2 pods in parallel or sequential
              planning: during-deployment or scheduled
              schedule: 'crontab syntax' only if planning is set to 'scheduled'


- Support conditions in `*.paas.yaml`. Conditions can be used in anywhere in the file, expected scalar value.
  - The pattern is `if{<VARIABLE_NAME><OPERAND><EXPECTED VALUE>}`
    - With `<VARIABLE_NAME>` is a name of a variable passed to the job at its creation
    - `<OPERAND>` must be one of these :
      - `=`
      - `!=`
      - `<`
      - `>`
      - `<=`
      - `>=`
      - `is empty`
      - `isnot empty`
      - `is null`
      - `isnot null`
    - `<EXPECTED VALUE>` any value, can be wrapped by `"` but is not mandatory
  - If the condition is validated, all nodes under the condition will be merged with the parent node, else nodes will
    be dropped.
  - Nested conditions are allowed
    - Example:


      paas: #Dedicated to compiler
        version: v1
        requires:
          - set1
    
      #Defaults
      defaults:
        storage-provider: foo
    
      if{ENV=prod}:
        paas: #Dedicated to compiler
          version: v1.22
          quotas:
            -   category: compute
                type: cpu
                capacity: 3
                requires: 4
                if{PROVIDER=AWS}:
                  capacity: 2
                  requires: 1

- Fix ACL errors on subscribing user 
- Fix issue in project editing vars in non executable project
- Fix error when Project is not fully completed and it is runned or with last Doctrine version
- Improve and fixes Behat tests
  - Fix memory leaks in Behat
  - Enable parallel tests in Behat
  - Rewrite Behat features and scenario to be more understable

## [1.0.5] - 2025-01-07
### Stable Version
- Upgrading to Symfony 7.2.2
- Upgrading Illuminates libraries
- Upgrading Doctrine
- Upgrading Teknoo libraries
- Upgrading Twig

## [1.0.4] - 2024-11-29
### Stable Version
- Upgrading to Symfony 7.2.

## [1.0.3] - 2024-11-27
### Stable Version
- Upgrading to Symfony 7.1.9.

## [1.0.2] - 2024-11-27
### Stable Version
- Upgrading illuminate/collections
- Upgrading illuminate/conditionable
- Upgrading illuminate/contracts
- Upgrading illuminate/macroable

## [1.0.1] - 2024-11-26
### Stable Version
- Upgrading illuminate/collections
- Upgrading illuminate/conditionable
- Upgrading illuminate/contracts
- Upgrading illuminate/macroable
- Upgrading php-http/guzzle7-adapter
- 
## [1.0.0] - 2024-11-25
### Stable Version
- First stable version.
- Update to `Teknoo East PaaS` 4.2.1. (About enhancements and prevent a bug with PHP-DI and PHP 8.4
- Fix deprecation with PHP 8.4

## [1.0.0-RC9] - 2024-11-21
### Release Candidate
- Last Release Candidate. Stable release come the 25th November.
- Fix some mistakes.
- Update `teknoo.space.assets.version`.
- Update libs and dev libraries.
- Update libs and temp fix about incompatibility between symfony/type-info and phpstan/phpdoc-parser.
- Update Symfony lib about CVE and other issues.
- Fix space.sh make call without change working directory.
- Update illuminates libraries.
- Allow running PHP Unit Tests in extensions.
- Update behat configuration.
- Update twig and fixing issue with json twig template with Twig 3.15.
- Update make tool.
- Add cli tool to manage extensions.
- Update and fix configuration cli tool.
- Rename `SPACE_KUBERNETES_CLUSTER_NAME` to `SPACE_CLUSTER_NAME`.
- Rename `SPACE_KUBERNETES_CLUSTER_TYPE` to `SPACE_CLUSTER_TYPE`.
- Rename `di.variables.kubernetes.php` to `di.variables.clusters.php`.
- Rename `teknoo.space.kubernetes.default_cluster` to `teknoo.space.clusters.default_cluster`.

## [1.0.0-RC8] - 2024-11-08
### Release Candidate
- Huge realase for an RC (To improve the future of Space and migrate some behavior from internals projects to Space 
  or others publics components of Teknoo to reduce the maintenance).
  - The final release come soon.
- Update to `Teknoo Recipe 6`, `Teknoo East Foundation 8`, `Teknoo East Common 3` and `Teknoo East PaaS 4`.
- Rename `Cookbook` to `Plan`, use `EditablePlan` instead of additionals steps and remove `AdditionalsSteps`
- Update libraries `league/flysystem` and `mongodb/mongodb`.
- Update `bacon/bacon-qr-code` and `illuminate` libraries.
- Update `knpuniversity/oauth2-client-bundle` and `php-http` libraries.
- Update `Doctrine` libraries
- Update `Symfony` and `Twig libraries` to fix CVE.
- Update `endroid/qr-code` to 6.
- Require PHP 8.3 or newer.
- Add and enable from `Teknoo East Foundation` a new extension system, to store into the extensions folder to add 
  easily extensions. Environments variables about projects' buildings (OCI libraries, pods and services extensions, 
  etc) still availables. But for complexes features, this extension behavior is provided. With extensions, you can :
  - Update the Definition of Containers
  - Update the list of Symfony Bundle
  - Add some routes to Symfony
  - Add some twig templates
  - Add new endpoints and features
  - Complete the definitions of clusters, OCI libraries, extensions.
  - Add some assets
  Without change a file into the `config` folder. `Space Enterprise edition` will use this feature, it will a set of 
  extensions.
  - Available extensions modules in `Space` are :
    - `Teknoo\East\FoundationBundle\Extension\Bundles` : to add bundles to load.
      - Bundles can load their own Symfony's container definition (`services.yaml`), translation, template and code
    - `Teknoo\East\FoundationBundle\Extension\PHPDI`: to alter the Definition of Containers. 
    - `Teknoo\East\FoundationBundle\Extension\Routes`: to add some routes
    - `Teknoo\Space\Infrastructures\Twig\SpaceExtension\Twig`: to complete some templates (in `Space App`) :
      - `space_top_header_menu` to complete the top right menu
      - `space_left_brand` to complete the top left logo
      - `space_left_menu` to complete the left menu
      - `space_container` to prepend contents in front of the main content
      It's not possible to add blocks from this calls.
    - `Teknoo\East\Common\FrontAsset\Extensions\SourceLoader`
- Add `ClusterCatalog` to get Default Cluster.
- Replace call of `uniqid` by `random_bytes`.
- Complete tests
- Prevent issue in `dashboard.list.html.twig` when the variable `pageCount` is not present
- `DashboardInfoInterface` contracts and components to `ClustersInfo`.
- Rework how cluster and environment are selected in the dashboard, to migrate them into in a step and be reused.
- Add variables into `dashboard.list.html.twig` to allow one direction collection, without pagination.
- `AccountEnvironment` support metadata to complete env data from extension.
- Cleaning `Behat` Test, split context in traits, to avoid multiple contexts (to simplify tests writing) and 
  avoid huge PHP file, to be more understandable. Convert to public some privates methods to allow using the context 
  into extensions.

## [1.0.0-RC7] - 2024-09-27
### Release Candidate
- Update PHPSecLib and Nikic Php Parser
- Update sebastien's libs
- Update CS libs
- Update PHPUnit and PHPStan libs and doctrine/mongodb-odm
- Update Symfony libs
- Enable PHP8.4 in tests
- Update illuminate libraries and laravel/serializable-closure
- Update lcobucci/clock
- Update zenstruck/messenger-test and phpstan

## [1.0.0-RC6] - 2024-09-13
### Release Candidate
- Update Illuminate libraries
- Update MongoDB ODM Bundle
- Update endroid/qr-code libs
- Update East PaaS library
- Update Twg 3.14
- Update Laminas Diactoros library
- Switch to PHPUnit 11
- Update PHPUnit Configuration
- Update devs libraries
- Fix and restore blackfire in docker dev images

## [1.0.0-RC5] - 2024-08-31
### Release Candidate
- Update to last Symfony
- Update to Twig 3.12
- Remove deprecation in twig templates
- Use trim in rendering service instead of spaceless filter for api "views"

## [1.0.0-RC4] - 2024-08-14
### Release Candidate
- Update to last guzzle
- Update to last laravel collections libraries
- Update to last dev libraries
- Require last version of Symfony 6.4 or 7.1
- Update mongo docker dev image to allow choose another mongo version thanks to the build argument `MONGO_VERSION`
- Fix Symfony configuration
- Fix docker compose file

## [1.0.0-RC3] - 2024-07-22
### Release Candidate
- Require last version of Symfony 6.4 or 7.1
- Require scheb/2fa libraries 7.5

## [1.0.0-RC2] - 2024-06-24
### Release Candidate
- Use East PaaS 3.4.2
- Update to PHPUnit 11
- Update to last laravel collections libraries
- Update to phpseclib/phpseclib 3.0.39
- Fixing deprecations

## [1.0.0-RC1] - 2024-06-04
### Release Candidate
- Fix mapping in Doctrine ODM
- Fix and complete some test
- Fix BC breaks and some bug with persisted variables
- Fix issue when a secret var is unsecret, and harmonize behavior of secret encrypted and non secret encrypted
- Use East PaaS 3.4
- Use Lexik JWT 2
- Replace Hook collection management and delete env vars:
    - SPACE_COMPOSER_PATH_JSON
    - SPACE_COMPOSER_PATH_FILE
    - SPACE_COMPOSER_TIMEOUT
    - SPACE_SFCONSOLE_PATH_JSON
    - SPACE_SFCONSOLE_PATH_FILE
    - SPACE_SFCONSOLE_TIMEOUT
    - SPACE_NPM_PATH_JSON
    - SPACE_NPM_PATH_FILE
    - SPACE_NPM_TIMEOUT
    - SPACE_PIP_PATH_JSON
    - SPACE_PIP_PATH_FILE
    - SPACE_PIP_TIMEOUT
    - SPACE_MAKE_PATH_JSON
    - SPACE_MAKE_PATH_FILE
    - SPACE_MAKE_TIMEOUT
  replaced by `SPACE_HOOKS_COLLECTION_JSON` or `SPACE_HOOKS_COLLECTION_FILE` to allow more hooks configuration with
  several versions of composer, npm, pip, or make.
  - Fix Quota creation
  - Update to Symfony 7.1, Symfony 6.4 still supported

## [1.0.0-beta43] - 2024-05-08
### Beta Release
- Huge and massive update. The last version before the RC1.
- Use last available libraries
  - Use `States` v6.2+ 
  - Use `East Common` v2.10+ 
  - Use `East PaaS` v3.3.1+
    - Use `DefaultsCompiler`, `DefaultsBag` instead `$storageIdentifier`, `$defaultStorageSize`, `$ociRegistryConfig`.
      - Update `JobSetDefaults` and `NewJobSetDefaults`.
    - Allow configuration of heterogeneous clusters, Job's namespace and hierarchical namespaces are now managed from
      the cluster's definition and not from the account and the job.
    - Remove namespaces information from `Job` and `JobUnit`.
    - Remove namespaces information from `CompiledDeploymentInterface` (and remove `foreachNamespace`).
    - See the `East PaaS` changelog to get other update information
  - Use `scheb/2fa` v7.3+
- Allow an account to have several managed environment.
  - Rename cookbook `AccountCredential` to `AccountEnvironment`.
  - Rename cookbook `AccountInstall` to `AccountEnvironmentInstall`.
  - Rename cookbook `AccountReinstall` to `AccountEnvironmentReinstall`.
  - The 'first' environment is not longer created automatically at accounts' creations.
  - Management of environment in account's setting.
  - `SubscriptionPlan` requires the count of allowed managed environments (minimum is 1)
  - Add steps to load `SubscriptionPlan` of an account.
  - Add `AccountEnvironmentResume` as DTO to manage Accounts' environments.
  - When an environment is created, the kubernetes's namespace is computed from the account name and the environment 
    name.
    - If the namespace already exist and the namespace is not owned by the account, an error is thrown, Space will no 
      longer increment until an available namespace. (Change in `CreateNamespace` steps and simplify the code).
  - If the count of environments exceed the count of allowed environments, an error is also thrown.
  - Fix issue with docker secret not created into the environment namespace introduced in last Space version.
- Improve `additional steps` of `East PaaS` cookbook to be more readable.
- Rename all property and variables `environmentName` to `envName` to have consistency with the library `East PaaS`.
- Rename `PersistedVariable` to `ProjectPersistedVariable`, to clarify difference with `AccountPersistedVariable`.
- Improve API endpoints to be consistency.
  - Add admin endpoints to install/reinstall and refresh quotas, registries or environments.
  - Add user endpoints to install/reinstall environments.
- Improve HTTP endpoints to be consistency.
- Support encryption of secrets in persisted variables (`AccountPersistedVariable` and `ProjectPersistedVariable`)
  - Build on `Teknoo\East\Paas\Contracts\Security\EncryptionInterface`, but with differents keys to those used for
    messages between workers.
  - Add `encryptionAlgorithm` property to `AccountPersistedVariable` and `ProjectPersistedVariable`.
  - Add `Teknoo\Space\Contracts\Object\EncryptableVariableInterface`
  - Non encrypted secret are automatically encrypted at next save.
  - The Web interface / API cannot decrypt secret, only the `new_task` worker.
  - Encryption is optional, but if the secret encryption is disable, encrypted secret are unusable.
- Improve functionals tests (with Behat) to support all API operations in all availables configurations. 
- Some other templates and translations fixes.
- Update documentation.
- Fix issues with big histories in account or project.

## [1.0.0-beta42] - 2024-03-12
### Beta Release
- Split `AccountCredential` (and loader, writers, steps and cookbook) to `AccountCredential` and `AccountRegistry`
  - `AccountCredential` keeps only credentials about a cluster
  - `AccountRegistry` keeps only credentials about registry OCI
  - Fix `JobSetDefaults` with this new architecture
- Private OCI registry are into dedicated namespace, not included into the client namespace
  - Add `SPACE_KUBERNETES_REGISTRY_ROOT_NAMESPACE` env to set the prefix namespace for this new namespace
- Fix `CreateNamespace` to find an available namespaces available on each clusters. Warning, the namespace must be
  the same on each clusters, if a previous namespace already exist on a cluster, it will be not deleted.
- Complete `Config\Cluster` to define the cluster able to host private registry
  - Add `getKubernetesRegistryClient` method to get a clone of kubernetes client dedicated to registry operations, 
    in the dedicated namespace.

## [1.0.0-beta41] - 2024-03-08
### Beta Release
- Add requests and limits on cpu and memory to accounts'registries deployments. 
  This customized with following envs vars:
  - `SPACE_OCI_REGISTRY_REQUESTS_CPU` : (string) vcore requests for the registry `10m` by default. *Optional*
  - `SPACE_OCI_REGISTRY_REQUESTS_MEMORY` : (string) memory requests for the registry `30Mi` by default. *Optional*
  - `SPACE_OCI_REGISTRY_LIMITS_CPU` : (string) vcore limits, `100m` by default. *Optional*
  - `SPACE_OCI_REGISTRY_LIMITS_MEMORY` : (string) memory limits `256Mi` by default. *Optional*
  - `SPACE_OCI_REGISTRY_URL` : (string) url for each private registry of each account.

## [1.0.0-beta40] - 2024-03-07
### Beta Release
- Fix issue with relative resources requires :
  - % of initial quota capacity and not remaining capacity
- Fix issue when a soft quota is relative to the hard limit
- Fix template url to got to a project when the user is an admin 

## [1.0.0-beta39] - 2024-03-07
### Beta Release
- Fix issue with `JobStart` cookbook requires the cluster catalog (not available here)
  - Complete NewJob to pass from the webserver required value of the cluster catalog, needed by `JobStart` cookbook.

## [1.0.0-beta38] - 2024-03-06
### Beta Release
- Update to Teknoo East PaaS 2.8+ :
  - Add support of quotas into an Account
  - Quota are defined for each account, quotas are categorized
    - `compute`, like `cpu` or `gpu`
    - `memory`, like `memory`, `storage`, `huge-page`
  - Add `quotas` section under `paas` section in the deployment file (`.paas.yaml`)
  - Add `resource` section for each container, with `require` and `limit`
    - `require`: minimum fraction of resources types required to be started
    - `limit`: maximum fraction of resources types for the container. (For a container, not a replicas)
    - If containers have no resources defined (or not fully defined), East PaaS, thanks to its `ResourceManager` will
      share remaining resources to containers.
    - requirements and limits can be relative (a % of the quota's capacity)
  - If the sum of requirements exceed the quota, the deployment compilation will be failed and will never be executed.
- Support administration of quotas in account. (Not available from user's interface, only from the admin interface)
- Support `ResourceQuota` in the kubernetes cluster, and update them from Space admin interface for an account
  - Quota are automatically during the account creation (from the Space admin interface, or during a subscription)
  - Admin can refresh Quota in the Kubernetes cluster from the Space admin interface
- Add `subscriptionPlan` into `AccountData` and `SubscriptionPlan` and its catalog as config objetcts 
  (like `ClusterConfig` and `ClusterCatalog`).
  - A SubscriptionPlan is only a string id, an human readable name and the set of quota to apply to account.
- Add `SetQuota` step into Account creation and editing, to update account's quota from the Subscription plan catalog.
  - Admin can update account's plan, not users cannot do it.
- Rework PHP DI definitions and migrate dynamics var env's value from a json or a file into a 
  dedicated file `di.variables.from.envs.php`.
- Add env vars `SPACE_CLUSTER_CATALOG_JSON` or `SPACE_CLUSTER_CATALOG_FILE` to define clusters 
  catalog introduced into the version `1.0.0-beta37`.
- Add env var `SPACE_SUBSCRIPTION_PLAN_CATALOG_JSON` or `SPACE_SUBSCRIPTION_PLAN_CATALOG_FILE` to define subscription 
  plan with quota.
- Update README 
- Complete and clean tests

## [1.0.0-beta37] - 2024-02-26
### Beta Release
- Use East PaaS 2.7 with defaults instead extra
- Use East Common 2.9 and `VisitableTrait` and Recipe's loop feature
- Prepare Space to manage several cluster :
  - a Space's Project can use external Kubernetes Cluster, but Space app could manage 
    (create namespace and service account, install OCI registry, display dashboard, ...) only one cluster.
- Centralize cluster's configuration into a new object, generated at bootstrap `Teknoo\Space\Object\Config\Cluster`, 
  grouped into a `Teknoo\Space\Object\Config\ClusterCatalog`.
  - Several clusters will can defined via the DI key `teknoo.space.cluster_catalog.definitions`. (In a future version)
  - Cookbooks has been updated to use now this catalog.
  - The source repository and the image registry **MUST** be shared between all clusters
  - **This work will still take several versions of Space**, We will work on :
    - Account installation to support clusters with an external OCI registry. 
      - Not install an oci/docker registry in the client's namespace, just put the dockerconfig secret)
    - the rework of `AccountCredentials` :
      - split clusters's config and registry's config.
      - Encrypt token and password
    - on the encryption of secret persisted variables

## [1.0.0-beta36] - 2024-02-22
### Beta Release
- Support of locked cluster
- Clean some code
- use East PaaS 2.6:
    - `ClusterCredentialsType` does not show `password` and `token`. And add a non mapped `clear` field to force empty field
      (else the empty value is ignored to avoid to lost data).
    - `SshIdentityType` does not show `privateKey`. And add a non mapped `clear` field to force empty field
      (else the empty value is ignored to avoid to lost data).
    - `XRegistryAuthType` does not show `password`. And add a non mapped `clear` field to force empty field
      (else the empty value is ignored to avoid to lost data).
    - Add `locked` status to cluster to forbid cluster's update when the form's option `allowEditingOfLocked` is not set to
      true. For admin's forms, the attribute is at true.
      - This new attribute has no impact to deployment, only for CRUD operations
- Prepare wallet of account credentials, to support severals default clusters in one Space Instance.

## [1.0.0-beta35] - 2024-02-19
### Beta Release
- Support Symfony 7.0 (Space stay compliant and tested with Symfony 6.4 (LTS Version)).
  - An LTS version shipped with Symfony 6.4 will be also shipped
- Enable PHP 8.3 in docker's devs file.
- Disable Blackfire (not compliant with XDebug with PHP 8.3).
- Enable Redis

## [1.0.0-beta34] - 2024-02-16
### Beta Release
- Upgrade to MongoDb 7.
- Update libs.
- Factorize pods' transcribers for Kubernetes.
- Fix issue in `Job`'s `History` sorting :
  - `Final` must be at the top of the history chain.
- Limit verbose about `extra` in history.

## [1.0.0-beta33] - 2024-02-13
### Beta Release
- Add HTTP API to manage projects and its settings or account's settings. (An API for Job is already present).
- Add HTTP API, dedicated to Admin, to manages accounts and users or projects.
- Remove last "billing" reference : in `BillingName` to `LegalName`.
- Remove `formOptions` empty entry in routes.
- Fix cookbooks's ingredients.
- Require Recipe 4.6.1
- Require East Foundation 7.6.1
- Require East Common 2.8
- Require East PaaS 2.5
- Clean Composer.json

## [1.0.0-beta32] - 2024-02-06
### Beta Release
- Require East Foundation 4.6
- Require East Foundation 7.5.1
- Require East PaaS 2.4.9

## [1.0.0-beta31] - 2024-02-01
### Beta Release
- Add Recovery acces method when user lost its password : The TOTP still enabled when to recover an access
- Require East Common 2.7
- Require East Foundation 7.5.1
- Require East Pass 2.4.7
- Common `DatesService` is deprecated, use Foundation's `DatesService` instead

## [1.0.0-beta30] - 2024-01-17
### Beta Release
- Improve HTML Header title to be more understandable by user
- Fix breadcrumb texts
- Fix some issue in make command
- Fix issues with JWT TTL env var not parsed to int
- Improve twig blocks' names about breadcrumb
- Fix several issues with breadcrumb text
- Enable support of 2FA with a generic TOTP and not only Google Authenticator
  - Add the env key `SPACE_2FA_PROVIDER` to select the 2FA provider to use. Users already configured with a provider
    still use it.
- Fix some issue in 2FA form
- Fix subscription form and search form to use bootstrap 5 instead of bootstrap 4
- Fix some issue in search 
- Improve DI parameters about default values
- Set Mailer's DSN in env var, no longer concatened in the configuration
- Fix Docker Compose stack to embed also workers
- Support of OAuth2 authentication with providers (only one provider can be used at a time) :
  - Digital Ocean
  - Github
  - Gitlab
  - Google
  - Jira
  - Microsoft
  - Generic OAuth will be planned soon
    - Add the env key `OAUTH_SERVER_TYPE` to set the provider type
    - Add the env key `OAUTH_ENABLED` to show oauth button in sign in form
    - Add the env key `OAUTH_SERVER_URL` to set the server (for gitlab only)
    - Add the env key `OAUTH_CLIENT_ID` and `OAUTH_CLIENT_SECRET` to authenticate the server to use the OAuth API

## [1.0.0-beta29] - 2024-01-09
### Beta Release
- Add bin/config.sh script to help to configure a fresh Space installation 
- Update Makefile to add an help command
  - Add `make help` to display commands
  - Add `make verify`
  - Add `make install` to install Space in production mode
  - Add `make dev-install` to install Space in development mode
  - Rename `make` to `make update` to update Space's vendor in upper or lowest mode
  - Add `make config` to configure a fresh Space installation
  - Add `make build`, `make start`, `make stop` and `make restart` to manage docker-compose stack
  - Other commands stay unchanged
- Fix Symfony Messenger configuration to use default `memory` transport until Space is not configured to avoid error
- Add `.env.local.unsecure.dist` to help developpers / ops to configure a Space without Symfony Secret
  - use `.env.local.dist` to configure non-secrets envs.
  - Use `make config` to configure Space with Symfony secrets

## [1.0.0-beta28] - 2023-12-06
### Beta Release
- Update to Symfony 6.4.1 and Teknoo East Foundation 7.4
- Fix core dump issue in php dev image, bug from xdebug
- Use Sleep service from East Foundation

## [1.0.0-beta27] - 2023-11-29
### Beta Release
- Update to Symfony 6.4
- Fix deprecations in Symfony
- Improve cookies securities
- Update Teknoo Libs
- Update devs libraries

## [1.0.0-beta26] - 2023-11-29
### Beta Release
- Update to East PaaS 2.4.2
- Add aliases on ingress
- Update to last libraries bugfixes

## [1.0.0-beta25] - 2023-11-26
### Beta Release
- Update to East Common 2.6
- Fix bug in search :
  - routes to allow search in lists
  - use regex instead text matching
- refresh credentials in project refresh also registry url
- fix issue in account creation
- support doctrine odm 2.6.1

## [1.0.0-beta24] - 2023-11-17
### Beta Release
- Update to East Common 2.5
  - Add `teknoo.space.rendering.clean_html` for Space's routes and set to true all theses parameters :
    - `teknoo.east.common.rendering.clean_html`
    - `teknoo.east.common.admin.rendering.clean_html`
    - `teknoo.east.paas.admin.rendering.clean_html`
    - `teknoo.east.paas.rendering.clean_html`
    - `teknoo.space.rendering.clean_html`
- Apply last patchs from Symfony
  
## [1.0.0-beta23] - 2023-11-12
### Beta Release
- Update to East PaaS 2.3
- Support of Symfony Console in hook:
  - `SPACE_SFCONSOLE_PATH_JSON` : (json string) path to the symfony console executable. `bin/console` by default
    - `SPACE_SFCONSOLE_PATH_FILE` : file alternative
  - `SPACE_SFCONSOLE_TIMEOUT` : (int) max time allowed to install dependencies via symfony console.
      Can't be bigger than `SPACE_WORKER_TIME_LIMIT`. *Optional*
- QA
- Prevent somes bugs in container

## [1.0.0-beta22] - 2023-11-10
### Beta Release
- Update to Symfony 6.3.8 to fix CVEs
- Update to last Teknoo Recipe and East Common to fix some bug
- Minify assets

## [1.0.0-beta21] - 2023-10-30
### Beta Release
- Update to last Symfony 6.3 minor

## [1.0.0-beta20] - 2023-10-22
### Beta Release
- Update to last Symfony 6.3 minor
- Update libs and use Teknoo Kubernetes 1.4.3

## [1.0.0-beta19] - 2023-10-08
### Beta Release
- Fix some boostrap classes in templates
- Update libs and use East Common 2.3.2
- Prevent issue with subforms in javascripts

## [1.0.0-beta18] - 2023-10-01
### Beta Release
- Support Hooks running in a dedicated container

## [1.0.0-beta17] - 2023-09-20
### Beta Release
- Replace `SPACE_COMPOSER_PATH`, `SPACE_NPM_PATH`, `SPACE_PIP_PATH` and `SPACE_MAKE_PATH` to
  - `SPACE_COMPOSER_PATH_JSON` (need a json array or json string) or `SPACE_COMPOSER_PATH_FILE` 
  - `SPACE_NPM_PATH_JSON` (need a json array or json string) or `SPACE_NPM_PATH_FILE`
  - `SPACE_PIP_PATH_JSON` (need a json array or json string) or `SPACE_PIP_PATH_FILE`
  - `SPACE_MAKE_PATH_JSON` (need a json array or json string) or `SPACE_MAKE_PATH_FILE` 
  - Path can be an array and not only a binary path, to use a docker container instead of a binary.

## [1.0.0-beta16] - 2023-09-16
### Beta Release
- Improve error manager when encryption configuration differe between servers and workers

## [1.0.0-beta15] - 2023-09-13
### Beta Release
- Add encryption capacities in messages between servers and agents or workers
  - Define env var `TEKNOO_PAAS_SECURITY_ALGORITHM` (with `rsa` ou `dsa`).
  - Define env var `TEKNOO_PAAS_SECURITY_PRIVATE_KEY` to define the private key location in the filesystem (to decrypt).
  - Define env var (optional) `TEKNOO_PAAS_SECURITY_PRIVATE_KEY_PASSPHRASE` about the passphrase to unlock the
    private key.
  - Define env var `TEKNOO_PAAS_SECURITY_PUBLIC_KEY` to define the public key location in the filesystem (to encrypt).
- Add #[SensitiveParameter] to prevent leak.

## [1.0.0-beta14] - 2023-08-30
### Beta Release
- Add JWT firewall thanks to `LexikJWTAuthenticationBundle`
  - To get a JWT token from the interface (not allowed directly from the bundle to keep 2FA).
  - Add Plan `UserGetJwtToken` to allow user to get a token
  - JWT token can be passed to the api in HTTP Header or, if the env `SPACE_JWT_ENABLE_IN_QUERY` is at true, 
    in the query, with the `bearer` parameter
- Add API v1 to execute new job on a project, list, get and delete jobs
  - An API to manage projects, projects' variables and secrets is planned for later
  - The API is behind the JWT firewall
  - The API accepts JSON body and URL encoded body
  - The API will be compliant with Swagger later
- Fix open project url from job

## [1.0.0-beta13] - 2023-08-02
### Beta Release
- Improve SendEmail feature

## [1.0.0-beta12] - 2023-07-30
### Beta Release
- Clean some code
- Add mail feature
  - Add support form contact
- Improve template structure

## [1.0.0-beta11] - 2023-07-19
### Beta Release
- Use East PaaS 2.0.3
- Add `letsencrypt' option in ingress's meta to allow lets encrypt generation for yours ingresses

## [1.0.0-beta10] - 2023-07-18
### Beta Release
- Fix venv

## [1.0.0-beta9] - 2023-07-15
### Beta Release
- Fix issue into list of projects

## [1.0.0-beta8] - 2023-07-14
### Beta Release
- Restore PHP-DI Compilation
- Use East PaaS 2.0.1

## [1.0.0-beta7] - 2023-07-13
### Beta Release
- Symfony 6.3.1
- Switch to PaaS Symfony metapackage
- Support PHP-DI 7.0+
- Support Laminas Diactoros 3.0+
- Support Python, PIP, Node, NPM and Make
- Fix missing call to space.js

## [1.0.0-beta6] - 2023-06-26
### Beta Release
- Symfony 6.3.1
- Switch to PaaS Symfony metapackage

## [1.0.0-beta5] - 2023-06-19
### Beta Release
- Fix bug with supports of new hooks.

## [1.0.0-beta4] - 2023-06-14
### Beta Release
- Update Teknoo libs
- Update to PaaS lib 1.8
- Support NPM, PIP and Make
- Replace in the container `app.` prefix to `teknoo.space.`

## [1.0.0-beta3] - 2023-06-07
### Beta3= Release
- Update Teknoo libs
- Require Symfony 6.3 or newer

## [1.0.0-beta2] - 2023-05-22
### Beta2= Release
- Support Statefulsets
- Stateful projects use now a statefulsets instead of a deployment

## [1.0.0-beta1] - 2023-05-16
### Beta1= Release
* First public release, imported from private alpha release
* built on `Teknoo East PaaS`, `Teknoo Kubernetes Client` libraries
  and Symfony components.
* an account represents the top entity (a company, a service, a foundation, an human, etc...
* an account has at least one user.
* an user represent an human.
* an account has projects.
* projects have deployment jobs.
* all projects must be hosted on a Git instance, reachable via the protocoles HTTPS or SSH.
* projects' images are built thanks to Buildah.
* only Kubernetes clusters 1.22+ are supported.
* a job represents a deployment
* a job can provide severals variables to pass to the compiler about the deployment.
    * variables can be persisted to the project to be reused in the future in next deployments.
    * projects can host persisted variables to be used in all next deployments.
    * accounts can host also persisted variables to be used on all deployments of all of this projects if
      they are not already defined in projects.
    * persisted variables can contains secrets.
        * Warning, currently secrets are not visible in Space's web app but they are passed unencrypted to the agents.
* Space is bundled with a Composer hook to build PHP Project. NPM and PIP supports is also planned.
* Space allow any users to subcribe, but it's not manage billings.
  * Subscriptions can be restricted with uniques codes to forbid non selected user to subscribe.
* Space supports 2FA authentication with an TOTP application like Google Authenticator.
