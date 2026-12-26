# Tasks

## 1. Confirm production's current settings (read-only)

- [x] 1.1 In a one-off task from the web task definition, print the effective `log_errors`,
      `display_errors`, `error_log` and `error_reporting` values and the loaded settings files, for both
      Apache and command-line PHP. Record the result in `design.md` under the open question
- [x] 1.2 Confirm whether production writes errors to a file inside the container, and whether any
      errors reached `/ecs/showcase-prod-web` in the last 30 days

## 2. Setting change

- [x] 2.1 In the `Dockerfile`, add `log_errors = On`, `display_errors = Off`,
      `display_startup_errors = Off`, `error_log = /dev/stderr` and
      `error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING` to the `custom.ini` it writes
- [x] 2.2 In `src/lib/configures.php`, keep the fatal-only error level and force `display_errors = 0`
      when `APP_ENV` is `production`, after any page-level setting
- [x] 2.3 In the `Dockerfile`, add an Apache config file with `php_admin_flag display_errors Off` and
      `php_admin_flag display_startup_errors Off`, so pages cannot turn display back on (Decision 6)
- [x] 2.4 Rebuild the local image (`docker-compose build`) and confirm the local container's
      `custom.ini` now matches the `Dockerfile`

## 3. Local test

- [x] 3.1 Trigger a fatal error with a temporary test page (deleted afterwards) and confirm it appears in
      `docker logs php_web` with message, file, line and stack trace
- [x] 3.2 With `APP_ENV=production` set locally, confirm the same request returns a 500 whose body has
      no PHP message, file path or stack trace
- [x] 3.3 Run `cron.php` once in the container and confirm a forced error appears in its output
- [x] 3.4 Confirm a deprecation notice from legacy code is not logged

## 4. Production log check (after deploy, not on an auction close day)

- [x] 4.1 After the deploy, load the home page, an item page and search, and confirm no new errors and no
      error text on the pages
- [x] 4.2 Request a URL known to fail (for example the image viewer with an empty `page_index` before its
      fix is deployed, or a temporary test page) and confirm the error appears in
      `/ecs/showcase-prod-web` within a minute
- [x] 4.3 Check the next few cron runs in `/ecs/showcase-prod-cron` for errors and normal output

## Follow-up (not part of this change)

- On or after Jan 2, 2027, note the error volume over the first week and decide whether an alarm is
  worth adding. Known fatal error: `buy.php:665` `trim()` TypeError when `keyword[]` is sent as an
  array (found during 4.2).
