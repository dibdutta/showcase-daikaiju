# Proposal: Send PHP errors to the logs

## Why

After the December Holiday Auction closed (Dec 20, 2026, 6:00 PM EST), production returned 14 server
errors (HTTP 500) on search, the Extended listing, the image viewer and an admin page. None of them left
a PHP error in CloudWatch (`/ecs/showcase-prod-web` or `/ecs/showcase-prod-cron`). The causes had to be
worked out by reading code, which took far longer than reading a stack trace would have.

PHP errors are written to a file inside each container (`/tmp/php_errors.log`, seen in the local
container) instead of to the container's standard error stream, which is what ECS sends to CloudWatch.
That file is never collected and is lost whenever a task is replaced or a deploy runs.

## What Changes

- PHP errors from the web service and the cron job go to standard error, so they appear in their
  CloudWatch log groups next to the Apache access log, with time, message, file and line.
- Fatal errors are always logged, whatever error level an individual page sets.
- Visitors keep seeing a normal error page; raw PHP error text is never shown on a production page or
  in a JSON response.
- The PHP settings are defined once, in the image build, so the local container and production use the
  same settings.

## Out of Scope

- Fixing the individual bugs that cause errors (handled in their own changes).
- Removing the per-page `error_reporting(...)` and `ini_set('display_errors', ...)` lines from about 78
  legacy files. Fatal errors are logged regardless; a cleanup can follow separately.
- Logging notices, warnings and deprecations from legacy code. These would flood the logs.
- New CloudWatch alarms or alert emails on PHP errors (a possible follow-up once the volume is known).
- Removing the stray `src/php.ini` from the web root, which is publicly downloadable. It is noted as a
  follow-up because it only holds an upload limit.

## Capabilities

### New Capabilities
- `error-logging`: Where PHP errors from the web site and the scheduled jobs are recorded, what is
  recorded, and what visitors see when an error happens.

### Modified Capabilities
None.

## Impact

- **Image build:** `Dockerfile`, the PHP settings file it writes (`/usr/local/etc/php/conf.d/custom.ini`).
- **Application bootstrap:** `src/lib/configures.php` sets the error level and display setting for every
  page; it must not undo the logging.
- **Production:** every page and the cron job, after the next deploy. Log volume in
  `/ecs/showcase-prod-web` rises slightly (errors only).
- **Local development:** the local container must be rebuilt to pick up the image's settings.
