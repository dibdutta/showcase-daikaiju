# Design

## Context

What was observed (local container, Dec 26, 2026):

- PHP runs as the Apache module in the `php:8.3-apache` image. Apache's own error log is already a
  link to the container's standard error, and the access log to standard output, so both reach
  CloudWatch through the ECS `awslogs` driver (`infra/ecs.tf`).
- The effective PHP settings under Apache were `log_errors = 1`, `display_errors = 1`,
  `error_log = /tmp/php_errors.log`. That file held the `ajax.php` fatal error reproduced on Dec 21,
  so errors are logged, but to a file no one collects.
- The settings come from `/usr/local/etc/php/conf.d/custom.ini`. **The local container's file differs
  from the one the `Dockerfile` writes**: the `Dockerfile` version only sets session, upload, memory and
  time limits. The local container was built from an older or hand-edited version.
- `src/lib/configures.php`, loaded by every page, sets
  `error_reporting(E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR)` and
  `display_errors = 0`. About 78 files then set their own error level, and a few set
  `display_errors = 1`, for example `cart.php` and `auction_images_large.php`.
- PHP also loads `src/php.ini` (one line: `upload_max_filesize=16M`) as its main settings file.

**Open question:** production's effective settings are not confirmed. The production image is built
from the `Dockerfile`, so its `custom.ini` should not set `error_log` at all. That would send errors to
Apache's error log and so to CloudWatch, yet none appeared after the Dec 20 close. Task 1 checks this
before any change is made.

## Goals / Non-Goals

**Goals:**
- PHP errors from web and cron reach CloudWatch, with file, line and stack trace.
- Production never shows error text to visitors.
- Local and production use the same PHP error settings, defined once in the image.

**Non-Goals:**
- Cleaning up the per-file error settings in legacy code.
- Logging notices, warnings or deprecations.
- Alarms on error counts.

## Decisions

1. **Define the settings in the image, not in code.** Add `log_errors = On`, `display_errors = Off`,
   `display_startup_errors = Off` and `error_log = /dev/stderr` to the `custom.ini` the `Dockerfile`
   writes. Setting them in the image covers every entry point, including pages that never load
   `configures.php` and the cron container, which uses the same image.
   *Alternative considered:* `ini_set()` calls in `configures.php`. Rejected because pages that skip it,
   or that run before it, would not be covered.
2. **`/dev/stderr` rather than leaving `error_log` unset.** Unset sends errors to Apache's error log
   for web requests, but to the terminal for the cron's command-line PHP. An explicit `/dev/stderr`
   behaves the same for both.
3. **Make production's error level explicit in `configures.php`.** Keep its fatal-only level as the
   production default, but stop it from turning display on anywhere. Per-file `display_errors = 1`
   lines are overridden on production by forcing `display_errors = 0` after the page's own settings
   when `APP_ENV` is `production`. Local development may still display errors.
4. **No change to the log groups.** The existing `/ecs/showcase-prod-web` and `/ecs/showcase-prod-cron`
   groups and their retention are reused.

## Risks / Trade-offs

- **More log volume.** Low: only fatal-class errors are logged. Watch the first week after deploy.
- **A page that relies on display being on.** None found on production paths; `cart.php` and
  `auction_images_large.php` turn display on, likely left over from debugging. Forcing it off on
  production is the intended outcome.
- **The local container must be rebuilt** (`docker-compose build`) or it keeps its old `custom.ini`.
- **Stack traces in logs can include request data.** The logs are only readable in AWS, with existing
  access controls, so this is acceptable.
