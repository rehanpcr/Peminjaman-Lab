# Security and verification

## Trust boundaries

The browser sends untrusted values over HTTPS to Laravel’s web middleware. Laravel authenticates the session, authorizes the action, validates the fields, then calls a service to read or change MySQL data. The public catalog sends facility attributes. Authenticated availability responses contain the room name, booking availability label and interval. Administrative details and audit events require the Admin gate.

| STRIDE area | Relevant threat | Control |
| --- | --- | --- |
| Spoofing | Credential guessing, OTP or recovery replay, session fixation | Fortify, account and source throttles, scoped challenge lifetime, per-account challenge lock and session regeneration |
| Tampering | Status or role substitution, forged actions, simultaneous overlapping writes | Explicit field rules, CSRF, policies, state machine, InnoDB room locks and transactions |
| Repudiation | Denial of a booking or cancellation decision | Transactional status history, audited security actions and append-only audit records |
| Information disclosure | Cross-account booking or notifications, account listing, sensitive values in rendered errors | Ownership checks, filtered data, opaque 500s, class-only exception reporting and HTTPS |
| Denial of service | Expensive auth or unbounded calendar reads | Auth throttling, finite calendar windows, pagination and schedule indexes |
| Elevation of privilege | Admin enrollment bypass, stale authenticated sessions, role injection | Explicit Admin gate, session-bound 2FA, disabled-account enforcement, mass-assignment constraints |

## Transaction boundaries

Availability-changing transactions lock the room first, then reread relevant booking or schedule state. Block reassignment locks both rooms in increasing ID order. Facility administration locks affected rooms before changing availability and refuses to deactivate a facility with an active booking. The shared blocking query includes approved bookings and cancellation-pending bookings whose previous status was approved.

Booking state, status history and audit records commit together. Database notifications run after commit. Notification delivery can be monitored through the application’s operational error logs. Audit records are limited to event, actor ID, target type and ID, and timestamp.

## Deployment

Serve the Laravel public directory through a maintained HTTPS web server. Set the application URL to the HTTPS origin. Production enables HTTPS enforcement and secure cookies. Use HTTPS directly with the web server and PHP. If deploying behind a TLS-terminating proxy, configure Laravel to trust only that proxy’s addresses before enabling traffic. Configure web server logging to omit sensitive reset-link paths and query strings. Keep the application key, SMTP credentials, database credentials, backup files and TLS private keys outside public paths and version control.

Use separate MySQL accounts for schema migrations and runtime. Grant runtime SELECT, INSERT, UPDATE and DELETE on the individual application tables that require it. Grant only SELECT and INSERT on audit_logs. Grant only SELECT on migrations if runtime diagnostics require it. A database or table wildcard grant that includes UPDATE or DELETE on audit_logs defeats the table restriction. Run migration commands with the deployment account and web requests with runtime credentials.

Use a shared atomic-lock-capable cache for multiple instances. The provided configuration uses MySQL for cache and sessions. Deliver password reset messages over a configured SMTP service and set APP_URL to the trusted origin.

## Verification scope

The suite passed 17 tests and 240 assertions on PHP 8.3.37 and MySQL 8.0.30. It covers database integrity and rollback, two independent-process concurrency scenarios, CSRF, access control, TOTP, and recovery codes. The in-memory SQLite run passed all 15 applicable tests and skipped the two MySQL concurrency cases.

The Vite build, Pint, Larastan, Composer audit, and npm audit passed. The local TLS smoke check verified the certificate, HSTS, and the Secure and HttpOnly session cookie flags. A MySQL dump restored into a separate database with the same six synthetic facilities and five migration records. The local runtime database account has SELECT and INSERT privileges on the audit and status history tables.

ZAP and Burp verification is pending. The automated checks and dependency reports cover the included test cases and the installed lockfiles.
