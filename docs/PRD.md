# hairflystudio - Booking System

## 1. Overview
hairflystudio is a barbershop that currently only has Instagram and a Linktree with contact info. There is no booking system. When it is busy, customers wait 30 minutes to 1 hour or more. New customers also do not know the barbers by name, and the barber they pick may be busy while another barber is free.

hairflystudio Booking is a simple mobile website where a customer chooses a service, a barber, and a time, and gets a booking code. It is opened from a link in the Instagram bio, so no app download is needed.

## 2. Goals of this prototype
- Let the owner **see and react to the look and flow** on a phone.
- Test the brown theme and the 5-step booking flow.
- This is NOT the final design and NOT a working system.

## 3. Users
| User | Account | Prototype scope |
|---|---|---|
| Customer | None. Identified by name + WhatsApp number | Yes |
| Admin / owner | Login | Not in prototype |
| Barber | Login | Not in prototype |

## 4. Key product decisions (already made)
- **Mobile web first.** Desktop comes later.
- **No customer login.** Customer enters name and WhatsApp number only.
- **No separate landing page.** The booking page is the front page, with a small header (name, opening hours, buttons to Maps and Instagram).
- **A package (service) must be chosen.** "Regular" is preselected so the customer can just continue. Every package has a price and a duration. The customer sees the price; duration is used by the system to calculate free slots.
- **Hair style is optional.** Shown as quick-pick chips plus a free-text note.
- **Payment:** booking is free, pay at the shop (cash or QRIS). Price is shown during booking. No online payment in this phase.
- **Barber choice:** pick a specific barber, or "Siapa saja" (anyone) to get the earliest slot.
- **Barber availability is not a toggle.** A barber is available by default. Unavailability is stored as a dated exception with a start and end time. When that time range passes, the barber is available again with no manual action.

## 5. Screens to build (customer flow)

### Screen 1 — Choose service (front page)
- Small header: logo/name "hairflystudio", opening hours, two buttons: Maps, Instagram.
- List of packages with name, short description, price, and approximate duration.
- "Regular" preselected.
- Bottom button: "Pilih barber".

### Screen 2 — Choose barber
- Card for each barber: photo placeholder, name, specialty (e.g. fade, classic, kids).
- First option: "Siapa saja" with the note "Jadwal paling cepat".
- Bottom button: "Pilih jam".

### Screen 3 — Choose date and time
- Horizontal date selector (next 7 days).
- Grid of time slots. States: available, selected, unavailable.
- If "Siapa saja" was chosen, show the combined free slots.
- Bottom button: "Isi data diri".

### Screen 4 — Your details
- Fields: name, WhatsApp number.
- Optional: hair style chips (Fade, Undercut, Klasik, Crop, Lainnya) and a notes field, labeled that it can be skipped.
- Summary strip: service, barber, date, time, price.
- Bottom button: "Konfirmasi booking".

### Screen 5 — Booking confirmed
- Booking code (e.g. `HF-4821`).
- Summary: service, barber, date, time, total price.
- Text: "Bayar di tempat (tunai atau QRIS)."
- Buttons: "Kirim ke WhatsApp", "Lihat atau ubah booking" (non-functional in prototype).

## 6. Mock data (placeholders — replace with real data later)
Services (price and duration are examples only):

| Package | Description | Price | Duration |
|---|---|---|---|
| Regular | Potong, cuci, hair tonic, styling | Rp60.000 | 30 min |
| Executive | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C | Rp110.000 | 60 min |
| Executive Masker | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker | Rp150.000 | 75 min |
| Shaving Head | Foam, shaving, handuk H/C | Rp100.000 | 30 min |
| Shaving | Foam, shaving, handuk H/C, scrub | Rp60.000 | 20 min |
| Full service | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut | Rp170.000 | 90 min |

Barbers: 4 placeholder barbers with first names, one specialty each, photo placeholders, and an `offDays` array of ISO date strings
(e.g. `['2026-12-11']`) to demonstrate the "not in today" state. Never use a boolean availability flag.
Opening hours: placeholder 07.00–22.00.
Some slots should be marked unavailable to show that state.

## 7. Out of scope for the prototype
- Database, real availability logic, double-booking prevention
- Admin and barber panels, login
- Payment (online or QRIS), refunds
- WhatsApp automation, OTP
- Manage/cancel booking page (button only)
- Reviews, loyalty, reports
- Desktop-specific layout

## 8. Later phases (for context only)
1. Real database and slot logic
2. Admin panel: daily schedule, walk-in input, status (booked, done, canceled, no-show)
3. "Selesai" button to record actual finish time
4. Customer history by WhatsApp number
5. Optional online payment

## 9. Barber availability (out of scope for prototype, decided now)

Recorded here so the prototype does not lock in the wrong model.

### 9.1 Data model (later phases)
- A barber is **available by default**. There is no `is_available` boolean anywhere.
- Unavailability is a dated exception:
  `barber_unavailability (id, barber_id, start_at, end_at, type, reason, created_by, created_at, deleted_at)`.
- `type`: `off | sick | alpha | break | other`.
- No scheduler or cron flips any status. Availability is answered by a query:
  "is there an exception covering this barber at this date and time?"
- Maximum exception length (e.g. 14 days) unless approved by the owner, to catch typos.

### 9.2 Customer-facing behaviour
- A barber with an active exception on the selected date is **shown but disabled**, not hidden. Label: "Tidak masuk hari ini". No brass border, no check mark, not in tab order.
- "Siapa saja" excludes unavailable barbers automatically.
- If every barber is unavailable on a date, show an empty state:
  "Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya."
- If the customer picks a barber, then changes the date to one where that barber is unavailable, do not silently switch the barber. Show:
  "Bima tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya." and reset the barber choice.

### 9.3 Admin-facing safeguards (later phases)
- Only the owner can mark a barber unavailable. A barber can only submit a request.
- Reason is required.
- Before saving, preview affected bookings ("Ada 3 booking terdampak"). If any exist, the admin must choose an action per booking (reassign / ask customer to rebook / cancel) **before** the exception is saved.
- Undo window (~10 seconds) after saving.
- Soft delete, plus a per-barber availability history page.
- `audit_log (id, actor_id, actor_role, action, target, old_value, new_value, reason, ip, user_agent, created_at)` records every change.
- Owner is notified on every availability change.

### 9.4 Handling bookings already made
- New bookings are prevented by the disabled card.
- Existing bookings must be handled: reassign to another free barber at the same time, ask the customer to rebook, or cancel with a clear message.
- Add booking statuses `needs_reschedule`, `reassigned`, `canceled_by_shop` so shop-side changes are distinguishable from customer cancellations.
- Notifications start manual (admin opens `wa.me` with a template), automated later.

### 9.5 Prototype scope
- None of 9.1–9.4 is built in the prototype.
- The prototype only uses `offDays` in `mock.js` to demonstrate the disabled card and the excluded "Siapa saja" slot.
