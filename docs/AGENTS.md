# hairflystudio - Booking System

## Project
hairflystudio Booking is a mobile-first online booking website for the barbershop hairflystudio. Customers pick a service, pick a barber (or "Anyone"), pick a time slot, and book without creating an account. Single-tenant (one shop only). Not a SaaS product.

## Current phase: DESIGN PROTOTYPE ONLY
This is a throwaway visual test, not the final product.
- Build the customer booking flow screens only (see `PRD.md`).
- Use **hardcoded mock data**. No database, no migrations, no authentication, no real booking logic.
- Do not build the admin or barber panel yet.
- Do not build payment, WhatsApp automation, or OTP.
- Keep the code simple so it can be thrown away or rebuilt later.

## Tech stack
- Laravel (Vue starter kit) + Vue 3 + Inertia.js
- Tailwind CSS
- Fake data lives in a single file: `resources/js/data/mock.js`
- Later phases will add MySQL, but do not add it now.

## Read before you start any task
Before writing or changing code, read these files in this order. Do not skip.

1. `AGENTS.md` — this file. Operating rules, stack, code style, guard rails.
2. `PRD.md` — what to build, the 5 screens, mock data, what is out of scope.
3. `DESIGN.md` — colors, type, spacing, component specs, copy tone.

If a task conflicts with any of these files, stop and raise it before coding. Do not improvise against the docs.

## Mobile-first rules (non-negotiable)
- Design for a 360 px wide screen first. Add `md:` and `lg:` styles only after the mobile layout is done.
- On desktop, keep the booking flow in one centered column (max width 480 px). Do not redesign it as a wide layout yet.
- Touch targets are at least 44 px tall.
- One decision per screen. Show a clear progress indicator.
- Primary action is a full-width button fixed near the bottom of the screen.
- Check layouts at 360, 390, and 768 px.

## Barber availability (prototype rules)
- A barber is available by default. Never add an `isAvailable` boolean to mock data.
- Model unavailability as `offDays: ['2026-12-11']` — a list of ISO date strings.
- On the barber screen and the time slot screen, filter by the selected date.
- A barber with an active exception is **rendered but disabled**, with the label "Tidak masuk hari ini". Do not hide the card.
- "Siapa saja" must exclude unavailable barbers. If all barbers are unavailable on a date, show an empty state with a next step.
- Changing the date so the selected barber becomes unavailable must reset the barber choice with a clear message. Never switch barbers silently.
- Do not build an admin panel, audit log, undo, or notifications in the prototype. Those belong to later phases.

### Why not a toggle
A barber is available by default; unavailability is a dated exception.
An on/off switch causes two problems: an admin can flip it by mistake, and an
admin can forget to flip it back. Dated exceptions remove the second problem
entirely — when the range passes, the barber is available again with no action.
Mistaken changes are handled separately by owner-only permission, a required
reason, an impact preview, an undo window, an audit log, and soft delete.
Bookings already made are not fixed by disabling the card; they need
reassign / reschedule / cancel handling with distinct statuses.
Full spec lives in `PRD.md` section 9.

## Language
- All text shown to users is in **Indonesian**, simple and friendly, sentence case.
- Code, comments, file names, and variable names are in English.
- Prices use the format `Rp60.000`. Times use 24-hour format, e.g. `14.30`.

## UI copy rules
- Buttons say what happens: "Pilih barber", "Konfirmasi booking". Not "Submit" or "Next".
- Keep the same name for an action everywhere.
- Empty or error states explain what to do next.

## Code style
- Vue `<script setup>` with the Composition API.
- One page component per screen in `resources/js/Pages/Booking/`.
- Reusable pieces (service card, barber card, time slot button, step header) go in `resources/js/Components/`.
- Use Tailwind utility classes. Define the design tokens from `design.md` in `tailwind.config.js`, not as scattered hex values.

### Mock data shape
`resources/js/data/mock.js` exports three arrays. Keep the shapes stable so components do not need to change later.

