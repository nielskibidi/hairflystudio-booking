# Agents — hairflystudio Booking

## 1. Project identity

hairflystudio Booking is a mobile-first booking website for a single barbershop, hairflystudio. Customers choose a service, barber, date, and time, then fill in their personal details without creating a customer account.

- The product is single-tenant, not SaaS.
- Interface language: Indonesian.
- Code, comments, file names, and variable names: English.
- Prices are displayed in the format `Rp60.000`.
- Times use the 24-hour format, for example `14.30`.

## 2. Current development phase

**Active phase: Phase 2 — Backend and database foundation (in progress).**

The customer booking prototype (Phase 1) is complete. Phase 2 builds the data schema and Laravel foundation without a booking engine, admin panel, or Phase 3+ features.

Follow the status and task order in `ROADMAP.md`. Do not start the next phase just because the work looks easy.

During the prototype phase:
- Build the five customer flow screens per `PRD.md`.
- Use hardcoded mock data from `resources/js/data/mock.js`.
- Focus on presentation, flow, and the local interaction validation needed for demonstration.
- Do not add a database, migrations, authentication, a real booking backend, an admin panel, or a barber panel.
- Do not add online payments, OTP, or WhatsApp automation.
- Buttons without backend functionality must be marked and must not give the impression that a real transaction has occurred.
- Keep the code simple and easy to replace when production implementation begins.

## 3. Reference documents

Before working on a task, read the following documents:

1. `AGENTS.md`: working rules and constraints for the AI Agent.
2. `PRD.md`: product requirements, product decisions, screens, sample data, and scope.
3. `DESIGN.md`: visual system, components, accessibility, and copy style.
4. `ROADMAP.md`: development phases, implementation order, dependencies, and completion criteria.

Use each document for its purpose. If there is a conflict:
- Do not silently pick one.
- Explain the conflicting parts and their impact.
- Propose document changes before changing implementation.
- After a decision is approved, update all related documents so they stay consistent.

`ROADMAP.md` determines phase order, but does not replace the requirement details in `PRD.md` or the visual rules in `DESIGN.md`.

## Required skills (must be used)

The following skills are installed in `.agents/skills/` and MUST be loaded before working on a matching task. If a relevant skill is not used, the task is considered incomplete.

### A. Skill → task type mapping

- `ui-ux-pro-max` (`.agents/skills/ui-ux-pro-max`) MUST be used when:
  - designing or changing layout, UI components, booking pages, action bars, cards, forms, spacing, typography, color tokens, visual states, mobile layout, or design systems;
  - creating or revising `DESIGN.md`;
  - a request mentions "design", "UI", "UX", "appearance", "components", or "layout".

- `anti-slop` (`.agents/skills/anti-slop` and its sub-skills) MUST be used when:
  - producing or revising UI, UI copy (Indonesian), button text, empty states, error messages, headings, or descriptions visible to users;
  - reviewing UI/copy so it is not generic, hype, AI-slop, or generic SaaS patterns;
  - a request produces text or UI that customers will see.

- `modern-web-guidance` (`.agents/skills/modern-web-guidance`) MUST be used when:
  - writing or refactoring modern CSS / Tailwind / layout;
  - using browser APIs, native forms, dialog, popover, view transitions, accessibility patterns, performance, or modern web platform features;
  - there is a risk the agent uses legacy patterns (heavy polyfills, excessive JavaScript, old patterns).

### B. Execution rules

1. Before starting a task that matches the mapping above, the agent MUST load / activate the relevant skill first.
2. If more than one skill is relevant, use all relevant ones (example: UI + copy → `ui-ux-pro-max` + `anti-slop`).
3. Do not skip a skill just because "the task looks simple".
4. After finishing, the agent must state which skills were used in the work summary.
5. If a relevant skill is unavailable or fails to load, the agent must stop and report, not continue without the skill.

### C. Prohibitions

- Do not produce UI or copy that violates `anti-slop` (generic, hype, excessive emoji, AI slop patterns).
- Do not ignore `DESIGN.md` + `ui-ux-pro-max` when working on visuals.
- Do not use legacy web patterns if `modern-web-guidance` provides a suitable modern solution for the stack (Laravel + Vue + Inertia + Tailwind).

### D. Integration

This section aligns with the mobile-first rules, the generic SaaS card prohibition, the Indonesian UI copy rules, and the Definition of Done. Do not remove the old rules; strengthen them with skills.

## 4. Project technology

