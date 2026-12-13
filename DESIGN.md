# Design Guidelines — hairflystudio Booking

## 1. Visual direction

Use a brown barbershop palette inspired by leather, dark wood, brass, and warm paper. The look should be calm, firm, and easy to read on a phone screen in a bright shop environment.

The primary visual element is the **barber card with a brass-accented selected state**. Other elements stay quieter so the main choice stays clear.

This design is still a prototype visual direction. Colors and typography may be evaluated after owner feedback.

**Light theme only.** Customer booking uses only the light theme (linen/paper). It does not follow the system dark mode. Secondary text always uses the `mutedText` token (`#706050`), not the shadcn tokens (`muted`, `muted-foreground`).

## 2. Color tokens

| Token | Hex | Usage |
|---|---|---|
| `espresso` | `#2A1A12` | Main text and header background |
| `walnut` | `#5B290C` | Primary button and active step |
| `leather` | `#82512F` | Secondary text accent and icons |
| `brass` | `#B88A44` | Selected state, highlight, and progress |
| `linen` | `#F6F0E8` | Page background |
| `sand` | `#E6D8C6` | Border, divider, and unavailable slot |
| `paper` | `#FFFBF5` | Card surface and input |
| `muted` | `#706050` | Secondary text on `sand` or `paper` |

Status colors, only if needed:
- Success: `#4F7A4A`
- Error: `#A23B2A`

Color rules:
- Text on `linen` or `paper` uses `espresso`.
- Text on `walnut` or `espresso` uses `paper`.
- Do not use pure black or pure white.
- Brass is only for selected state and progress, not decoration.
- Ensure at least WCAG AA contrast.
- Define tokens centrally using a mechanism appropriate to the installed Tailwind version. Do not assume the Tailwind v4 directive if the project still uses Tailwind v3.

## 3. Typography

- Heading: **Young Serif**, fallback `Georgia, serif`.
- Body and UI: **Google Sans Flex**, fallback `ui-sans-serif, system-ui, sans-serif`.
- Load Google Fonts with `display=swap`.
- Avoid CSS `@import` if fonts can be loaded through a stylesheet link in Blade.

| Role | Size / line height | Weight |
|---|---|---|
| Page title | 28 / 34 px | Young Serif 400 |
| Section title | 20 / 26 px | Young Serif 400 |
| Body | 16 / 24 px | Google Sans Flex 400 |
| Label and price | 15 / 20 px | Google Sans Flex 600 |
| Small note | 13 / 18 px | Google Sans Flex 400 |

Rules:
- Use sentence case.
- Do not use all-caps labels.
- Minimum 16 px input text size to avoid auto-zoom on iOS.

## 4. Spacing and shape

- Base unit: 4 px.
- Screen side padding: 20 px.
- Section gap: 24 px.
- List item gap: 12 px.
- Card radius: 12 px.
- Buttons are pill-shaped.
- Chips and time slots: 10 px radius.
- Photo avatar: fully round.
- Avoid shadow by default. Separate surfaces using a 1 px `sand` border.
- Maximum content width: 480 px.
- On wider screens, content is centered and page sides use the `linen` background.

## 5. Layout and navigation

Single-column, left-aligned layout.

```text
┌──────────────────────┐
│ hairflystudio   [icons] │  header (espresso)
│ Sen–Kam & Min: 07.00–22.00
│ Jumat: 13.00–22.00 · Sabtu: 07.00–18.00
├──────────────────────┤
│ Langkah 1 dari 4     │  progress (brass)
│ Pilih layanan        │
│                      │
│ ( ) Regular          │
│     Rp60.000 · 30 mnt│
│ ( ) Executive        │
│ ( ) Full service     │
│                      │
├──────────────────────┤
│ [   Pilih barber   ] │  fixed bottom action
└──────────────────────┘
```

- The flow has four input steps: service, barber, date/time, and personal details.
- The confirmation screen is the final result, not a fifth input step.
- The progress indicator uses four segments.
- The bottom action bar uses a `linen` background and a top `sand` border.
- The action bar respects device safe areas.
- Starting from the second screen, show the running total price in the bottom action bar.
- A back button must be available after the first screen.

## 6. Component specifications

### Step header

- Four-segment progress bar.
- Completed segments use brass.
- Show text such as `Langkah 2 dari 4`.
- Include a back button.

