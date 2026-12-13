# hairflystudio Booking — Development Roadmap

## 1. Roadmap purpose

This document sets the development order for hairflystudio Booking from the customer prototype to an operationally ready booking system.

The roadmap distinguishes:
- **Prototype:** validating look and flow with mock data.
- **Production implementation:** database, booking rules, authentication, operational panels, and approved integrations.

Do not start the next phase until the active phase criteria are met and the previous phase results are reviewed.

## 2. Execution principles

1. Complete the customer prototype first, because the project's initial goal is to gather owner feedback on look and flow.
2. Do not build authentication or an admin panel during the prototype phase.
3. Implement the backend based on validated flow and product decisions, not assumptions.
4. Build slot rules and double-booking prevention on the server. The UI must not be the only safeguard.
5. Preserve the barber availability model based on time exceptions. Do not use a permanent boolean `is_available`.
6. Split work into small, testable, reviewable changes.
7. Every requirement change must be reflected in `PRD.md`, `DESIGN.md`, or `AGENTS.md` according to its type.

## 3. Phase summary

| Phase | Name | Main outcome | Status |
|---|---|---|---|
| 0 | Preparation and project inspection | Verified repository baseline and configuration | Done |
| 1 | Customer booking prototype | Five customer flow screens with mock data | Done |
| 2 | Backend and database foundation | Data schema and Laravel foundation | In progress |
| 3 | Booking engine and real customer booking | Slot availability, validation, and booking storage | Planned |
| 4 | Authentication and admin panel | Admin login and operational dashboard | Planned |
| 5 | Booking operations and barber | Booking status, walk-in, barber exceptions, and affected booking handling | Planned |
| 6 | Customer history and notifications | History search and booking communication | Planned |
| 7 | Payment evaluation, QA, and deployment | Optional integration decisions and release | Planned |

Phase status must be updated when work actually starts or finishes. Do not mark a phase complete just because files or pages have been created.

## 4. Phase details

### Phase 0 — Preparation and project inspection

**Goal:** ensure the technical baseline is known before code changes.

Work:
- Inspect repository structure, active branch, and Git status.
- Check Laravel, PHP, Vue, Inertia, Tailwind CSS, Vite, and TypeScript versions from dependencies and actual configuration.
- Run dependency installation according to the available lockfile.
- Run the project's built-in build and checks.
- Record documentation or configuration conflicts that need a decision.
- Ensure local run instructions are documented.

Important note:
- The initial document mentions Tailwind v4 `@theme`, but the repository configuration previously inspected indicates Tailwind v3. Verify before changing tokens or configuration. Do not perform a major upgrade as a side effect of design work.

Completion criteria:
- The application can run locally.
- Dependency versions and build method are known.
- No major dependency changes without an explicit decision.
- Relevant configuration conflicts are resolved or recorded.

### Phase 1 — Customer booking prototype

**Goal:** gather owner feedback on customer look and flow on mobile devices.

Constraints:
- Mock data only.
- No database, migrations, backend booking, authentication, admin panel, or barber panel.
- No online payment, OTP, or WhatsApp automation.
- Buttons that are not yet functional must be treated as demonstration elements.

Work order:
1. Prepare design tokens, fonts, base layout, header, progress indicator, and bottom action bar.
2. Create mock data for services, barbers, and slots.
3. Build the select service screen.
4. Build the select barber screen, including the unavailable barber state.
5. Build the select date and time screen.
6. Build the personal details screen and summary.
7. Build the confirmation screen with an example booking code.
8. Connect navigation and state between screens.
9. Check display and interaction at 360 px, 390 px, and 768 px viewports.
10. Demonstrate to the owner and record feedback.

Completion criteria:
- Five screens are reachable in the correct order.
- Selection data stays consistent throughout the flow.
- Available, selected, and unavailable states are displayed correctly.
- `offDays` and `Siapa saja` behavior follows `PRD.md`.
- Display follows `DESIGN.md`.
- Build succeeds and there are no major errors in the main flow.
- The owner has reviewed the prototype or the approval/feedback status is recorded.

**Gate to phase 2:** core flow and requirements have been reviewed. Changes from owner feedback are updated in documents before backend design.

### Phase 2 — Backend and database foundation

<badge>Active phase</badge>

**Goal:** prepare production data structure after the customer flow is approved.

Work:
- Define the database schema based on confirmed product decisions.
- Design minimal entities for services, barbers, operating hours, availability exceptions, bookings, and customer details.
- Determine relationships, indexes, constraints, statuses, timestamps, and data deletion rules.
- Create Laravel migrations and models.
- Prepare seeders for service, barber, and development data.
- Define the strategy for storing WhatsApp numbers and searching customer history.
- Document architecture decisions and data integrity rules.

Completion criteria:
- [ ] Schema and relationships are reviewed before migrations are considered final ← INI YANG BELUM
- [x] Migrations can run from an empty database (verified by RefreshDatabase)
- [x] Seeders produce consistent development data
- [x] Time-based exception availability rules are preserved
- [x] No sensitive data or credentials enter the repository

**Gate to phase 3:** the data model is stable enough to support slot calculation and booking storage.

### Phase 3 — Booking engine and real customer booking

**Goal:** turn the prototype into a booking flow that is actually stored and validated by the server.

