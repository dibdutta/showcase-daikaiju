# error-logging Specification

## Purpose
Where PHP errors from the web site and the scheduled jobs are recorded, what each record contains,
and what visitors see when an error happens, so failures can be diagnosed from the logs alone.

## Requirements

### Requirement: Web errors appear in the web service log
A PHP error on any page or endpoint of the web site SHALL be recorded in the web service's
CloudWatch log group, alongside the access log, within a minute of happening.

#### Scenario: Fatal error on an AJAX endpoint
- **WHEN** a request to an AJAX endpoint ends with a PHP fatal error and an HTTP 500
- **THEN** the web service log contains an entry for that error

### Requirement: Scheduled job errors appear in the cron log
A PHP error in a scheduled job SHALL be recorded in the cron job's CloudWatch log group, in the log
of the run that hit it.

#### Scenario: Error during a cron run
- **WHEN** a cron run hits a PHP error
- **THEN** that run's log in the cron log group contains an entry for the error

### Requirement: Each error record identifies its source
Each logged error MUST include its time, severity, message, and the file and line where it happened.
Uncaught exceptions MUST also include their stack trace.

#### Scenario: Uncaught exception
- **WHEN** a page throws an uncaught exception
- **THEN** the log entry shows the time, the message, the file and line, and the stack trace

### Requirement: Fatal errors are always logged
Fatal errors MUST be logged even when a page lowers its own error level. Notices, warnings and
deprecation messages SHALL NOT be logged in production.

#### Scenario: Page that suppresses warnings
- **WHEN** a page that sets a reduced error level hits a fatal error
- **THEN** the fatal error is logged

#### Scenario: Deprecation notice
- **WHEN** legacy code triggers a deprecation notice in production
- **THEN** no log entry is written for it

### Requirement: Visitors never see raw error text
On production, the response to a visitor MUST NOT contain PHP error messages, file paths or stack
traces, for both pages and JSON endpoints.

#### Scenario: Fatal error on a page
- **WHEN** a page hits a fatal error on production
- **THEN** the visitor gets an error response with no PHP message, file path or stack trace in it
- **AND** the error is in the web service log

### Requirement: Logs survive container replacement
Error records MUST NOT be kept only inside a container. They MUST still be readable after the task
that produced them has stopped or been replaced by a deploy.

#### Scenario: Deploy after an error
- **WHEN** an error is logged and the web task is then replaced by a deploy
- **THEN** the error entry is still readable in CloudWatch