### Service and barber cards
- All cards share the same size (fixed height or min-height large enough for a 2–3 line description at 360 px width).
- Service name and barber name: font-semibold (600), espresso color.
- Caption (description, specialty, duration): caption size, muted color, normal weight.
- The selected state does not change card size. The 2 px appearance is made with `ring-1 ring-inset ring-brass` + `border-brass` while the border stays 1 px.
- Card content is vertically centered. Text must not be clipped.

### Service option

- Use full-width rows, not large stacked cards.
- Name and short description on the left.
- Price on the right, duration below the price.
- Selected state: 2 px brass border and a filled brass radio mark.
- Unselected state: 1 px sand border.
- Optional badge only for Regular:
  - Text `Rekomendasi`.
  - Google Sans Flex 13 px, weight 400.
  - Espresso text on a sand background.
  - 10 px radius.
  - Not interactive, not brass, and not a full pill.

### Barber card

- Round placeholder photo using initials on a leather background until real photos are available.
- Show name and specialty on one line.
- Selected state: 2 px brass border and a small brass check mark.
- `Siapa saja` comes first with a different icon and the note `Jadwal paling cepat`.

### Barber card: unavailable

- Still displayed, not hidden.
- Sand background and muted text.
- Placeholder avatar uses sand with muted initials.
- Show the note `Tidak masuk hari ini`.
- No brass border or check mark.
- Not clickable and not in keyboard tab order.
- Height and layout structure do not change between states.
- Minimum touch target height 44 px.
- Do not rely on color alone to convey status.

### Date selector

- Horizontal scroll containing day name and date.
- Selected state: walnut background and paper text.

### Time slot

- Use three columns at 360 px viewport.
- Available: paper background with sand border.
- Selected: walnut background and paper text.
- Unavailable: sand background, muted text, strikethrough, and not interactive.

### Input

- Height 48 px.
- Paper background and 1 px sand border.
- 2 px brass focus ring.
- Label above the field, not only a placeholder.

### WhatsApp number input
- Numeric keyboard (`inputmode="numeric"`, `autocomplete="tel"`).
- Digits only, starts with `08`, length 10–13 digits (strict limits).
- The 14th digit cannot be typed. Pasting more than 13 digits shows an error; it is not silently truncated.
- Displayed with a space every 4 digits (for example `0812 3456 7890`).
- Placeholder appears lighter gray than typed text.

### Primary button

- Pill shape, 52 px height, full width.
- Walnut background, paper text.
- Google Sans Flex 600, 16 px.
- Disabled: sand background and muted text.
- Pressed: darker color toward espresso.

### Secondary button

- Same size and shape as the primary button.
- Paper background, 1 px walnut border, walnut text.

### Confirmation screen

- Booking code uses Young Serif 32 px.
- Placed inside a paper box with a dashed leather border, resembling a receipt.
- Summary shown as label rows on the left and values on the right.
- Clearly distinguish that prototype data is demonstration data.

## 7. Motion

Use animation only when it helps explain a response to an action:
- Selected state change: 120 ms.
- Screen transition: short fade 160 ms.
- Do not add entrance animations.
- Do not add hover effects for touch layouts.
- Respect `prefers-reduced-motion`.

## 8. Accessibility

- Every interactive element has a visible keyboard focus.
- Selected state must not be distinguished by color alone; use border thickness plus check or radio mark.
- Touch targets minimum 44 × 44 px.
- Ensure text and background contrast meets WCAG AA.
- Disabled elements must not be activatable by mouse, keyboard, or touch.

## 9. Copy style

Use friendly, concise, clear Indonesian.

Examples:
- `Mau potong sama siapa?`
- `Pilih jam yang masih kosong`
- `Booking kamu sudah tercatat`
- Error: `Nomor WhatsApp belum benar. Cek lagi ya.`
- Unavailable barber: `Bima tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya.`
- No barber available: `Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.`
- Affected booking notice in a later phase: `Maaf barber [nama] tidak bisa hadir pada [tanggal] pukul [jam]. Booking kamu [kode]. Mau ganti jam, ganti barber, atau batalkan?`

## 10. Visual prohibitions

- Do not use gradients, glass effects, or decorative blobs.
- Do not use identical card grids with gray shadows.
- Do not use stock barber photos. Use placeholders until real photos are provided.
- Do not use number markers other than the progress step that indicates order.
- Do not use brass as a decorative or dominant fill color.

## 11. Required skills for visual changes

- Every visual or component change must refer to `DESIGN.md` and use the `ui-ux-pro-max` skill.
- UI results must pass the `anti-slop` filter.
- Modern web patterns follow `modern-web-guidance` where relevant.
- Do not ignore these rules even if the task looks simple.
