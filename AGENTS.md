# Agents — hairflystudio Booking

## 1. Project identity

hairflystudio Booking is a mobile-first booking website for a single barbershop, hairflystudio. Customers choose a service, barber, date, and time, then fill in their personal details without creating a customer account.

- The product is single-tenant, not SaaS.
- Interface language: Indonesian.
- Code, comments, file names, and variable names: English.
- Prices are displayed in the format `Rp60.000`.
- Times use the 24-hour format, for example `14.30`.

## 2. Current development phase

**Active phase: Phase 3 — Booking engine and real customer booking (in progress).**

The customer booking prototype (Phase 1) is complete. Phase 2 built the data schema and Laravel foundation. Phase 3 adds the booking engine, real booking storage, and backend-backed customer data.

Follow the status and task order in `ROADMAP.md`. Do not start the next phase just because the work looks easy.

During Phase 3:
- Fetch services, barbers, operating hours, and slots from the backend.
- Implement service duration against operating hours.
- Apply barber exceptions based on `start_at` and `end_at`.
- Apply the `Siapa saja` rule to find the earliest slot from available barbers.
- Re-validate selected date, barber, service, and slot on the server when the booking is submitted.
- Prevent double booking through transactions and appropriate constraints/locking.
- Buttons without backend functionality must be marked and must not give the impression that a real transaction has occurred.
- Keep the code simple and easy to replace when production implementation begins.

The prototype-phase rules about mock data are historical: the Phase 1 prototype used hardcoded mock data, and the mock data files have been removed; the booking screens now load data from the backend endpoints.

## 3. Reference documents

Before working on a task, read the following documents:

1. `AGENTS.md`: working rules and constraints for the AI Agent.
2. `PRD.md`: product requirements, product decisions, screens, sample data, and scope.
3. `DESIGN.md`: visual system, components, accessibility, and copy style.
4. `ROADMAP.md`: development phases, implementation order, dependencies, and completion criteria.
5. `ARCHITECTURE.md`: structure and technical decisions.

Use each document for its purpose. If there is a conflict:
- Do not silently pick one.
- Explain the conflicting parts and their impact.
- Propose document changes before changing implementation.
- After a decision is approved, update all related documents so they stay consistent.

`ROADMAP.md` determines phase order, but does not replace the requirement details in `PRD.md` or the visual rules in `DESIGN.md`.

## Source of truth and instruction priority

The sources of truth are independent; none automatically overrides another:

- **User instruction:** determines the request, the limits, and the approval of the work.
- **PRD.md and ROADMAP.md:** determine product requirements, scope, and phase criteria.
- **DESIGN.md:** determines the visual system and UI/UX standards.
- **ARCHITECTURE.md:** determines the structure and technical decisions.
- **AGENTS.md:** determines work rules, operational limits, and agent standards.
- **Skills:** provide the workflow and method for performing tasks.

If a conflict is found between these sources:
- Identify the conflict explicitly.
- Do not silently pick one.
- Do not ignore a requirement or change scope.
- Ask the user for clarification if the conflict affects an implementation decision.

## Required skills (must be used)

The following skills are installed in `.agents/skills/` and MUST be loaded before working on a matching task. If a relevant skill is not used, the task is considered incomplete.

### A. Skill families and division of responsibility

#### Superpowers — Development Workflow

Superpowers is the main development workflow for software work. Use the skill that matches the need and stage of the task:

- `using-superpowers`: check and select the relevant skill before any response.
- `brainstorming`: use before non-trivial work that creates or changes behavior; a design doc must be approved before implementation.
- `writing-plans`: use when a multi-step implementation needs a written plan.
- `executing-plans` or `subagent-driven-development`: use to execute a written plan; choose the execution approach that fits the plan.
- `test-driven-development`: use when developing code behavior.
- `systematic-debugging`: use when finding the root cause of a bug or unexpected behavior.
- `requesting-code-review` and `receiving-code-review`: use for the review stage of a task; `requesting-code-review` starts a review, `receiving-code-review` handles received feedback.
- `verification-before-completion`: use before claiming a task is complete.
- `finishing-a-development-branch`: use when branch work will be finished.
- `using-git-worktrees`: use when workspace or branch isolation is needed; follow the project Git rules and approval requirements.
- `dispatching-parallel-agents`: use for independent work that can be run in parallel.
- `writing-skills`: use when creating or changing a skill.

Do not run the whole skill set indiscriminately. Every Superpowers skill has its own trigger; do not force a skill for a task that does not match its trigger. Do not skip required approval, testing, debugging, or verification steps.

#### Ponytail — Implementation Philosophy

Ponytail is the code implementation philosophy for coding work. It is a philosophy, not a workflow, and it does not replace Superpowers.

Apply these principles to coding work:

