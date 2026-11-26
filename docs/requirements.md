# Requirement traceability

The implementation uses the PRD’s requirement IDs. The feature tests run through Laravel’s HTTP kernel. The concurrency tests use separate PHP processes and InnoDB transactions.

| ID | Implementation | Verification |
| --- | --- | --- |
| FR-01 | Fortify login, logout and role-aware dashboard | AccountSecurityTest · login, logout and enrollment |
| FR-02 | Admin room and lab management, capacity, activation and building assignment | CampusBookingTest · master data and active booking protection |
| FR-03 | FullCalendar monthly, weekly and daily views, facility filter and scoped availability feed | CampusBookingTest · catalog and calendar, Vite build |
| FR-04 | Booking form, authenticated ownership and initial pending status | CampusBookingTest · booking workflow and date validation |
| FR-05 | AvailabilityService overlap query and room-level InnoDB locking | CampusBookingTest · adjacent slots, RoomConcurrencyTest |
| FR-06 | Admin decision endpoint, required rejection reason, history and notification | CampusBookingTest · approval and rejection workflows |
| FR-07 | Owner-only cancellation before the booking starts | CampusBookingTest · cancellation workflow and ownership |
| FR-08 | Personal bookings, detail and status timeline | CampusBookingTest · scoped access and booking detail |
| FR-09 | Append-only AuditLog model and filterable Admin interface | CampusBookingTest · admin audit list, rollback and immutability |
| FR-10 | Active facility catalog and anonymous public facilities | CampusBookingTest · catalog and landing |
| FR-11 | Building management and room listing | CampusBookingTest · master data |
| FR-12 | Schedule block creation, edit and removal under room locks | CampusBookingTest · block management, RoomConcurrencyTest |
| FR-13 | User account management, deactivation and reset | CampusBookingTest · master data, AccountSecurityTest · reset |
| FR-14 | Account name and password updates, current password confirmation | CampusBookingTest · profile updates |
| FR-15 | Database notifications after commit, recipient-scoped reading | CampusBookingTest · submit, cancellation, recipient and rollback |
| FR-16 | Admin reports with period, facility, building, type and status filters | CampusBookingTest · report restrictions and room filter |
| FR-17 | Immutable-by-workflow status history for submissions and transitions | CampusBookingTest · booking workflow and rollback |
| FR-18 | Availability, capacity, facility state and time validation inside approval | CampusBookingTest · conflict at approval, RoomConcurrencyTest |
| FR-19 | Cancellation decision and separate cancellation decision metadata | CampusBookingTest · cancellation approval and denial |
| FR-20 | Only cancellations originating from an approved booking continue blocking | CampusBookingTest · approved and pending cancellation workflows |
| SR-01 | Fortify, Argon2id, MFA, encrypted sessions and credential lifecycle | AccountSecurityTest · login, logout, expiry and TOTP |
| SR-02 | BookingPolicy and recipient ownership queries | CampusBookingTest · scoped access |
| SR-03 | Form Requests and endpoint filter validation | CampusBookingTest · status, invalid dates, nonmatching filter |
| SR-04 | Parameter binding with Eloquent and validated filters | CampusBookingTest · catalog filters, Larastan |
| SR-05 | Blade escaping and browser CSP | CampusBookingTest · profile output, AccountSecurityTest · headers |
| SR-06 | Laravel web CSRF middleware | AccountSecurityTest · missing-token request |
| SR-07 | Login, OTP, password reset and write endpoint throttles | AccountSecurityTest · login rate limit and pending challenge expiry |
| SR-08 | Production HTTPS requirement, HSTS and private configuration | AccountSecurityTest · HTTPS and headers, local TLS smoke check |
| SR-09 | AuditLogService with allowlisted metadata | CampusBookingTest · transactional audits, AccountSecurityTest · auth audit |
| SR-10 | Debug disabled and class-only exception reporting | AccountSecurityTest · generic server error |
| SR-11 | Hidden account secrets, calendar data allowlist and scoped enrollment | AccountSecurityTest · serialization and enrollment, CampusBookingTest · calendar |
| SR-12 | InnoDB room lock and fresh conflict reads | RoomConcurrencyTest · simultaneous approvals |
| SR-13 | Admin gate requires active role and confirmed MFA | AccountSecurityTest · enrollment and session binding, CampusBookingTest · Admin access denial |
| SR-14 | Prohibited status inputs and dedicated transition service | CampusBookingTest · direct status submission and invalid transitions |
| SR-15 | BookingPolicy checks cancellation ownership | CampusBookingTest · cross-account cancellation denial |
| SR-16 | Audit model guards, read-only routes and database grants for deployment | CampusBookingTest · mutation route rejected and model deletion blocked |
| SR-17 | Admin gate and policy for cancellation decisions | CampusBookingTest · unauthorized cancellation decision |
| SR-18 | Cancellation rejection restores only the recorded valid prior state | CampusBookingTest · cancellation restored to approved and pending |
| SR-19 | Availability applies the same blocking predicate to calendar and conflict queries | CampusBookingTest · pending cancellation on calendar and approval conflict |

## Booking state rules

| From | Intent | To |
| --- | --- | --- |
| New | User submits | Pending |
| Pending | Admin approves or rejects | Approved or rejected |
| Pending or approved | Owner requests cancellation before start | Cancellation pending |
| Cancellation pending | Admin approves cancellation | Cancelled |
| Cancellation pending | Admin rejects cancellation | Recorded prior pending or approved state |

Intervals use half-open boundaries. An appointment ending at 10:00 can be followed by an appointment starting at 10:00. Times are persisted in UTC. Booking and block forms interpret local times as Asia/Jakarta. Reports apply date filters at WIB midnight.
