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

**Answered (task 1.1, Dec 26, 2026):** a one-off copy of the production web image
(`showcase-prod-web:554`, image `236a02a`), started outside the load balancer, reported:

| Setting | Apache (web pages) | Command line (cron) |
|---|---|---|
| `log_errors` | **0 (off)** | **0 (off)** |
| `error_log` | empty | empty |
| `display_errors` | **1 (on)** | 1 (on) |
| `display_startup_errors` | 1 (on) | - |
| `error_reporting` | 32767 (E_ALL) | 32767 (E_ALL) |
| Main `php.ini` loaded | none | none |

- Production's `custom.ini` matches the `Dockerfile` exactly. `src/php.ini` is **not** loaded on
  production; loading it is a local-only quirk.
- A test page that set the same error level and display setting as `configures.php` and then called an
  undefined function returned **HTTP 500 with an empty body**, and **no error was written anywhere**:
  not to standard error (nothing in this task's log) and not to a file (`/tmp` held no log).
- **Cause confirmed:** PHP error logging is off on production, so errors are discarded. They are not
  being written to an uncollected file, as the local container suggested.
- **Exposure confirmed:** display is on at the server level. Visitors are protected only where a page
  turns it off, which `configures.php` does. A page that turns it back on, or that fails before
  `configures.php` runs, can show raw error text to visitors.

These findings support Decisions 1 to 3 unchanged.

**Task 1.2 (Dec 26, 2026), CloudWatch over the last 30 days (the retention period):**
- No error file exists inside production containers: `error_log` is empty and the probe's `/tmp` held no log.
- `/ecs/showcase-prod-web` (174 MB): **no PHP error lines at all**, consistent with logging being off.
- `/ecs/showcase-prod-cron`: two deprecation notices on every run, **43,195 times each**
  ("Optional parameter `$imageshow` …" and "Optional parameter `$resize_width` …", from
  `lib/function.php`). They reach the log only because command-line PHP displays errors on standard
  output. The only fatal error was the Dec 20 read-only health-check script, not site code.
- Implication: once display is off, these notices stop appearing. Once logging is on, they would be
  *logged* instead unless the server-level error level excludes deprecations, notices and warnings.
  That is needed to meet the spec's "not logged in production" requirement (see Decision 5).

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
5. **Exclude deprecations, notices and warnings at the server level.** Add
   `error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING` to the same `custom.ini`
   (added after task 1.2 found two deprecation notices on every cron run, about 86,000 a month).
   Pages that load `configures.php` still get its fatal-only level; pages and scripts that set their own
   level still do so. Fatal errors are logged everywhere. No performance cost: PHP checks the level
   before building a message.

6. **Lock display off for web pages in Apache.** Add `php_admin_flag display_errors Off` and
   `php_admin_flag display_startup_errors Off` as an Apache config file in the image. Admin flags
   cannot be changed by `ini_set()` or `.htaccess`, so a page that turns display on and fails before
   `configures.php` loads still shows no error text. Local test 3.2 found this case: `cart.php` and
   `auction_images_large.php` turn display on before loading `configures.php`, and
   `cron_invoice_expiry.php` turns it on and never loads it, yet can be opened in a browser.
   Command-line PHP (cron) is not affected. Decision 3 stays as a second safeguard.

## Risks / Trade-offs

- **More log volume.** Low: only fatal-class errors are logged. Watch the first week after deploy.
- **A page that relies on display being on.** None found on production paths; `cart.php` and
  `auction_images_large.php` turn display on, likely left over from debugging. Forcing it off on
  production is the intended outcome.
- **The local container must be rebuilt** (`docker-compose build`) or it keeps its old `custom.ini`.
- **Stack traces in logs can include request data.** The logs are only readable in AWS, with existing
  access controls, so this is acceptable.
