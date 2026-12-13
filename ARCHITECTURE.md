# Architecture — hairflystudio Booking

## 1. Purpose of this document

This document describes the application architecture of hairflystudio Booking, the separation between frontend and backend, data flow, and the conceptual design for the production phase.

The architecture is split into two conditions:
- **Current prototype:** customer booking flow based on Vue and mock data.
- **Production target:** Laravel as the application backend, a relational database, customer booking, and an admin panel.

Do not build production-target components during the prototype phase. Follow the active phase in `ROADMAP.md`.

## 2. System context

hairflystudio Booking is a single-tenant web application for one barbershop.

System actors:
- **Customer:** views services, chooses a barber and slot, then submits booking data without an account.
- **Admin/owner:** in the production phase, manages services, barbers, schedules, bookings, and operations.
- **Barber:** not yet defined as an application user in the initial release. Barber account and permission requirements must be confirmed before implementation.

External systems that may be used in later phases:
- WhatsApp through `wa.me` links for manual communication.
- A payment provider only if online payment is approved later.
- Maps and Instagram as information links in the customer header.

These external integrations are not mandatory prototype dependencies.

## 3. Technology and responsibilities

| Layer | Technology | Responsibility |
|---|---|---|
| Web server and backend | Laravel 12 | Routing, server validation, business rules, admin authentication, data access |
| Frontend | Vue 3 | UI components, view state, customer and admin interactions |
| Page bridge | Inertia.js | Sends props from Laravel to Vue pages and handles navigation |
| Styling | Tailwind CSS | Layout, responsive styling, and design tokens |
| Build tooling | Vite | Development server and asset bundling |
| Production database | MySQL (planned) | Storage for services, barbers, bookings, schedules, and operational data |

Dependency versions and actual configuration must be checked from `composer.json`, `package.json`, the lockfile, and the repository configuration. Do not assume the Tailwind version based on syntax found in documents.

## 4. Prototype architecture

During the prototype phase, the customer flow runs on the frontend with hardcoded data.

```text
Customer Browser
       |
       v
Laravel Route / Inertia
       |
       v
Vue Booking Pages
       |
       +----> Mock data
       |      resources/js/data/mock.js
       |
       v
Customer booking UI
```

Prototype boundaries:
- No database or migrations.
- No real booking storage.
- No authentication or authorization.
- No admin or barber panels.
- No production booking API.
- Booking codes and confirmation results are demonstration data only.
- Local interactions are used only to demonstrate flow and UI state.

Recommended frontend structure:

```text
resources/js/
├── Components/
│   └── Booking/
│       ├── StepHeader.vue
│       ├── BottomActionBar.vue
│       ├── ServiceOption.vue
│       ├── BarberCard.vue
│       ├── DateSelector.vue
│       └── TimeSlot.vue
├── data/
│   └── mock.js
└── Pages/
    └── Booking/
        ├── SelectService.vue
        ├── SelectBarber.vue
        ├── SelectDateTime.vue
        ├── CustomerDetails.vue
        └── Confirmation.vue
```

The names and file split above are a recommended structure, not a claim that all of these files already exist. Check the repository structure before creating or moving files.

Prototype state:
- Store service, barber, date, time, and customer data in the booking flow state on the frontend.
- Preserve selections when moving between screens.
- Do not use `localStorage` as a backend substitute.
- When the date changes and the selected barber becomes unavailable, show an explanation and ask the customer to choose again. Do not silently replace the selection.

## 5. Production target architecture

After the prototype is approved, the application evolves into a Laravel monolith with Vue/Inertia as the UI.

```text
Customer Browser                 Admin Browser
       |                                |
       +---------------+----------------+
                       |
                       v
                 Laravel App
                       |
         +--------------+---------------+
         |              |               |
         v              v               v
    Web/Inertia     Validation &     Authentication
      Routes        Authorization     (Admin)
         |              |               |
         +--------------+---------------+
                       |
                       v
                 Application Logic
                       |
         +--------------+---------------+
         |              |               |
         v              v               v
    Booking Rules   Availability      Admin Operations
                    Rules
         |              |               |
         +--------------+---------------+
                       |
                       v
                  Eloquent Models
                       |
                       v
                     MySQL
```

Principles:
- Laravel is the source of truth for price, duration, availability, booking status, and authorization.
- Vue is responsible for presentation and interaction, not security decisions or final validation.
- Inertia connects page requests between Laravel and Vue.
- MySQL stores production data.
- Important business rules must not live only in the browser.

## 6. Application responsibility split

### 6.1 Customer UI