Set stack:
- Laravel 12
- Vue 3 with Composition API
- Inertia.js
- Tailwind CSS
- Vite
- TypeScript per the project configuration already in place

Do not change the major version of a framework or add libraries without a clear technical reason. Before changing configuration, check `package.json`, lockfile, and the actual project configuration.

**Tailwind compatibility note:** the initial document mentions the `@theme` directive, which is a Tailwind CSS v4 pattern, while the repository configuration that was previously inspected indicates Tailwind CSS v3. Do not assume the version. Verify the dependency and actual configuration first. Use a token configuration method appropriate to the version actually installed; do not perform a major upgrade just to follow documentation examples.

Prototype data lives in `resources/js/data/mock.js`. The MySQL database is introduced in the backend phase per `ROADMAP.md`.

## 5. Mobile-first rules

- Design first for a 360 px screen width.
- Once the mobile layout is complete, make sure the display stays comfortable at 390 px and 768 px.
- On desktop, keep the flow in a single column with a maximum width of 480 px and centered position.
- Touch targets minimum 44 × 44 px.
- One screen focuses on one main decision.
- The main action button sits at the bottom of the screen and must not cover content.
- Pay attention to mobile safe areas.
- Do not build a wide desktop layout before an approved need exists.

## 6. Barber availability rules for the prototype

- Barbers are considered available by default.
- Do not add a boolean `isAvailable` property to barber data.
- Use `offDays` as an array of ISO dates `YYYY-MM-DD` to demonstrate dates a barber is off.
- `Siapa saja` is the default choice on the Select barber screen.
- Barbers who are off are still displayed, but disabled, with the label `Tidak masuk hari ini`.
- The `Siapa saja` option must not select an unavailable barber.
- If all barbers are unavailable on that date, show an empty state with guidance to choose another date.
- If the date changes and the selected barber becomes unavailable, do not silently switch the barber. Ask the customer to choose another barber or date and show an explanation.
- Do not build an availability settings panel, audit log, undo, or notifications in the prototype phase.

The `offDays` model is for the prototype only. The production exception model based on time ranges and operational rules is described in `PRD.md`.

## 7. Language and UI copy

- All text visible to customers uses simple, friendly, concise Indonesian.
- Use sentence case, not all-caps labels.
- Buttons describe the action, for example `Pilih barber` and `Konfirmasi booking`.
- Use the same term for the same action across all screens.
- Error messages and empty states must explain the problem and the next step.
- Do not use `Submit` or `Next` in the customer UI.

## 8. Code structure and style

- Use Vue `<script setup>` and the Composition API.
- One page component per screen in `resources/js/pages/Booking/`.
- Reusable components such as service option, barber card, time slot, and step header are placed in `resources/js/components/`.
- Store mock data in `resources/js/data/mock.js`.
- Follow the structure, aliases, and import patterns already used by the repository.
- Avoid duplicating data and logic across screens.
- Do not create fake APIs or backends based on `localStorage`.
- Do not add dependencies without a justifiable need.
- Do not spread raw color values; use design tokens from `DESIGN.md` through the configuration appropriate to the installed Tailwind version.

### Mock data shape

`resources/js/data/mock.js` provides three stable arrays:

```js
export const services = [
  { id: 'regular', name: 'Regular', description: 'Potong, cuci, hair tonic, styling', price: 60000, duration: 30 },
  { id: 'exec', name: 'Executive', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C', price: 110000, duration: 60 },
  { id: 'execmsk', name: 'Executive Masker', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker', price: 150000, duration: 75 },
  { id: 'shavehead', name: 'Shaving Head', description: 'Foam, shaving, handuk H/C', price: 100000, duration: 30 },
  { id: 'shave', name: 'Shaving', description: 'Foam, shaving, handuk H/C, scrub', price: 60000, duration: 20 },
  { id: 'full', name: 'Full service', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut', price: 170000, duration: 90 },
]

export const barbers = [
  { id: 'any', name: 'Siapa saja', specialty: null, isAnyone: true, offDays: [] },
  { id: 'bima', name: 'Bima', specialty: 'Fade', isAnyone: false, offDays: ['2026-12-11'] },
  { id: 'yoga', name: 'Yoga', specialty: 'Classic', isAnyone: false, offDays: [] },
  { id: 'rian', name: 'Rian', specialty: 'Kids', isAnyone: false, offDays: [] },
  { id: 'doni', name: 'Doni', specialty: 'Undercut', isAnyone: false, offDays: [] },
]

export const timeSlots = [
  // Example: { barberId: 'bima', date: '2026-12-12', time: '14.30', available: false }
]
```