1. Check the existing implementation, components, utilities, dependencies, and patterns before creating something new.
2. Prefer framework-native features and standard library.
3. Choose the simplest implementation that still satisfies all requirements.
4. Avoid unnecessary abstraction, wrapper, configuration, boilerplate, and dependencies.
5. Do not rewrite a function that already exists.
6. Do not reduce code quality just to reduce lines.

Ponytail must not:
- Remove or ignore requirements in PRD and ROADMAP.
- Change scope without user approval.
- Skip brainstorming, planning, approval, TDD, code review, or verification that is required.
- Sacrifice security, validation, error handling, accessibility, maintainability, or testing.

Ponytail governs how code is implemented, not which features may be removed.

Ponytail usage rules:
- The agent must read and follow `.agents/skills/ponytail/SKILL.md` when working on a coding task.
- Apply the main principles consistently.
- Use additional Ponytail skills only when the task trigger and need match.
- Do not run the whole Ponytail skill set simultaneously without a reason.
- Ponytail must not bypass the Superpowers workflow or reduce project requirements.

Ponytail default behavior: do not set the level `lite`, `full`, or `ultra` before verifying the definitions in `.agents/skills/ponytail/SKILL.md`. For now, maintain the installed default behavior with these guardrails:
- Project requirements remain the reference.
- Minimal implementation does not mean a feature may be removed.
- Changes must still meet the acceptance criteria.
- Every non-trivial change must be tested.
- Scope-changing decisions require user approval.

#### UI/UX skills

- `ui-ux-pro-max` (`.agents/skills/ui-ux-pro-max`) MUST be used when:
  - designing or changing layout, UI components, booking pages, action bars, cards, forms, spacing, typography, color tokens, visual states, mobile layout, or design systems;
  - creating or revising `DESIGN.md`;
  - a request mentions "design", "UI", "UX", "appearance", "components", or "layout".

- `antislop` (`.agents/skills/antislop` and its sub-skills: `antislop-code`, `antislop-copywriting`, `antislop-human`, `antislop-layoutmobile`, `antislop-pixel`, `antislop-ui`) MUST be used when:
  - producing or revising UI, UI copy (Indonesian), button text, empty states, error messages, headings, or descriptions visible to users;
  - reviewing UI/copy so it is not generic, hype, AI-slop, or generic SaaS patterns;
  - a request produces text or UI that customers will see.

#### Web development quality

- `modern-web-guidance` (`.agents/skills/modern-web-guidance`) MUST be used when:
  - writing or refactoring modern CSS / Tailwind / layout;
  - using browser APIs, native forms, dialog, popover, view transitions, accessibility patterns, performance, or modern web platform features;
  - there is a risk the agent uses legacy patterns (heavy polyfills, excessive JavaScript, old patterns).

### B. Execution rules

1. Before starting a task that matches the mapping above, the agent MUST load / activate the relevant skill first.
2. If more than one skill is relevant, use all relevant ones (example: UI + copy → `ui-ux-pro-max` + `antislop`).
3. Do not skip a skill just because "the task looks simple".
4. After finishing, the agent must state which skills were used in the work summary.
5. If a relevant skill is unavailable or fails to load, the agent must stop and report, not continue without the skill.

### C. Prohibitions

- Do not produce UI or copy that violates `antislop` (generic, hype, excessive emoji, AI slop patterns).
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

Booking data lives in the database via Laravel models and seeders. The Phase 1 prototype used `resources/js/data/mock.js` before it was removed.

## 5. Mobile-first rules

- Design first for a 360 px screen width.
- Once the mobile layout is complete, make sure the display stays comfortable at 390 px and 768 px.
- On desktop, keep the flow in a single column with a maximum width of 480 px and centered position.
- Touch targets minimum 44 × 44 px.
- One screen focuses on one main decision.
- The main action button sits at the bottom of the screen and must not cover content.
- Pay attention to mobile safe areas.
- Do not build a wide desktop layout before an approved need exists.

## 6. Barber availability rules

Barbers are available by default.
Do not add a boolean `isAvailable` property to barber data.

Availability is computed on the backend from exceptions and existing bookings:
- Absences are recorded as time-based exceptions with `start_at` and `end_at`, per `PRD.md` and `ARCHITECTURE.md`. Availability is answered by a query: is there an exception covering this barber at the requested date and time?
- Barbers are available during operating hours unless an exception exists.
- The backend must check exceptions and existing bookings within the requested time range.
- Do not use a permanent boolean `is_available` or `offDays` as the availability calculation mechanism.

UI rules for the customer screens:
- `Siapa saja` is the default choice on the Select barber screen.
- A barber with an active exception on the selected date is still displayed, but disabled, with the label `Tidak masuk hari ini`. Disabled barbers have no selection affordance (no brass border, check mark, or keyboard interaction).
- The `Siapa saja` option must not select an unavailable barber.
- If all barbers are unavailable on that date, show the empty state: `Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.`
- If the date changes and the selected barber becomes unavailable, do not silently switch the barber. Show an explanation and ask the customer to choose another barber or date. The invalid barber selection must be reset after the message is shown.

