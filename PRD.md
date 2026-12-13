# Product Requirements Document — hairflystudio Booking

## 1. Overview

hairflystudio currently uses Instagram and Linktree to display contact information, but has no booking system. When the barbershop is busy, customers may wait around 30 minutes to 1 hour or more. New customers may not recognize barbers by name, while their preferred barber may be busy when another barber is available.

hairflystudio Booking is a mobile website that lets customers choose a service, barber, date, and time, then receive a booking code. The website is opened through a link in the Instagram bio, so customers do not need to install an app.

The product is intended for a single barbershop and is not a SaaS platform.

## 2. Prototype purpose

The prototype aims to:
- Show the booking look and flow to the owner on a mobile device.
- Test the brown-toned visual direction.
- Test the customer booking flow from service selection to confirmation.

The prototype is **not** a production booking system and does not process transactions or store real bookings.

## 3. Users and scope

| User | Account | Prototype |
|---|---|---|
| Customer | No account needed; fills in name and WhatsApp number | Included |
| Admin / owner | Login | Not included |
| Barber | Login | Not included |

No customer registration or login.

## 4. Product decisions

The following decisions are the reference during implementation unless changed through document revision:

- **Mobile web first.** Desktop remains usable, but is not the initial design focus.
- **No customer login.** Customer identity uses name and WhatsApp number.
- **No separate landing page.** The booking page is the main page, with a small header containing the name, operating hours, and Maps and Instagram links.
- **Service selection is required.** Regular is the initial selection so customers can proceed quickly.
- **Service price and duration.** Price is shown to customers. Duration is used by the production system to calculate slots.
- **Payment.** Booking requires no payment on the website. Payment is made on site using cash or QRIS. No online payment is in the initial scope.
- **Barber selection.** `Siapa saja` is the default choice on the Select barber screen so customers can proceed quickly. Customers may also choose a specific barber to get the earliest schedule.
- **Barber availability.** Barbers are available by default. Absences are recorded as exceptions by date and time range, not as a permanent status toggle.
- **WhatsApp number.** Digits only, starts with `08`, length 10–13 digits (strict lower and upper limits). Fewer than 10 digits: error "Nomor terlalu pendek. Minimal 10 angka ya." More than 13 digits: the 14th digit cannot be typed; if pasted with more than 13 digits, show error "Nomor terlalu panjang. Maksimal 13 angka ya." (not silently truncated). Wrong prefix or invalid characters: error "Nomor WhatsApp belum benar. Cek lagi ya." Displayed with a space every 4 digits (for example `0812 3456 7890`). Uses a numeric keyboard on mobile devices.
- **Service and barber cards.** All cards share the same size. Service name and barber name use semibold font. The selected state does not change card size; the selected appearance uses an inset ring (`ring-1 ring-inset ring-brass`) with the border staying 1 px.

## 5. Customer booking flow

The flow consists of four input steps and one confirmation result screen. Thus there are five screens, but the progress indicator counts only the four steps before confirmation.

### Screen 1 — Select service

- Small header: `hairflystudio` name/logo, operating hours, Maps button, and Instagram.
- Service list with name, short description, price, and estimated duration.
- `Regular` selected by default.
- Bottom button: `Pilih barber`.

### Screen 2 — Select barber

- `Siapa saja` is the default choice with the note `Jadwal paling cepat`.
- Show each barber using a placeholder photo, name, and specialty.
- Unavailable barbers are still shown in a disabled state.
- Bottom button: `Pilih jam`.

### Screen 3 — Select date and time

- Horizontal date picker for the next seven days.
- Show time slots with available, selected, and unavailable states.
- If the customer selects `Siapa saja`, show the combined slots of available barbers.
- Bottom button: `Isi data diri`.

### Screen 4 — Personal details

- Name input.
- WhatsApp number input (numeric keyboard, digits only, starts with `08`, strict 10–13 digit length, displayed with a space every 4 digits, errors when too short/long/wrong prefix).
- Summary of service, barber, date, time, and price.
- Bottom button: `Konfirmasi booking`.
- Small caption below the form: `Model potongan bisa kamu sampaikan langsung ke barber ya.`

### Screen 5 — Booking confirmed

- Show an example booking code, such as `HF-4821`.
- Show a summary of service, barber, date, time, and total price.
- Show the note `Bayar di tempat (tunai atau QRIS).`
- The `Kirim ke WhatsApp` and `Lihat atau ubah booking` buttons are demonstration elements only in the prototype and do not run real integrations or booking management.

## 6. Prototype sample data

The prices and durations below are sample data and must be confirmed by the owner before use in the production system.