Work:
- Fetch services, barbers, operating hours, and slots from the backend.
- Implement service duration against operating hours.
- Apply barber exceptions based on `start_at` and `end_at`.
- Apply the `Siapa saja` rule to find the earliest slot from available barbers.
- Re-validate selected date, barber, service, and slot on the server when the booking is submitted.
- Prevent double booking through transactions and appropriate constraints/locking.
- Store booking data and summary result.
- Create a unique booking code.
- Clearly show success and failure results.
- Handle slots taken before the customer finishes booking.

Completion criteria:
- Valid bookings are stored in the database.
- Bookings on the same slot cannot overwrite each other.
- Unavailable slots cannot be booked through request manipulation.
- Price and duration are calculated from server data, not trusted from browser input.
- Validation failures provide actionable messages.

**Gate to phase 4:** the customer booking flow is stable and testable end to end.

### Phase 4 — Authentication and admin panel

**Goal:** provide secure access for owner/admin to manage operations.

Work:
- Use an authentication mechanism suited to the starter kit and project version.
- Provide admin accounts through an owner-controlled process.
- Do not provide public admin registration.
- Apply middleware and authorization on the server; hiding menus in the frontend is not security.
- Create an admin layout separate from customer booking.
- Build dashboard and daily schedule views.
- Show bookings with service, customer, barber, date, time, and status information.
- Restrict access according to roles actually needed.

Completion criteria:
- Admin pages are accessible only to authenticated and authorized users.
- Admin endpoints are also protected on the server.
- No public registration path can create an admin account.
- The owner can view bookings and daily schedules.
- The admin display is usable at the target operational screen sizes.

**Note:** role details, barber account requirements, and permissions must be confirmed before creation. Do not assume barbers must have accounts in the initial release.

### Phase 5 — Booking operations and barber

**Goal:** support daily shop activity and schedule changes without damaging existing bookings.

Work:
- Add walk-in input.
- Apply booking statuses: booked, done, canceled, and no-show per the approved flow.
- Add a `Selesai` action to record actual end time.
- Implement barber availability exception management.
- Only the owner may set exceptions; barbers may only submit requests if that feature is approved.
- Require a reason for availability changes.
- Show a preview of affected bookings before saving an exception.
- Require resolving an action for affected bookings before saving.
- Add undo window, soft delete, availability history, and audit log.
- Handle existing bookings with options: reassign barber, ask customer to rebook, or cancel.
- Use statuses `needs_reschedule`, `reassigned`, and `canceled_by_shop` if approved in the final status design.

Completion criteria:
- Admins can manage booking status according to permissions.
- Availability changes do not silently delete or ignore existing bookings.
- All important changes are recorded with actor, time, reason, and changed values.
- The owner can review change history.
- Tests cover booking conflicts and exception changes.

### Phase 6 — Customer history and notifications

**Goal:** help customers and owner trace and communicate bookings.

Work:
- Build booking history search by WhatsApp number.
- Define the verification required before showing or changing booking data.
- Provide manual communication flow through WhatsApp links and message templates.
- Prepare notifications for booking and availability changes if requirements are confirmed.
- Evaluate WhatsApp automation separately, including provider, cost, approval, and technical limits.

Completion criteria:
- History is accessible only through the approved verification mechanism.
- Booking change messages contain correct information.
- Notification delivery failures do not damage booking data.
- Automation is built only after provider and operational requirements are decided.

### Phase 7 — Payment evaluation, QA, and deployment

**Goal:** prepare the system for real use with controlled operational risk.

Work:
- Evaluate whether online payment is needed. The initial decision is pay on site using cash or QRIS.
- If online payment is approved, define provider, payment status flow, callback/webhook, refund, and reconciliation before implementation.
- Test customer and admin flows on target devices and browsers.
- Test validation, authorization, slot conflicts, and error scenarios.
- Check security configuration, environment, logging, backup, and database recovery.
- Prepare deployment, domain, HTTPS, and application update process.
- Prepare a short operational guide for the owner.

Completion criteria:
- Main tests pass.
- No known critical bugs in the booking flow.
- Access and data are protected per release requirements.
- Backup and recovery procedures have been tested.
- The owner approves operational readiness.

## 5. Priority and scope change rules

- Work in the active phase has higher priority than ideas for later phases.
- Bugs blocking active phase completion criteria may be prioritized.
- New feature requests must be classified into the appropriate phase.
- Do not slip later-phase features into the active phase without approval and document updates.
- If owner feedback changes product decisions, update `PRD.md` first, then adjust `DESIGN.md`, `AGENTS.md`, and the roadmap as affected.
- Optional features such as online payment and WhatsApp automation are not automatically release requirements.

## 6. How the AI Agent uses the roadmap

Before working on a task:
1. Read `AGENTS.md`, `PRD.md`, `DESIGN.md`, and `ROADMAP.md`.
2. Identify the active phase.
3. Match the task to that phase's work and criteria.
4. If the task is outside the active phase, explain why and do not start implementation without approval.
5. Split work into small units.
6. After finishing, run relevant checks and report changed files, test/build results, and remaining work.

## 7. Status notes

- Active phase when this document was updated: **Phase 2 — Backend and database foundation (~85% complete)**. Schema, seeders, models, dan schema test sudah terimplementasi. Remaining: review schema formal, MySQL validation, relation tests.
- Phase 0 must be verified against the actual repository state before further implementation.
- Later phases remain planned until the previous phase gate is met.
