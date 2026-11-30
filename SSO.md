# Employee Dashboard SSO

The package owns `GET /sso/callback?token=...`, decryption, remote verification,
local-user lookup and normal Laravel session login. Projects do not need SSO
controllers, services, routes or config files. Password login is unchanged.
The package registers its callback after project routes and excludes it from
menu migration/filtering. Existing project SSO files can remain during testing;
the package takes precedence at this URL. Remove them only after live acceptance.

## Setup

After installing the package's normal database tables, run:

```sh
php artisan useraccess:sso-install
php artisan route:clear
```

Normal setup asks two questions: the Dashboard HTTPS API base URL and exact
`sso_login.website`. It detects the configured Eloquent session guard,
unambiguous `admin.login`/`login` and `admin.dashboard`/`dashboard` route names,
and dashboard path. The initial employee field is `emp_id`. It uses the default
persistent cache, or a configured file store for a single host. Missing or
ambiguous values prompt for that setting; parameterized or domain-specific
dashboard routes require an explicit local path. Everything is stored in the existing
`rbac_configuration` table with `config_key=useraccess_sso_config`,
`name=Employee Dashboard SSO`, `user_visibility=0`, `status=1`, and JSON in
`config_value`. This separate row is not exposed by the general settings screen,
which reads `useraccess_config`.

First normal setup automatically creates a dedicated random 32-byte key, encrypts it in the row,
and displays the base64 key once after a successful save for manual transfer.
It never changes Employee Dashboard's environment. Copy the value to Dashboard's
matching `SSO_<FIRST_HOSTNAME_LABEL>_SHARED_KEY`; for `crm.example.com`, use
`SSO_CRM_SHARED_KEY`. Uppercase the hostname label and replace hyphens with
underscores. Reload Dashboard configuration after the manual environment change.

Do not copy Dashboard's existing `SHARED_KEY` or either application's `APP_KEY`.
The receiving app uses its own `APP_KEY` only to encrypt the dedicated SSO key
at rest. Preserve that application key; changing it requires re-encrypting the
stored SSO key. Plaintext SSO settings are read only when needed and are never
put in Laravel's config cache. Receiver SSO settings do not come from `.env`.
Database/auth/session/cache infrastructure retains its normal Laravel settings.

Normal reruns retain the saved key and all custom guard, field, route, path,
cache and local active-account settings. Setup saves `enabled=false`.
For all overrides or an existing shared key, run:

```sh
php artisan useraccess:sso-install --advanced
```

The hidden key prompt accepts bare base64 or `base64:` followed by base64.
A blank secret retains the saved key, or generates one on first setup.
`--generate-key` explicitly rotates a saved key and requires Dashboard
coordination again. Unreadable existing settings stop setup without overwriting
the saved key. Reconfiguration disables SSO until enabled. After configuring both sides:

```sh
php artisan useraccess:sso-install --enable
php artisan useraccess:sso-install --disable
```

These options enable/disable an existing record without changing its key.
Do not combine enable, disable, and key-generation flags. When called through
`useraccess:init-config`, SSO uses the same two-question setup; add `--advanced`
to initialization to include every override.
The command never provisions users, grants roles, runs migrations or modifies
project files. Missing, inactive, duplicate or unreadable SSO settings fail closed.

## Stored settings

| JSON field | Purpose / default |
| --- | --- |
| `enabled` | Boolean, initially `false` |
| `dashboard_base_url` | Required deployed Dashboard HTTPS URL |
| `website` | Exact existing `sso_login.website`, including stored path/trailing slash |
| `shared_key` | Dedicated SSO key encrypted by Laravel Crypt before storage |
| `key_format` | `laravel-encrypted:v1`, written by setup |
| `guard` | Eloquent session guard, default `web`; its provider supplies model/table |
| `employee_column` | Exact local employee ID field, default `emp_id` |
| `active_column` / `active_value` | Optional local active-account filter; default no filter / `1` |
| `login_route` | Password login route name, default `login` |
| `dashboard_route` | Dashboard route name, default `dashboard` |
| `dashboard_path` | Local path if named dashboard is absent during guest route filtering; default `/dashboard` |
| `cache_store` | Configured atomic replay cache store, default `file` for one host |