Data rules:
- `price` is a number, not a formatted string.
- `duration` in minutes.
- `description` is short and in Indonesian.
- `badge` is optional. Only the Regular service has the badge `Rekomendasi`.
- Do not change the data shape without checking all components that use it.

## 9. Changes and Git

Use Conventional Commits. Commit messages are written in English, short (max 72 characters), in imperative form, and without a trailing period.

Format:
```text
type(scope): subject

optional body

optional footer
```

Commit types:
- `feat`: new user-visible feature.
- `fix`: bug fix.
- `docs`: documentation change.
- `style`: formatting change without logic change.
- `refactor`: code structure change without feature or behavior change.
- `chore`: tooling, dependency, or configuration.
- `test`: test addition or change.

Examples:
```text
feat(service): add service selection state
feat(barber): disable unavailable barber cards
fix(time): reset invalid barber selection after date change
docs: align booking prototype documentation
```

Git rules:
- One commit for one logical change.
- Use short branches such as `feat/...`, `fix/...`, or `docs/...`.
- Do not work on features directly in `main`.
- Do not commit `.env`, `vendor/`, `node_modules/`, or `public/build/`.
- Do not amend or force-push already pushed commits.
- Make sure the application or relevant checks pass before committing. If work must be saved temporarily, use the `wip:` prefix and finish before continuing.

### Mandatory commit rules (AI Agent)

1. Setiap tugas yang mengubah file harus diakhiri dengan blok "Commit message" sebagai bagian terakhir dari jawaban. Tanpa blok ini, tugas dianggap tidak selesai.
2. Satu tugas = SATU commit message saja. Meskipun tugas menghasilkan perubahan di banyak file atau mencakup beberapa aspek (misalnya kode + test + docs), agent harus memilih HANYA SATU commit message yang mewakili perubahan paling berpengaruh atau paling menonjol dari keseluruhan tugas tersebut.
3. Prioritas pemilihan commit message tunggal: feat > fix > refactor > test > docs > style > chore. Jika ada perubahan fitur baru, gunakan `feat` meskipun ada test dan docs yang ikut berubah. Jangan pernah merekomendasikan lebih dari satu commit message dalam satu tugas.
4. Tugas yang hanya membaca atau menganalisis tidak memerlukan commit message.
5. Commit message ditulis setelah build, lint, dan format checks pass. Jika ada yang gagal, laporkan dan perbaiki terlebih dahulu.
6. Format: `type(scope): subject`, bahasa Inggris, imperative, maks. 72 karakter, tanpa titik di akhir.
7. Agent hanya menulis rekomendasi commit message. Agent TIDAK menjalankan `git commit`, `git add`, `git push`, atau operasi git apa pun kecuali diminta secara eksplisit oleh user.
8. Sebelum merekomendasikan commit message, agent WAJIB mengecek commit history terbaru (minimal 10 commit terakhir) untuk memastikan subject yang direkomendasikan belum pernah digunakan. Jika subject yang mirip sudah ada, agent harus membuat subject yang lebih spesifik yang membedakan perubahan saat ini dari commit sebelumnya. Contoh: jika `feat(booking): add slot availability service and controller` sudah ada, gunakan `feat(booking): implement slot calculation with barber exceptions and overlap prevention` atau subject lain yang unik dan deskriptif.

## 10. Prohibitions

- Do not build features outside the active phase without approval.
- Do not create a database, migration, authentication, admin panel, or barber panel during the prototype phase.
- Do not create a fake backend with `localStorage`.
- Do not invent endpoints or APIs that do not exist.
- Do not add animations outside `DESIGN.md`.
- Do not use generic SaaS visual card patterns made of uniform card collections with gray shadows.
- Do not use stock barber photos. Use placeholders until real photos are available.
- Do not use a boolean toggle for barber availability status.
- Do not silently replace the customer's barber selection.

## 11. Definition of Done for the prototype phase