```js
export const services = [
  { id: 'regular',   name: 'Regular',          description: 'Potong, cuci, hair tonic, styling',                                                       price: 60000,  duration: 30 },
  { id: 'exec',      name: 'Executive',        description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C',                           price: 110000, duration: 60 },
  { id: 'execmsk',   name: 'Executive Masker', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker',                   price: 150000, duration: 75 },
  { id: 'shavehead', name: 'Shaving Head',     description: 'Foam, shaving, handuk H/C',                                                               price: 100000, duration: 30 },
  { id: 'shave',     name: 'Shaving',          description: 'Foam, shaving, handuk H/C, scrub',                                                        price: 60000,  duration: 20 },
  { id: 'full',      name: 'Full service',     description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut',    price: 170000, duration: 90 },
]

export const barbers = [
  { id: 'any',  name: 'Siapa saja', specialty: null,       isAnyone: true,  offDays: [] },
  { id: 'bima', name: 'Bima',       specialty: 'Fade',     isAnyone: false, offDays: ['2026-12-11'] },
  { id: 'yoga', name: 'Yoga',       specialty: 'Classic',  isAnyone: false, offDays: [] },
  { id: 'rian', name: 'Rian',       specialty: 'Kids',     isAnyone: false, offDays: [] },
  { id: 'doni', name: 'Doni',       specialty: 'Undercut', isAnyone: false, offDays: [] },
]

export const timeSlots = [
  // Per barber, per date. Times as 24-hour strings like '14.30'.
  // Mark a few as unavailable to show the state.
  // { barberId: 'bima', date: '2026-12-12', time: '14.30', available: false }
]
```

- `price` is a number (e.g. `60000`), formatted as `Rp60.000` in the UI. Do not store the formatted string.
- `duration` is in minutes.
- `description` is one short sentence, sentence case, Indonesian.
- Never add an `isAvailable` boolean to a barber. Use `offDays`.

## Commit convention
Use Conventional Commits. Commits are part of the codebase, so write them in English. Keep the subject short (≤ 72 characters), imperative mood ("add", not "added"), and no trailing period.

Format:
```
type(scope): subject

optional body

optional footer
```

Types:
- `feat`     — a new user-visible feature (a screen, a component, a flow)
- `fix`      — a bug fix
- `docs`     — changes to `PRD.md`, `DESIGN.md`, `AGENTS.md`, README
- `style`    — formatting only, no logic change
- `refactor` — code change that neither fixes a bug nor adds a feature
- `chore`    — tooling, dependencies, config
- `test`     — adding or updating tests

Scopes (optional but preferred): `service`, `barber`, `time`, `details`, `confirm`, `layout`, `ui`, `mock`, `docs`.

Examples:
- `feat(service): add ServiceOption component with selected state`
- `feat(barber): disable barber card when offDays includes selected date`
- `fix(time): reset barber choice when date changes to an off day`
- `docs: align service descriptions across PRD and AGENTS`
- `chore: define design tokens in app.css for Tailwind v4`

Rules:
- One logical change per commit. Do not bundle unrelated edits.
- Commit only when the app runs. If you must commit work in progress, prefix the subject with `wip:` and finish it before moving on.
- Never commit `.env`, `vendor/`, `node_modules/`, or `public/build/`.
- Never amend or force-push a commit that has already been pushed.


## Don't
- Don't use localStorage-based fake backends or invent API calls.
- Don't add libraries without a clear reason.
- Don't add animations beyond those listed in `design.md`.
- Don't use stock "SaaS card" styling (identical rounded cards with soft grey shadows). Follow `design.md`.
- Don't model barber availability as an on/off toggle. Use dated exceptions (`offDays` in the prototype, a table later).
- Don't silently change a customer's chosen barber when the date changes.
- Don't commit directly to `main` for feature work. Use a short-lived branch (`feat/...`, `fix/...`, `docs/...`) and merge when the work runs.

## Definition of done (prototype)
- All 5 screens in `PRD.md` are reachable in order, with mock data.
- Looks correct on a phone-sized screen and still usable on desktop.
- Colors, fonts, and spacing match `design.md`.
