# Progress — hairflystudio Booking

## Active phase

Phase 3 — Booking engine and real customer booking (In progress)

## Status by phase

| Phase | Name | Status |
|---|---|---|
| 0 | Preparation and project inspection | Done |
| 1 | Customer booking prototype | Done |
| 2 | Backend and database foundation | Done |
| 3 | Booking engine and real customer booking | In progress |
| 4 | Authentication and admin panel | Not started |
| 5 | Booking operations and barber | Not started |
| 6 | Customer history and notifications | Not started |
| 7 | Payment evaluation, QA, and deployment | Not started |

## Done

- [x] Phase 1: Customer booking prototype (5 screens, 8 reusable components, mock data, composable) — commit `b3a0660`
- [x] Final UI refinement Phase 1: consistent Google Sans Flex font, updated operating hours, datetime page alignment, social icons in header — commit (pending)
- [x] fix: booking confirmation button on CustomerDetails (canConfirm) — commit (pending)
- [x] docs: lowercase paths in AGENTS.md (pages/, components/) — commit (see history)
- [x] docs: new mandatory commit rules in AGENTS.md §9 — commit (see history)
- [x] fix: local date, dynamic mock data, barber reset behavior — commit (see history)
- [x] docs: create progress.md — commit (see history)
- [x] feat(database): add backend foundation schema and seeders — commit `b5cddb5`
- [x] Eloquent models (9 models) dengan relationships, casts, fillable, dan soft deletes — commit (lihat history)
- [x] DatabaseSchemaTest (8 tests) memverifikasi tabel, kolom, dan seeder — commit (lihat history)
- [x] BarberUnavailabilitySeeder dan BusinessHourSeeder dengan data development — commit (lihat history)
- [x] MySQL validation: `migrate:fresh --seed` sukses (MySQL 8.4.3, 17 tabel; seeders: 6 services, 4 barbers, 7 business hours, 1 barber unavailability, 1 user test)
- [x] Model relationships test (9 tests)
- [x] Phase 3A: Slot availability service + booking controller + routes + 5 tests — commit `98ba547`
- [x] Phase 3B: Booking submission via POST /booking (BookingController@store, server-side revalidation, transaction/locking double-booking prevention, unique code `HF-####`) with 8 tests (BookingSubmissionTest)
- [x] `GET /booking/barbers` returns offDays derived from BarberUnavailability
- [x] Frontend wiring: SelectService, SelectBarber, SelectDateTime load services, barbers, and slots from backend endpoints; CustomerDetails submits via Inertia form; Confirmation reads the booking from the server flash; mock data files removed

## In progress

- [ ] Phase 3 completion: end-to-end booking flow verification (select service, barber, date, slot, submit, confirmation with server booking code)

## Not started

- [ ] Phase 4: Authentication and admin panel
- [ ] Phase 5: Booking operations and barber
- [ ] Phase 6: Customer history and notifications
- [ ] Phase 7: Payment evaluation, QA, and deployment

## Open findings

| # | Issue | Related file | Severity | Status |
|---|---|---|---|---|
| 1 | Capitalization path mismatch in AGENTS.md | `AGENTS.md` §8 | High | Done (fixed) |
| 2 | Mock slot data only 2 days | `resources/js/pages/Booking/SelectDateTime.vue` | Medium | Done (replaced by backend slot endpoint) |
| 3 | `toISOString()` UTC for today's date | `SelectDateTime.vue` | Medium | Done (replaced with local date) |
| 4 | Barber silently reset when date changed | `useBookingFlow.ts`, `SelectDateTime.vue` | High | Done (message shown before reset) |
| 5 | Unavailable barber not marked on first SelectBarber visit | `SelectBarber.vue` | Low | Done (uses today's date by default) |
| 6 | Confirmation demo buttons use `alert()` | `Confirmation.vue` | Low | Retained (per decision) |
| 7 | "Not in" message not shown on initial load | `SelectDateTime.vue` | Low | Done (watch with immediate: true) |

## Recent decisions (prototype revision)

- Cut style (chip) and additional notes removed from screen 4. Customers communicate the cut style directly to the barber.
- `Siapa saja` becomes the default choice on the Select barber screen.
- WhatsApp number: digits only, starts with `08`, length 10–13 digits (strict, shorter/longer rejected), displayed with a space every 4 digits, numeric keyboard on mobile.
- Service and barber cards: same size, semibold names, no shift when selected (inset ring).
- StyleChips component removed (Commit 5).
- Muted color updated from #8C7A68 to #706050 (WCAG AA compliant).
- WhatsApp number cursor may jump to the end when editing in the middle of the digits: accepted for the prototype.
- Customer booking uses only the light theme (does not follow system dark mode). Secondary text uses the mutedText token (#706050).

## Causes of revisions

- Card shifted when selected: border 1 px → border-2 changed inner size.
- Title blended with caption: name and description without enough weight difference.
- Dark placeholder: placeholder color same as input text.

## Next steps

- [ ] Verify the full booking flow in a running app (services, barbers, slots, submission, confirmation)
- [ ] Record owner feedback on the backend-backed flow
