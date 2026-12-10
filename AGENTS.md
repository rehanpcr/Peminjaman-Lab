# UI Refactoring Rules

## Project Context

This is an existing, functional Campus Room and Laboratory Booking Information System.

The current application already contains implemented business logic, authentication, authorization, database operations, and security controls.

The current objective is UI/UX refactoring only, based on the approved Figma prototype.

## Figma Source of Truth

https://www.figma.com/design/5XjdCu92WMR9dQPiZx4tch/Ruang-Kampus-%E2%80%94-Prototipe-Peminjaman-Fasilitas-PCR?node-id=0-1

Use Figma MCP to retrieve actual design information before modifying an interface.

## Mandatory Preservation Rules

Preserve all existing:

- Database schemas and migrations.
- Models and relationships.
- Controllers and services.
- Routes and route names.
- Authentication and authorization.
- Two-factor authentication.
- Middleware and policies.
- FormRequest validation.
- CSRF protection.
- Booking and cancellation logic.
- Database transactions and locking.
- Audit logs.
- Notifications.
- Reporting functionality.

Do not rebuild the application from scratch.

Do not replace existing business logic with dummy data.

Do not modify backend functionality unless explicitly approved.

## Allowed Changes

Prioritize modifications to:

- resources/views/
- resources/css/
- resources/js/
- public/assets/
- Existing reusable UI components.
- Frontend design tokens.
- Frontend dependencies when necessary and approved.

## Figma Implementation Rules

- Match the actual Figma design.
- Preserve typography, colors, layout, sizing, spacing, shadows, border radius, and visual hierarchy.
- Retrieve the screenshot and design context of each frame before implementation.
- Use original Figma assets whenever available.
- Reuse existing Blade components.
- Create shared components for repeated UI patterns.
- Preserve actual database-driven content.
- Do not substitute the design with a generic dashboard template.
- Do not introduce React, Vue, or Bootstrap.
- Use the existing Laravel Blade, Tailwind CSS, and Alpine.js stack.
- Do not implement entire pages as static images.

## Security Requirements

Never remove or weaken existing security controls during UI refactoring.

Preserve CSRF tokens, form methods, input names, validation messages, route parameters, authorization directives, and escaped output.

Do not introduce unsafe HTML rendering, insecure JavaScript operations, or unauthorized data exposure.

## Verification

After modifying each page:

1. Build frontend assets.
2. Open the application in a browser.
3. Capture a screenshot at the Figma frame's viewport size.
4. Compare the implementation against Figma.
5. Fix visual differences.
6. Test existing functionality.
7. Run relevant functional and security tests.
8. Report modified files and outstanding issues.

Do not mark a page complete until its visual and functional verification has been performed.

## Change Management

Work incrementally, one module at a time.

Before changing any backend file, explain the reason and request approval.

If a Figma interaction conflicts with an existing security or business requirement, preserve the requirement and report the conflict.
