# Tasks

## 1. Timeout logic

- [x] 1.1 In `src/lib/var.inc.php`, before `session_start()`, read `ADMIN_SESSION_TIMEOUT_MINUTES` (default 60,
      invalid values fall back to 60, capped at 720) and set `session.gc_maxlifetime` to the timeout plus 5 minutes
- [x] 1.2 In `src/lib/var.inc.php`, after `session_start()`, end an admin login that has been inactive for longer
      than the timeout (remove the admin keys, set the expiry message), otherwise update `adminLastActivity`;
      an admin session with no `adminLastActivity` gets one instead of being logged out
- [x] 1.3 In `src/classes/AdminUser.php` `adminLogin()`, set `adminLastActivity` at login
- [x] 1.4 Confirm `admin_login.php` shows the expiry message from `adminErr`

## 2. Configuration

- [x] 2.1 Add `ADMIN_SESSION_TIMEOUT_MINUTES = 60` to the web task definition's environment in `infra/ecs.tf`,
      so the value is visible and can be changed without a code change
- [x] 2.1a Also add `ADMIN_SESSION_TIMEOUT_MINUTES = 60` to `.aws/task-definition.json`, which the deploy workflow
      registers and the service runs (found after the first deploy: revision 558 lacked the variable)
- [x] 2.2 Note the variable in `CLAUDE.md`'s Key Environment Variables table

## 3. Local test

- [x] 3.1 With `ADMIN_SESSION_TIMEOUT_MINUTES=2` locally, log in as admin, wait 1 minute, open a page and confirm
      you are still logged in; wait 3 minutes and confirm you are sent to the login page with the expiry message
- [x] 3.2 Confirm a migration script refuses access after the timeout
- [x] 3.3 Confirm a public-site login in the same browser survives the admin expiry
- [x] 3.4 Confirm `abc`, `0` and an unset value all give 60 minutes, and `1000` gives 720 (check the effective
      `session.gc_maxlifetime`)

## 4. Production check (after deploy, not on an auction close day)

- [ ] 4.1 Confirm the effective timeout in production is 60 minutes (`session.gc_maxlifetime` = 3900)
- [ ] 4.2 Log in to the admin panel, stay idle for more than 60 minutes and confirm the expiry message
- [ ] 4.3 Confirm admins who were logged in before the deploy were not logged out by it