Responsibilities:
- Display services and prices from the server.
- Select service, barber, date, and time.
- Submit name and WhatsApp number.
- Display summary and booking result.
- Display validation errors and slots that are no longer available.

Customers do not need an account under the current product decision.

### 6.2 Admin UI

Target scope:
- Admin/owner login.
- View schedule and booking list.
- Manage services and barbers according to permissions.
- Change booking status.
- Manage barber availability exceptions.
- Review change history.

The admin panel is built in phases 4 and 5 of `ROADMAP.md`.

### 6.3 Laravel backend

Responsibilities:
- Validate all input.
- Check price and duration against server data.
- Calculate available slots.
- Check barber exceptions.
- Prevent double booking.
- Store bookings and generate a unique code.
- Check admin authentication and authorization.
- Record important operational changes.

### 6.4 Database

MySQL is planned as the production database. The final schema must be defined in phase 2 after product decisions are confirmed.

## 7. Conceptual domain model

The following list is an initial design to help discussion and backend planning. It is **not** a final migration schema. Column names, data types, relationships, constraints, and retention policies must be reviewed before implementation.

| Entity | Responsibility | Conceptual attributes |
|---|---|---|
| `services` | List of bookable services | name, description, price, duration, active status |
| `barbers` | Barber data | name, specialty, photo, operational status |
| `business_hours` | Store operating hours | day, open time, close time |
| `barber_unavailability` | Barber absence exceptions | barber, start, end, type, reason, creator |
| `bookings` | Core booking data | code, customer, service, barber, start/end time, price snapshot, status |
| `booking_status_histories` | Booking status change history | booking, old status, new status, actor, time, note |
| `audit_logs` | Trace of important operational changes | actor, action, target, old/new values, reason, time |

Notes:
- Customer details may be stored on the booking or split into a customer entity once history-by-WhatsApp-number requirements are confirmed.
- Price and duration snapshots on the booking are needed so future service price changes do not alter old booking records.
- Do not add barber account tables before barber login requirements are approved.
- Payment entities are not needed while the payment model remains pay on site.
- `booking_status_histories` and `audit_logs` have different purposes: booking status history explains the booking lifecycle, while audit logs record important administrative changes.

## 7.1 Phase 2 foundation schema already implemented

The following tables and relationships have been created in Phase 2. This schema is a data foundation, not a booking engine.

| Table | Main columns | Relationships |
|---|---|---|
| `services` | `name`, `description`, `price`, `duration`, `is_active` | has many `bookings` |
| `barbers` | `name`, `specialty`, `photo_path`, `is_active` | has many `bookings`, has many `barber_unavailabilities` |
| `business_hours` | `day_of_week`, `open_time`, `close_time` | - |
| `barber_unavailabilities` | `barber_id`, `start_at`, `end_at`, `type`, `reason`, `created_by`, `deleted_at` | belongs to `barber`, belongs to `users` (`created_by`) |
| `customers` | `name`, `phone` (unique) | has many `bookings` |
| `bookings` | `code` (unique), `customer_id`, `service_id`, `barber_id`, `start_at`, `end_at`, `price`, `duration`, `status` | belongs to `customer`, `service`, `barber`; has many `booking_status_histories` |
| `booking_status_histories` | `booking_id`, `old_status`, `new_status`, `actor_id`, `actor_role`, `note` | belongs to `booking`, belongs to `users` (`actor`) |
| `audit_logs` | `actor_id`, `actor_role`, `action`, `target`, `old_value`, `new_value`, `reason`, `ip`, `user_agent` | belongs to `users` (`actor`) |

Data integrity rules:
- Price and duration are snapshotted on `bookings.price` and `bookings.duration`.
- Barber availability uses time ranges on `barber_unavailabilities`, not a boolean `is_available`.
- `barbers` has no `is_available` column.
- WhatsApp numbers are normalized and unique on `customers.phone`.
- Soft delete is used on `barber_unavailabilities`.
- Booking status is stored as a string so final transitions can be refined in Phase 5.

## 8. Booking domain rules

### 8.1 Price and duration

- The customer selects `service_id`, not a price trusted by the backend.
- The backend retrieves price and duration from service data.
- The booking stores a snapshot of price and duration at creation time.
- Service duration is an input for calculating end time and slot conflicts.

### 8.2 Barber availability

- Barbers are available by default during operating hours, unless an exception exists.
- Use exceptions with `start_at` and `end_at`, not a permanent boolean `is_available`.
- The prototype only uses `offDays` for UI demonstration.
- The production system must check exceptions and existing bookings within the requested time range.
- Buffer rules between bookings are not yet defined and must be confirmed before implementation.

