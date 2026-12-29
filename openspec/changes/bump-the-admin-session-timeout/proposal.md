# Proposal: Admin session timeout of 1 hour, configurable

## Why

Admins are logged out after about 24 minutes of inactivity. That timeout was never chosen: it is PHP's default
session lifetime (`session.gc_maxlifetime = 1440` seconds), because the site sets no session lifetime anywhere.
The logout is also unpredictable, because PHP deletes expired sessions at random (on about 1 request in 100),
so an idle admin may be logged out after 24 minutes or keep working well past that. Admins doing long tasks
such as reviewing invoices or approving a week's lots lose their place and have to log in again.

## What Changes

- An admin who is inactive for **60 minutes** is logged out. Any admin request within that time resets the clock.
- The timeout is **configurable** with the `ADMIN_SESSION_TIMEOUT_MINUTES` environment variable, with a default
  of 60. Changing it needs a new task definition, not a code change.
- The timeout is **enforced exactly**, by the site checking the time of the admin's last request, rather than
  left to PHP's random clean-up.
- When the timeout passes, the admin is sent to the login page with a message saying the session expired.
- PHP's session lifetime is raised so that the session data outlives the admin timeout.

## Out of Scope

- A setting in the admin panel to change the timeout (it is set with the environment variable instead).
- Buyer and seller login sessions on the public site. They keep no explicit timeout, apart from the side
  effect described in the design.
- "Remember me", absolute session limits (a forced logout after N hours even when active), and logging out
  other sessions.
- Admin pages that never check for a login (for example `admin/db_check.php` and `admin/newfile.php`). They are
  a separate security issue and are listed as a follow-up.

## Capabilities

### New Capabilities
- `admin-session`: How long an admin login lasts, how it ends, and how the timeout is configured.

### Modified Capabilities
None.

## Impact

- **Session start-up:** `src/lib/var.inc.php`, which starts the session for every page, admin page and migration
  script.
- **Login:** `src/classes/AdminUser.php` (`adminLogin()`) records the login time. `src/admin/admin_login.php`
  shows the "session expired" message.
- **Infrastructure:** optional `ADMIN_SESSION_TIMEOUT_MINUTES` in the web task definition (`infra/ecs.tf`).
  Without it the default of 60 applies.
- **Buyers and sellers:** their sessions share the same storage, so they also survive up to 60 minutes of
  inactivity instead of about 24 (see the design).