The prototype is considered complete when:
- The five customer flow screens in `PRD.md` can be reached in the correct order.
- The flow can be demonstrated using mock data.
- Service, barber, date, and time selections are reflected correctly in the summary.
- Available, selected, and unavailable states are displayed clearly.
- No backend features or panels exist outside prototype scope.
- The display has been checked at 360 px, 390 px, and 768 px widths.
- Colors, typography, spacing, accessibility, and copy follow `DESIGN.md`.
- Build and checks available in the repository succeed.`# Agents — hairflystudio Booking

## 1. Project identity

hairflystudio Booking is a mobile-first booking website for a single barbershop, hairflystudio. Customers choose a service, barber, date, and time, then fill in their personal details without creating a customer account.

- The product is single-tenant, not SaaS.
- Interface language: Indonesian.
- Code, comments, file names, and variable names: English.
- Prices are displayed in the format `Rp60.000`.
- Times use the 24-hour format, for example `14.30`.

## 2. Current development phase

**Active phase: Phase 2 — Backend and database foundation (in progress).**

The customer booking prototype (Phase 1) is complete. Phase 2 builds the data schema and Laravel foundation without a booking engine, admin panel, or Phase 3+ features.

Follow the status and task order in `ROADMAP.md`. Do not start the next phase just because the work looks easy.

During the prototype phase:
- Build the five customer flow screens per `PRD.md`.
- Use hardcoded mock data from `resources/js/data/mock.js`.
- Focus on presentation, flow, and the local interaction validation needed for demonstration.
- Do not add a database, migrations, authentication, a real booking backend, an admin panel, or a barber panel.
- Do not add online payments, OTP, or WhatsApp automation.
- Buttons without backend functionality must be marked and must not give the impression that a real transaction has occurred.
- Keep the code simple and easy to replace when production implementation begins.

## 3. Reference documents

Before working on a task, read the following documents:

1. `AGENTS.md`: working rules and constraints for the AI Agent.
2. `PRD.md`: product requirements, product decisions, screens, sample data, and scope.
3. `DESIGN.md`: visual system, components, accessibility, and copy style.
4. `ROADMAP.md`: development phases, implementation order, dependencies, and completion criteria.

Use each document for its purpose. If there is a conflict:
- Do not silently pick one.
- Explain the conflicting parts and their impact.
- Propose document changes before changing implementation.
- After a decision is approved, update all related documents so they stay consistent.

`ROADMAP.md` determines phase order, but does not replace the requirement details in `PRD.md` or the visual rules in `DESIGN.md`.

## Required skills (must be used)

The following skills are installed in `.agents/skills/` and MUST be loaded before working on a matching task. If a relevant skill is not used, the task is considered incomplete.

### A. Skill → task type mapping

- `ui-ux-pro-max` (`.agents/skills/ui-ux-pro-max`) MUST be used when:
  - designing or changing layout, UI components, booking pages, action bars, cards, forms, spacing, typography, color tokens, visual states, mobile layout, or design systems;
  - creating or revising `DESIGN.md`;
  - a request mentions "design", "UI", "UX", "appearance", "components", or "layout".

- `anti-slop` (`.agents/skills/anti-slop` and its sub-skills) MUST be used when:
  - producing or revising UI, UI copy (Indonesian), button text, empty states, error messages, headings, or descriptions visible to users;
  - reviewing UI/copy so it is not generic, hype, AI-slop, or generic SaaS patterns;
  - a request produces text or UI that customers will see.

- `modern-web-guidance` (`.agents/skills/modern-web-guidance`) MUST be used when:
  - writing or refactoring modern CSS / Tailwind / layout;
  - using browser APIs, native forms, dialog, popover, view transitions, accessibility patterns, performance, or modern web platform features;
  - there is a risk the agent uses legacy patterns (heavy polyfills, excessive JavaScript, old patterns).

### B. Execution rules

1. Before starting a task that matches the mapping above, the agent MUST load / activate the relevant skill first.
2. If more than one skill is relevant, use all relevant ones (example: UI + copy → `ui-ux-pro-max` + `anti-slop`).
3. Do not skip a skill just because "the task looks simple".
4. After finishing, the agent must state which skills were used in the work summary.
5. If a relevant skill is unavailable or fails to load, the agent must stop and report, not continue without the skill.

### C. Prohibitions

- Do not produce UI or copy that violates `anti-slop` (generic, hype, excessive emoji, AI slop patterns).
- Do not ignore `DESIGN.md` + `ui-ux-pro-max` when working on visuals.
- Do not use legacy web patterns if `modern-web-guidance` provides a suitable modern solution for the stack (Laravel + Vue + Inertia + Tailwind).

### D. Integration

This section aligns with the mobile-first rules, the generic SaaS card prohibition, the Indonesian UI copy rules, and the Definition of Done. Do not remove the old rules; strengthen them with skills.

## 4. Project technology

Set stack:
- Laravel 12
- Vue 3 with Composition API
- Inertia.js
- Tailwind CSS
- Vite
- TypeScript per the project configuration already in place

Do not change the major version of a framework or add libraries without a clear technical reason. Before changing configuration, check `package.json`, lockfile, and the actual project configuration.

**Tailwind compatibility note:** the initial document mentions the `@theme` directive, which is a Tailwind CSS v4 pattern, while the repository configuration that was previously inspected indicates Tailwind CSS v3. Do not assume the version. Verify the dependency and actual configuration first. Use a token configuration method appropriate to the version actually installed; do not perform a major upgrade just to follow documentation examples.

Prototype data lives in `resources/js/data/mock.js`. The MySQL database is introduced in the backend phase per `ROADMAP.md`.

## 5. Mobile-first rules

- Design first for a 360 px screen width.
- Once the mobile layout is complete, make sure the display stays comfortable at 390 px and 768 px.
- On desktop, keep the flow in a single column with a maximum width of 480 px and centered position.
- Touch targets minimum 44 × 44 px.
- One screen focuses on one main decision.
- The main action button sits at the bottom of the screen and must not cover content.
- Pay attention to mobile safe areas.
- Do not build a wide desktop layout before an approved need exists.

## 6. Barber availability rules for the prototype

- Barbers are considered available by default.
- Do not add a boolean `isAvailable` property to barber data.
- Use `offDays` as an array of ISO dates `YYYY-MM-DD` to demonstrate dates a barber is off.
- `Siapa saja` is the default choice on the Select barber screen.
- Barbers who are off are still displayed, but disabled, with the label `Tidak masuk hari ini`.
- The `Siapa saja` option must not select an unavailable barber.
- If all barbers are unavailable on that date, show an empty state with guidance to choose another date.
- If the date changes and the selected barber becomes unavailable, do not silently switch the barber. Ask the customer to choose another barber or date and show an explanation.
- Do not build an availability settings panel, audit log, undo, or notifications in the prototype phase.

The `offDays` model is for the prototype only. The production exception model based on time ranges and operational rules is described in `PRD.md`.

## 7. Language and UI copy

- All text visible to customers uses simple, friendly, concise Indonesian.
- Use sentence case, not all-caps labels.
- Buttons describe the action, for example `Pilih barber` and `Konfirmasi booking`.
- Use the same term for the same action across all screens.
- Error messages and empty states must explain the problem and the next step.
- Do not use `Submit` or `Next` in the customer UI.

## 8. Code structure and style

- Use Vue `<script setup>` and the Composition API.
- One page component per screen in `resources/js/pages/Booking/`.
- Reusable components such as service option, barber card, time slot, and step header are placed in `resources/js/components/`.
- Store mock data in `resources/js/data/mock.js`.
- Follow the structure, aliases, and import patterns already used by the repository.
- Avoid duplicating data and logic across screens.
- Do not create fake APIs or backends based on `localStorage`.
- Do not add dependencies without a justifiable need.
- Do not spread raw color values; use design tokens from `DESIGN.md` through the configuration appropriate to the installed Tailwind version.

### Mock data shape

`resources/js/data/mock.js` provides three stable arrays:

```js
export const services = [
  { id: 'regular', name: 'Regular', description: 'Potong, cuci, hair tonic, styling', price: 60000, duration: 30 },
  { id: 'exec', name: 'Executive', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C', price: 110000, duration: 60 },
  { id: 'execmsk', name: 'Executive Masker', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker', price: 150000, duration: 75 },
  { id: 'shavehead', name: 'Shaving Head', description: 'Foam, shaving, handuk H/C', price: 100000, duration: 30 },
  { id: 'shave', name: 'Shaving', description: 'Foam, shaving, handuk H/C, scrub', price: 60000, duration: 20 },
  { id: 'full', name: 'Full service', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut', price: 170000, duration: 90 },
]

export const barbers = [
  { id: 'any', name: 'Siapa saja', specialty: null, isAnyone: true, offDays: [] },
  { id: 'bima', name: 'Bima', specialty: 'Fade', isAnyone: false, offDays: ['2026-12-11'] },
  { id: 'yoga', name: 'Yoga', specialty: 'Classic', isAnyone: false, offDays: [] },
  { id: 'rian', name: 'Rian', specialty: 'Kids', isAnyone: false, offDays: [] },
  { id: 'doni', name: 'Doni', specialty: 'Undercut', isAnyone: false, offDays: [] },
]

export const timeSlots = [
  // Example: { barberId: 'bima', date: '2026-12-12', time: '14.30', available: false }
]
```

Data rules:
- `price` is a number, not a formatted string.
- `duration` in minutes.
- `description` is short and in Indonesian.
- `badge` is optional. Only the Regular service has the badge `Rekomendasi`.
- Do not change the data shape without checking all components that use it.

## 9. Changes and Git

Use Conventional Commits. Commit messages are written in English, short (max 72 characters), in imperative form, and without a trailing period.

Format:
```text
type(scope): subject

optional body

optional footer
```

Commit types:
- `feat`: new user-visible feature.
- `fix`: bug fix.
- `docs`: documentation change.
- `style`: formatting change without logic change.
- `refactor`: code structure change without feature or behavior change.
- `chore`: tooling, dependency, or configuration.
- `test`: test addition or change.

Examples:
```text
feat(service): add service selection state
feat(barber): disable unavailable barber cards
fix(time): reset invalid barber selection after date change
docs: align booking prototype documentation
```

Git rules:
- One commit for one logical change.
- Use short branches such as `feat/...`, `fix/...`, or `docs/...`.
- Do not work on features directly in `main`.
- Do not commit `.env`, `vendor/`, `node_modules/`, or `public/build/`.
- Do not amend or force-push already pushed commits.
- Make sure the application or relevant checks pass before committing. If work must be saved temporarily, use the `wip:` prefix and finish before continuing.

### Mandatory commit rules (AI Agent)

1. Setiap tugas yang mengubah file harus diakhiri dengan blok "Commit message" sebagai bagian terakhir dari jawaban. Tanpa blok ini, tugas dianggap tidak selesai.
2. Satu tugas = SATU commit message saja. Meskipun tugas menghasilkan perubahan di banyak file atau mencakup beberapa aspek (misalnya kode + test + docs), agent harus memilih HANYA SATU commit message yang mewakili perubahan paling berpengaruh atau paling menonjol dari keseluruhan tugas tersebut.
3. Prioritas pemilihan commit message tunggal: feat > fix > refactor > test > docs > style > chore. Jika ada perubahan fitur baru, gunakan `feat` meskipun ada test dan docs yang ikut berubah. Jangan pernah merekomendasikan lebih dari satu commit message dalam satu tugas.
4. Tugas yang hanya membaca atau menganalisis tidak memerlukan commit message.
5. Commit message ditulis setelah build, lint, dan format checks pass. Jika ada yang gagal, laporkan dan perbaiki terlebih dahulu.
6. Format: 	ype(scope): subject`, bahasa Inggris, imperative, maks. 72 karakter, tanpa titik di akhir.
7. Agent hanya menulis rekomendasi commit message. Agent TIDAK menjalankan `git commit`, `git add`, `git push`, atau operasi git apa pun kecuali diminta secara eksplisit oleh user.
8. Sebelum merekomendasikan commit message, agent WAJIB mengecek commit history terbaru (minimal 10 commit terakhir) untuk memastikan subject yang direkomendasikan belum pernah digunakan. Jika subject yang mirip sudah ada, agent harus membuat subject yang lebih spesifik yang membedakan perubahan saat ini dari commit sebelumnya. Contoh: jika `feat(booking): add slot availability service and controller` sudah ada, gunakan `feat(booking): implement slot calculation with barber exceptions and overlap prevention` atau subject lain yang unik dan deskriptif.

## 10. Prohibitions

- Do not build features outside the active phase without approval.
- Do not create a database, migration, authentication, admin panel, or barber panel during the prototype phase.
- Do not create a fake backend with `localStorage`.
- Do not invent endpoints or APIs that do not exist.
- Do not add animations outside `DESIGN.md`.
- Do not use generic SaaS visual card patterns made of uniform card collections with gray shadows.
- Do not use stock barber photos. Use placeholders until real photos are available.
- Do not use a boolean toggle for barber availability status.
- Do not silently replace the customer's barber selection.

## 11. Definition of Done for the prototype phase

The prototype is considered complete when:
- The five customer flow screens in `PRD.md` can be reached in the correct order.
- The flow can be demonstrated using mock data.
- Service, barber, date, and time selections are reflected correctly in the summary.
- Available, selected, and unavailable states are displayed clearly.
- No backend features or panels exist outside prototype scope.
- The display has been checked at 360 px, 390 px, and 768 px widths.
- Colors, typography, spacing, accessibility, and copy follow `DESIGN.md`.
- Build and checks available in the repository succeed.