### 8.3 Selecting `Siapa saja`

- The backend finds the earliest slot from available barbers.
- Barbers with an exception or booking conflict must not be offered for that slot.
- The response must return a barber and time that can actually be booked.
- The tie-break rule when several barbers share the earliest slot must be defined during implementation.

### 8.4 Double-booking prevention

- Validate availability on the server when the customer requests a slot.
- Re-validate when the customer submits the booking.
- Use a database transaction and an appropriate locking/constraint mechanism to prevent two requests from taking the same slot.
- Do not rely on slot status from a page that may already be stale.
- If the slot has been taken, return an error asking the customer to choose another slot.

### 8.5 Booking status

Initial statuses listed in operational requirements:
- `booked`
- `done`
- `canceled`
- `no_show`

Additional statuses proposed for shop-side changes:
- `needs_reschedule`
- `reassigned`
- `canceled_by_shop`

Final statuses and allowed transitions must be decided before building the operational panel. Do not let the frontend change status freely.

## 9. Production request flow

### 9.1 Creating a booking

```text
Customer
   |
   v
Requests service, barber, date
   |
   v
Laravel fetches service and schedule data
   |
   v
Availability rules calculate slots
   |
   v
Customer selects slot and fills in data
   |
   v
POST booking request
   |
   v
Server validation + re-check conflict
   |
   v
Database transaction
   |
   +---- slot conflict ----> Return error, ask to pick another slot
   |
   v
Store booking + unique code
   |
   v
Send booking result to confirmation page
```

### 9.2 Changing barber availability

```text
Admin/Owner
     |
     v
Selects barber and time range
     |
     v
Laravel checks authorization and reason
     |
     v
Shows affected bookings
     |
     v
Admin completes action for each booking
     |
     v
Store exception and booking changes
     |
     v
Record audit log
     |
     v
Show result and provide undo per rules
```

The second flow is a production-phase operational target, not a prototype feature.

## 10. Security and privacy

Production target requirements:
- All important validation happens on the server.
- All admin routes and actions are protected by server-side authentication and authorization.
- No public admin registration.
- Passwords are managed through Laravel's hashing mechanism.
- CSRF protection and request validation follow Laravel mechanisms.
- Do not expose unnecessary customer data on public pages.
- Restrict booking history access based on an approved verification mechanism.
- Do not place secrets, credentials, or real personal data in the repository.
- Record important admin actions without including unnecessary sensitive data in logs.
- Apply HTTPS in deployment.

Customer data retention, deletion, and history verification mechanisms are not yet defined. Confirm before production release.

## 11. External integrations

| Integration | Current decision | Notes |
|---|---|---|
| Google Maps | Outbound link | No backend required in prototype |
| Instagram | Outbound link | No backend required in prototype |
| WhatsApp | Manual via `wa.me` in later phase | Automation not approved |
| Online payment | Not part of initial decision | Pay on site using cash or QRIS |
| Email / OTP | Not included | Do not add without an approved need |

## 12. Target code structure

The following structure is a direction for organization, not a requirement to create every folder now. Follow Laravel and repository conventions.

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Booking/
│   │   └── Admin/
│   ├── Requests/
│   └── Middleware/
├── Models/
└── Services/
    ├── Booking/
    └── Availability/

resources/js/
├── Components/
│   ├── Booking/
│   └── Admin/
├── Pages/
│   ├── Booking/
│   └── Admin/
└── data/
    └── mock.js   # prototype only; remove when no longer needed

database/
├── migrations/
└── seeders/

routes/
├── web.php
└── ...
```

Do not create service layers or abstractions just to satisfy the diagram. Add classes when domain responsibility and complexity actually require them.

## 13. Unfinalized architecture decisions

The following must be decided before the related phase:
- Actual dependency versions and configuration, especially Tailwind CSS.
- Final customer and booking schema.
- Buffer rules between bookings.
- Advance booking limits and cancellation/change rules.
- Whether barbers need accounts.
- Admin role and permission details.
- Verification for viewing booking history by WhatsApp number.
- Customer data retention and deletion.
- Whether WhatsApp automation is needed.
- Whether online payment is needed.

## 14. Relationship with other documents

- `AGENTS.md`: rules the AI Agent must follow.
- `PRD.md`: requirements, product decisions, customer flow, and scope.
- `DESIGN.md`: visual system and UI component behavior.
- `ROADMAP.md`: phase order and criteria for moving between phases.
- This `ARCHITECTURE.md`: technical boundaries and system structure design.

If product decisions change, update `PRD.md` first. Then update this architecture document and any other affected documents.