For Sub-Broker CRM choose `web`, `emp_id`, `admin.login`, `admin.dashboard`, and
`/admin/dashboard`. The inspected Dashboard README documents
`https://ed.kunvarji.com` as its API host; confirm deployed configuration instead
of assuming a local `APP_URL` points to the Dashboard server.

Map each authorized employee to exactly one existing local user. There is no
email/name fallback or automatic account creation. Local plugin roles, user
rights and model global scopes remain in force; remote roles are ignored.
Grant dashboard access and required actions through the plugin. No
`interface_type` override is set. Configure any local active flag explicitly;
the remote API also verifies current employee/platform access.

The existing plugin discovers rights by reading database sessions before
request handling. Use database sessions and `sessions.user_id`. Keep route
caching disabled: a guest CLI cache cannot represent each user's rights.
Use a shared atomic replay cache such as Redis/database for multiple hosts;
`file` supports only one host. Ephemeral `array`/`null` caches are rejected
outside automated tests.

## Coordinated protocol

The source inspected at `/var/www/html/employee_dashboard` already implements
this contract in its SsoController, token service, tests and README. Older
deployed versions may still need the coordinated Dashboard update. The receiver
does not fall back to the legacy `{"token":"..."}` API body.

Encryption is AES-256-GCM with the dedicated 32-byte key, a random 12-byte nonce,
a 16-byte tag and literal associated data `sba-sso:v1`. The wire value is `v1.`
plus unpadded base64url of `nonce || tag || ciphertext`. Plaintext JSON is:

```json
{"empid":"E001","remembertoken":"18446744073709551615","currenttimestamp":1795400000}
```

UUID_SHORT remains a decimal string even above signed 64-bit range. Timestamps
are integer Unix seconds; future timestamps and ages >=60 seconds fail. Expiry
is rechecked after the API call. Keep clocks synchronized. SSO never updates or
clears either the Dashboard UUID_SHORT or local user's remember token.

The receiver sends verified HTTPS without following redirects:

```http
POST {dashboard_base_url}/api/v1/sso/auth-check
Content-Type: application/json
Accept: application/json
X-SSO-Website: {exact website}

{"empid":"E001","remembertoken":"18446744073709551615"}
```

Only HTTP 200, boolean `authenticated: true`, exact `website` and matching
`user.employee_code` succeed. A successful handoff's SHA-256 hash is consumed
atomically in cache, then the existing user is logged into the configured
session guard without remember-me. The session ID is regenerated and the
browser redirects to a clean dashboard URL. Invalid handoffs create no
authenticated session; failure preserves any prior authenticated user.
Laravel web middleware may still issue an anonymous session cookie.

The handler never logs tokens, keys, credential bodies or upstream exceptions.
Responses use `no-store` and `no-referrer`. Configure web-server/proxy/APM logs
to exclude callback query strings and auth-check credential bodies. A generated
key is displayed only by the explicitly requested CLI generation command.

## Testing and release

From a consuming Laravel checkout with PHPUnit available:

```sh
vendor/bin/phpunit -c vendor/techaxion/user-roleright-laravel/phpunit.xml
php artisan route:list --path=sso
```

For a standalone package checkout, install its dev dependencies and run
`composer test`. `USERACCESS_TEST_AUTOLOAD` can point to a Laravel Composer
autoload file if dependencies live elsewhere. Tests boot an isolated Laravel
app with query-result fixtures and mocked settings persistence; they do not run
live migrations or contact production databases or Dashboard. Setup coverage
includes the two-question SSO flow, six-question initialization, automatic key
generation, saved-setting retention, explicit rotation, advanced overrides,
route ambiguity, cache defaults and unreadable-record failure. These tests do
not establish live encryption-at-rest persistence, session-cookie handling,
authentication or cross-host operation.

Before removing project SSO files, test a real Dashboard launch, local rights,
inactive/unmapped employees, replay/expiry and password login on deployed hosts.
Commit and release the package changes from its repository so other projects
receive them through Composer. An uncommitted installed vendor checkout is not
a published release.
