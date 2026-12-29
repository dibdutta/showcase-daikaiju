# Spec Delta

## Purpose
How long an admin login lasts, how it ends when the admin is inactive, and how the timeout is configured, so
admins can work through long tasks without being logged out unexpectedly.

## ADDED Requirements

### Requirement: Admin sessions end after a period of inactivity
An admin login SHALL end when the admin has made no admin request for longer than the configured timeout.
Each admin request within the timeout MUST reset the inactivity clock.

#### Scenario: Active admin stays logged in
- **WHEN** an admin makes a request every 20 minutes for two hours
- **THEN** the admin stays logged in throughout

#### Scenario: Idle admin is logged out
- **WHEN** an admin makes no request for longer than the timeout and then opens an admin page
- **THEN** the admin is sent to the admin login page
- **AND** the login page says the session expired because of inactivity

### Requirement: The default timeout is 60 minutes
When no timeout is configured, the admin inactivity timeout SHALL be 60 minutes.

#### Scenario: No configuration
- **WHEN** `ADMIN_SESSION_TIMEOUT_MINUTES` is not set
- **THEN** an admin idle for 59 minutes is still logged in
- **AND** an admin idle for 61 minutes is logged out

### Requirement: The timeout is configurable
The timeout SHALL be set in minutes by the `ADMIN_SESSION_TIMEOUT_MINUTES` environment variable. A missing,
non-numeric, zero or negative value MUST fall back to the 60-minute default. Values above 720 minutes (12
hours) MUST be capped at 720.

#### Scenario: Configured timeout
- **WHEN** `ADMIN_SESSION_TIMEOUT_MINUTES` is `90`
- **THEN** an admin idle for 80 minutes is still logged in, and one idle for 91 minutes is logged out

#### Scenario: Invalid value
- **WHEN** `ADMIN_SESSION_TIMEOUT_MINUTES` is `abc` or `0`
- **THEN** the 60-minute default applies

### Requirement: The timeout is enforced exactly
An admin MUST be logged out once the timeout has passed, regardless of PHP's session clean-up, and MUST NOT
be logged out before it has passed.

#### Scenario: Session data still present
- **WHEN** an admin's session data still exists after the timeout has passed
- **THEN** the admin's next request still ends the admin login

### Requirement: Expiry ends only the admin login
When an admin login expires, the admin's login details and page access SHALL be removed from the session.
The public site's buyer or seller login in the same browser MUST NOT be ended by the admin timeout.

#### Scenario: Admin who is also logged in as a buyer
- **WHEN** an admin login expires in a browser that is also logged in to the public site
- **THEN** the admin must log in again
- **AND** the public-site login is unaffected

### Requirement: Admin-only tools follow the same timeout
Admin-only scripts outside the admin folder that check for an admin login, such as the migration scripts,
SHALL apply the same timeout.

#### Scenario: Migration page after inactivity
- **WHEN** an admin idle for longer than the timeout opens a migration script
- **THEN** the script refuses access as it does for a logged-out admin