| Service | Description | Price | Duration |
|---|---|---:|---:|
| Regular | Potong, cuci, hair tonic, styling | Rp60.000 | 30 minutes |
| Executive | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C | Rp110.000 | 60 minutes |
| Executive Masker | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker | Rp150.000 | 75 minutes |
| Shaving Head | Foam, shaving, handuk H/C | Rp100.000 | 30 minutes |
| Shaving | Foam, shaving, handuk H/C, scrub | Rp60.000 | 20 minutes |
| Full service | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut | Rp170.000 | 90 minutes |

Barber data:
- Use four placeholder barbers with a first name and one specialty.
- Use placeholder photos until real photos are available.
- Prototype data uses `offDays`, an array of ISO dates in `YYYY-MM-DD` format.
- Example operating hours: Sen–Kam and Min 07.00–22.00, Jum 13.00–22.00, Sab 07.00–18.00.
- Some slots may be marked unavailable to demonstrate the UI state.

Mock data shape and implementation examples are defined in `AGENTS.md`.

## 7. Out of prototype scope

The following must not be built during the prototype phase:
- Database and migrations.
- Slot availability logic connected to a database.
- Backend double-booking prevention.
- Admin panel and barber panel.
- Login and authentication.
- Online payment or QRIS payment processing.
- Refunds.
- WhatsApp automation and OTP.
- Truly functional booking management or cancellation pages.
- Reviews, loyalty, and reports.
- Desktop-specific layout.

## 8. Implementation roadmap

Phase order, dependencies, and completion criteria are described in `ROADMAP.md`. Summary of development direction after the prototype:

1. Complete and get approval for the customer prototype.
2. Build the database and booking/slot logic.
3. Build authentication and the admin panel for operations.
4. Add booking status management and actual end-time recording.
5. Add customer history based on WhatsApp number.
6. Evaluate online payment integration as an optional feature.

Do not assume all following-phase features are automatically approved for implementation. Check decisions and criteria in `ROADMAP.md` before starting each phase.

## 9. Barber availability rules

This section defines the model that the prototype must preserve so later implementation is not locked into an incorrect data model.

### 9.1 Production data model (not built in the prototype)

- Barbers are available by default.
- Do not store `is_available` as a permanent boolean status.
- Absences are recorded as time-based exceptions.
- Conceptual table shape:

```text
barber_unavailability (
  id,
  barber_id,
  start_at,
  end_at,
  type,
  reason,
  created_by,
  created_at,
  deleted_at
)
```

- `type`: `off | sick | alpha | break | other`.
- Availability is answered through a query: is there an exception covering this barber at the requested date and time?
- No scheduler or cron is needed to flip availability status after the time range ends.
- A maximum exception duration, for example 14 days, is needed so input errors can be detected. Exceptions require owner approval.

### 9.2 Customer behavior

- A barber with an active exception on the selected date is still shown, but disabled.
- Prototype label: `Tidak masuk hari ini`.
- Disabled barbers have no brass border, check mark, or keyboard interaction.
- `Siapa saja` excludes unavailable barbers.
- If all barbers are unavailable, show: `Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.`
- If a customer selects a specific barber then changes the date to one when that barber is unavailable, do not silently switch the barber. Show a message explaining the problem and ask the customer to choose another barber or date. The invalid barber selection must be reset after the message is shown.

### 9.3 Admin panel safeguards (later phase)

- Only the owner may set barber absences.
- Barbers may only submit requests.
- A reason is required.
- Before saving, show affected bookings, for example `Ada 3 booking terdampak`.
- If there are affected bookings, the admin must choose an action for each booking before the exception is saved: reassign barber, ask the customer to rebook, or cancel.
- Provide an undo window of about 10 seconds after saving.
- Use soft delete and a per-barber availability history page.
- Record changes in the audit log:

```text
audit_log (
  id,
  actor_id,
  actor_role,
  action,
  target,
  old_value,
  new_value,
  reason,
  ip,
  user_agent,
  created_at
)
```

- The owner receives a notification for every availability change.

### 9.4 Handling existing bookings

- New bookings must be prevented for barbers who are unavailable.
- Existing bookings must be handled with one of these actions: reassign to another barber at the same time, ask the customer to rebook, or cancel with a clear message.
- Proposed statuses to distinguish shop-side changes:
  - `needs_reschedule`
  - `reassigned`
  - `canceled_by_shop`
- In the early stage, notification may be done manually by opening `wa.me` with a message template. Automation can be evaluated later.

### 9.5 Prototype limits

None of the features in sections 9.1–9.4 are built in the prototype. The prototype only uses `offDays` in `mock.js` to demonstrate disabled barbers and the exclusion of unavailable barbers from the `Siapa saja` choice.

## 10. Questions still to be confirmed

The following are not yet finalized and must not be filled in with assumptions without confirmation:
- Final price and duration of each service.
- Barber list, specialties, and real photos.
- Actual store operating hours and holidays.
- Buffer rules between bookings, if needed.
- Advance booking limits and booking cancellation/change rules.
- Whether online payment is truly needed after the base system is running.