`offDays` is a prototype-only display model. The prototype only uses it to demonstrate disabled barbers and the exclusion of unavailable barbers from the `Siapa saja` choice; it must not be used as the main availability calculation mechanism in Phase 3 or later.

Do not build an availability settings panel, audit log, undo, or notifications.

Open questions (do not fill in assumptions without user confirmation):
- Buffer rules between bookings are not yet defined (see `ARCHITECTURE.md`, section 8.2).
- The tie-break rule when several barbers share the earliest slot for `Siapa saja` must be defined during implementation (see `ARCHITECTURE.md`, section 8.3).
- The maximum exception duration (for example 14 days) and owner approval for exceptions are described in `PRD.md`, section 9.1, but their exact enforcement is not fixed in this document.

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
- Load booking data from the backend endpoints instead of mock files.
- Follow the structure, aliases, and import patterns already used by the repository.
- Avoid duplicating data and logic across screens.
- Do not create fake APIs or backends based on `localStorage`.
- Do not add dependencies without a justifiable need.
- Do not spread raw color values; use design tokens from `DESIGN.md` through the configuration appropriate to the installed Tailwind version.

### Mock data shape

Mock data files have been removed. Services, barbers, and slots are loaded from the backend endpoints, and bookings are submitted to `POST /booking`.

## 9. Changes and Git

Use Conventional Commits. Commit messages use the format below.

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
- Make sure the application or relevant checks pass before a commit is recommended. If work must be saved temporarily, use the `wip:` prefix and finish before continuing.
- Plan location for this project: `.kilo/plans/`. Do not create `docs/superpowers/plans/`. Do not change the `writing-plans` skill.
- The agent does not run `git add`, `git commit`, or `git push` without explicit user instruction.

Agent commit recommendations:

1. Setiap tugas yang mengubah file harus diakhiri dengan blok "Commit message" sebagai bagian terakhir dari jawaban. Tanpa blok ini, tugas dianggap tidak selesai.
2. Satu tugas = SATU commit message saja. Meskipun tugas menghasilkan perubahan di banyak file atau mencakup beberapa aspek (misalnya kode + test + docs), agent harus memilih HANYA SATU commit message yang mewakili perubahan paling berpengaruh atau paling menonjol dari keseluruhan tugas tersebut.
3. Prioritas pemilihan commit message tunggal: feat > fix > refactor > test > docs > style > chore. Jika ada perubahan fitur baru, gunakan `feat` meskipun ada test dan docs yang ikut berubah. Jangan pernah merekomendasikan lebih dari satu commit message dalam satu tugas.
4. Tugas yang hanya membaca atau menganalisis tidak memerlukan commit message.
5. Commit message ditulis setelah build, lint, dan format checks pass. Jika ada yang gagal, laporkan dan perbaiki terlebih dahulu.
6. Format: `type(scope): subject`, bahasa Inggris, imperative, maks. 72 karakter, tanpa titik di akhir.
7. Sebelum merekomendasikan commit message, agent WAJIB mengecek commit history terbaru (minimal 10 commit terakhir) untuk memastikan subject yang direkomendasikan belum pernah digunakan. Jika subject yang mirip sudah ada, agent harus membuat subject yang lebih spesifik yang membedakan perubahan saat ini dari commit sebelumnya. Contoh: jika `feat(booking): add slot availability service and controller` sudah ada, gunakan `feat(booking): implement slot calculation with barber exceptions and overlap prevention` atau subject lain yang unik dan deskriptif.

If a Superpowers step asks for a commit, follow the relevant development phases but do not commit before receiving explicit user instruction.

## 10. Prohibitions

- Do not build features outside the active phase without approval.
- Do not create an admin panel, a barber panel, or authentication during the active phase.
- Do not add online payments, OTP, or WhatsApp automation.
- Do not create a fake backend with `localStorage`.
- Do not invent endpoints or APIs that do not exist.
- Do not add animations outside `DESIGN.md`.
- Do not use generic SaaS visual card patterns made of uniform card collections with gray shadows.
- Do not use stock barber photos. Use placeholders until real photos are available.
- Do not use a boolean toggle for barber availability status.
- Do not silently replace the customer's barber selection.

## 11. Definition of Done

The booking flow is considered complete when:
- The five customer flow screens in `PRD.md` can be reached in the correct order.
- The flow can be demonstrated using backend data.
- Service, barber, date, and time selections are reflected correctly in the summary.
- Available, selected, and unavailable states are displayed clearly.
- No backend features or panels exist outside the active phase scope.
- The display has been checked at 360 px, 390 px, and 768 px widths.
- Colors, typography, spacing, accessibility, and copy follow `DESIGN.md`.
- Build and checks available in the repository succeed.
