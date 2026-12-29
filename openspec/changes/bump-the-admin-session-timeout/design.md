# Design

## Context

What was observed (Dec 27, 2026, in the code and the local container):

- `src/lib/var.inc.php` calls `session_start()` for every request. It is loaded through `lib/inc.php` →
  `lib/configures.php`, before the database connection is opened.
- Sessions are files in `/var/www/html/sessions`, an EFS volume shared by all web tasks (`infra/ecs.tf`).
- No session lifetime is set anywhere. The effective settings are PHP's defaults:
  `session.gc_maxlifetime = 1440` (24 minutes), `session.cookie_lifetime = 0` (the cookie lasts until the
  browser closes), and clean-up on 1 request in 100 (`gc_probability = 1`, `gc_divisor = 100`). So an idle
  admin is logged out after 24 minutes or later, at random.
- An admin login sets `$_SESSION['adminLoginID']`, `adminLastLoginDate`, `administratorNames`, `accessPages`
  and, for super admins, `superAdmin` (`classes/AdminUser.php`, `adminLogin()`).
- Admin pages check `isset($_SESSION['adminLoginID'])` and send the admin to `admin_login.php` if it is not
  set. The migration scripts in `src/migrations/` make the same check. Buyers and sellers use the same session
  and cookie, under different keys.
- 11 of 49 PHP files in `src/admin/` never check for an admin login (out of scope, see the follow-ups).

## Goals / Non-Goals

**Goals:**
- A predictable inactivity timeout for admins: 60 minutes by default, configurable.
- The timeout is enforced in one place, which covers every admin page and the migration scripts.

**Non-Goals:**
- A timeout setting in the admin panel.
- Changing how buyer and seller logins expire, beyond the side effect in Decision 3.

## Decisions

1. **Check inactivity in `var.inc.php`, straight after `session_start()`.** If `adminLoginID` is set and the
   time since `$_SESSION['adminLastActivity']` is longer than the timeout, remove the admin keys
   (`adminLoginID`, `adminLastLoginDate`, `administratorNames`, `accessPages`, `superAdmin`,
   `adminLastActivity`) and set `$_SESSION['adminErr']` to the expiry message. Otherwise set
   `adminLastActivity` to the current time. The existing login checks then do the redirect.
   *Alternative considered:* a check in `lib/adminCommon.php`. Rejected because the migration scripts and
   some admin pages do not load it.
2. **Configure with the `ADMIN_SESSION_TIMEOUT_MINUTES` environment variable**, read with `getenv()`, with a
   default of 60 and a cap of 720.
   *Alternative considered:* a `config_table` column with an admin-panel field. Rejected for now because the
   database connection opens after `session_start()`, and the user asked for a simple, configurable change.
   It can be added later without changing the behaviour defined here.
   **Where it is set (corrected Dec 29, 2026, after the first deploy):** the deploy workflow
   (`.github/workflows/deploy.yml`) registers the web task definition from **`.aws/task-definition.json`**, not
   from Terraform, and that revision is the one the service runs. Terraform's own revision (557) had the
   variable, but the deploy's revision (558) did not, so production fell back to the default. The variable is
   now set in `.aws/task-definition.json`, which is the value that counts, and kept in `infra/ecs.tf` so the two
   match.
3. **Raise `session.gc_maxlifetime` to the timeout plus 5 minutes**, with `ini_set()` before
   `session_start()`. Without this, PHP's clean-up could delete an admin's session at 24 minutes. All sessions
   share one folder and PHP cleans up using one lifetime, so buyer and seller sessions will also survive up to
   65 minutes of inactivity, compared with about 24 today.
   *Alternative considered:* a separate session folder and cookie for admin pages. Rejected because migration
   scripts outside `src/admin/` rely on the shared session, and the change would be much larger.
4. **Record the login time.** `adminLogin()` sets `adminLastActivity` when the admin logs in, so the first
   check has a starting point. An existing admin session with no `adminLastActivity` (one that started before
   the deploy) gets one on its next request, rather than being logged out.
5. **Expiry message.** "Your session expired after N minutes of inactivity. Please log in again." It is shown
   by the existing `adminErr` message on `admin_login.php`.

## Risks / Trade-offs

- **Buyer and seller sessions last longer** (up to 65 minutes idle instead of about 24). This is low risk:
  their sessions already last until the browser closes if the user stays active. If it is unwanted, a buyer
  timeout can be added separately.
- **Session files stay on EFS longer.** The number of session files rises in proportion. This is small, and EFS
  is billed by storage.
- **Background admin requests reset the clock.** An admin page that polls the server keeps the session alive.
  None are known on admin pages. This is acceptable.
- **The clocks of the web tasks must agree.** Fargate tasks use synchronised time, so this is not a concern.

## Follow-ups

- Add login checks to the 11 admin files that have none, for example `admin/db_check.php`,
  `admin/newfile.php` and `admin/diagnose_missing_invoice.php`, or remove the files that are no longer
  needed.
