# hairflystudio - Booking System

## Direction
A brown barbershop look: leather, dark wood, brass, and warm paper. Quiet and confident, easy to read on a phone in a shop with bright light. The memorable element is the **barber card with a brass selected state**; everything else stays calm.

This is a test design. Colors and fonts may change after the owner reacts to it.

## Color tokens
| Token | Hex | Use |
|---|---|---|
| `espresso` | `#2A1A12` | Main text, header background |
| `walnut` | `#5B290C` | Primary buttons, active step |
| `leather` | `#82512F` | Secondary text accents, icons |
| `brass` | `#B88A44` | Selected state, highlights, progress |
| `linen` | `#F6F0E8` | Page background |
| `sand` | `#E6D8C6` | Borders, dividers, unavailable slots |
| `paper` | `#FFFBF5` | Card and input surfaces |
| `muted` | `#8C7A68` | Muted text on `sand` or `paper` |

Status colors (use only when needed):
- Success `#4F7A4A`
- Error `#A23B2A`

Rules:
- Text on `linen` or `paper` uses `espresso`. Text on `walnut` or `espresso` uses `paper`.
- Do not use pure black or pure white.
- Brass is for selection and progress only. Do not use it as a decorative fill.
- Keep contrast at WCAG AA or better.

## Typography
- Headings: **Young Serif** (fallback: Georgia, serif)
- Body and UI: **Figtree** (fallback: system-ui, sans-serif)
- Load from Google Fonts with `display=swap`.

| Role | Size / line height | Weight |
|---|---|---|
| Page title | 28 / 34 | Young Serif regular |
| Section title | 20 / 26 | Young Serif regular |
| Body | 16 / 24 | Figtree 400 |
| Label and price | 15 / 20 | Figtree 600 |
| Small note | 13 / 18 | Figtree 400 |

Rules: sentence case everywhere. No all-caps labels. Body text at least 16 px so iOS does not zoom on inputs.

## Spacing and shape
- Base unit 4 px. Screen side padding 20 px.
- Gap between sections 24 px, between list items 12 px.
- Radius: cards 12 px, **buttons fully rounded (pill shape, radius = half the button height)**, chips and time slots 10 px, photo avatars fully round.
- Shadows: none by default. Separate surfaces with a 1 px `sand` border instead.
- Max content width 480 px, centered on larger screens, with `linen` filling the sides.

## Layout
Single column, left aligned.

```
┌──────────────────────┐
│ hairflystudio        │  header (espresso)
│ Buka 07.00–22.00     │
│ [Maps] [Instagram]   │
├──────────────────────┤
│ Langkah 1 dari 4     │  progress (brass bar)
│ Pilih layanan        │
│                      │
│ ( ) Regular          │
│     Rp60.000 · 30 mnt│
│ ( ) Executive        │
│ ( ) Full service     │
│                      │
├──────────────────────┤
│ [   Pilih barber   ] │  fixed bottom button
└──────────────────────┘
```

- The bottom action bar is fixed, has the `linen` background with a top `sand` border, and respects the phone safe area.
- Show the running total price in the bottom bar from screen 2 onward.

## Components

**Step header:** progress bar (4 segments, brass for done) plus the text "Langkah 2 dari 4". Add a back arrow button.

**Service option:** a full-width row, not a card stack. Name and short description on the left, price on the right, duration under the price. Selected state: 2 px `brass` border and a filled brass radio mark. Unselected: 1 px `sand` border.

**Barber card:**
- Round photo placeholder (use initials on `leather` until real photos exist), name, one-line specialty.
- Selected state: 2 px `brass` border and a small brass check mark.
- "Siapa saja" is the first card, with a different icon and the note "Jadwal paling cepat".

**Barber card — unavailable state:**
- Shown, not hidden. Background `sand`, text muted, avatar placeholder in `sand` with muted initials.
- Small note under the name: "Tidak masuk hari ini".
- No `brass` border, no check mark, not tappable, not in tab order.
- Layout must not shift between states; the card keeps its 44 px minimum touch height.
- Never rely on color alone: the state is also carried by the text note.

**Date selector:** horizontal scroll of day pills (day name + date). Selected pill: `walnut` background, `paper` text.

**Time slot button:** 3 columns on 360 px. Available: `paper` with `sand` border. Selected: `walnut` background, `paper` text. Unavailable: `sand` background, muted text, strikethrough, not tappable.

**Inputs:** 48 px tall, `paper` background, 1 px `sand` border, 2 px `brass` focus ring. Labels sit above the field, never as placeholder only.

**Style chips (optional):** pill buttons that toggle. Selected uses `walnut`. Label the whole group "Model potongan (boleh dilewati)".

**Primary button:** pill shape (radius 26), full width, 52 px tall, `walnut` background, `paper` text, Figtree 600 at 16 px. Disabled: `sand` background, muted text. Pressed: darken to `espresso`.

**Secondary button:** same size and pill shape, `paper` background, 1 px `walnut` border, `walnut` text.

**Confirmation screen:** booking code in Young Serif 32 px inside a `paper` box with a dashed `leather` border, like a receipt. Summary rows below with label left and value right.

## Motion
- Only motion that answers a tap: selected-state change (120 ms), screen change (a short 160 ms fade).
- No entrance animations, no hover effects on touch layouts.
- Respect `prefers-reduced-motion`.

## Accessibility
- Visible keyboard focus on every interactive element.
- Selected states must not rely on color alone (use border thickness and a check or radio mark).
- Minimum touch target 44 × 44 px.

## Copy tone
Friendly, short, and plain Indonesian. Examples:
- "Mau potong sama siapa?"
- "Pilih jam yang masih kosong"
- "Booking kamu sudah tercatat"
- Error: "Nomor WhatsApp belum benar. Cek lagi ya."
- Barber unavailable: "Bima tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya."
- No barbers available on a date: "Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya."
- Affected booking notice (later phase): "Maaf barber [nama] tidak bisa hadir pada [tanggal] pukul [jam]. Booking kamu [kode]. Mau ganti jam, ganti barber, atau batalkan?"

## Don't
- No gradients, glass effects, or decorative blobs.
- No identical grey-shadow card grids.
- No stock photos of barbers. Use placeholders until real photos are provided.
- No numbered markers except the progress steps, which are a real sequence.
