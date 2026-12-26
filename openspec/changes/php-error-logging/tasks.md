# Tasks

## 1. Confirm production's current settings (read-only)

- [ ] 1.1 In a one-off task from the web task definition, print the effective `log_errors`,
      `display_errors`, `error_log` and `error_reporting` values and the loaded settings files, for both
      Apache and command-line PHP. Record the result in `design.md` under the open question
- [ ] 1.2 Confirm whether production writes errors to a file inside the container, and whether any
      errors reached `/ecs/showcase-prod-web` in the last 30 days

## 2. Setting change

- [ ] 2.1 In the `Dockerfile`, add `log_errors = On`, `display_errors = Off`,
      `display_startup_errors = Off` and `error_log = /dev/stderr` to the `custom.ini` it writes
- [ ] 2.2 In `src/lib/configures.php`, keep the fatal-only error level and force `display_errors = 0`
      when `APP_ENV` is `production`, after any page-level setting
- [ ] 2.3 Rebuild the local image (`docker-compose build`) and confirm the local container's
      `custom.ini` now matches the `Dockerfile`

## 3. Local test

- [ ] 3.1 Trigger a fatal error with a temporary test page (deleted afterwards) and confirm it appears in
      `docker logs php_web` with message, file, line and stack trace
- [ ] 3.2 With `APP_ENV=production` set locally, confirm the same request returns a 500 whose body has
      no PHP message, file path or stack trace
- [ ] 3.3 Run `cron.php` once in the container and confirm a forced error appears in its output
- [ ] 3.4 Confirm a deprecation notice from legacy code is not logged

## 4. Production log check (after deploy, not on an auction close day)

- [ ] 4.1 After the deploy, load the home page, an item page and search, and confirm no new errors and no
      error text on the pages
- [ ] 4.2 Request a URL known to fail (for example the image viewer with an empty `page_index` before its
      fix is deployed, or a temporary test page) and confirm the error appears in
      `/ecs/showcase-prod-web` within a minute
- [ ] 4.3 Check the next few cron runs in `/ecs/showcase-prod-cron` for errors and normal output
- [ ] 4.4 Note the error volume after one week and decide whether an alarm is worth adding (follow-up)
