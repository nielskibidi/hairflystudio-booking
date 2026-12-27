# Audit Instruksi AI Agent & Kompatibilitas Superpowers + Ponytail

Tanggal audit: 2026-12-27 · Ruang lingkup: hanya analisis, tidak ada file proyek yang diubah.

## A. Ringkasan Audit

Instruksi agent project ini tersusun dari beberapa lapis:

1. `AGENTS.md` — aturan kerja utama (fase, skills wajib, struktur kode, git, larangan, Definition of Done).
2. Dokumen referensi: `PRD.md`, `DESIGN.md`, `ROADMAP.md`, `ARCHITECTURE.md`, `PROGRESS.md`.
3. Skills terpasang di `.agents/skills/` (33 folder), mencakup tiga keluarga:
   - **Superpowers** (18 skill, diinstal commit `088fe98`): workflow — brainstorming, writing-plans, executing-plans, subagent-driven-development, TDD, systematic-debugging, verification-before-completion, code review, worktree, dsb.
   - **Ponytail** (7 skill, diinstal commit `3d65c87`): filosofi implementasi — smallest complete change, review, audit, debt, task-to-pr.
   - **UI/quality** (antislop 7 sub-skill, modern-web-guidance, ui-ux-pro-max).
4. `skills-lock.json` hanya melacak antislop + modern-web-guidance; Superpowers, Ponytail, dan ui-ux-pro-max tidak tercatat (drift risk).

Temuan paling material:

- `AGENTS.md` **terduplikasi penuh** (baris 1–222 = baris 223–445) dan salinan kedua rusak di satu baris (backtick hilang: `` `ype(scope): subject` ``).
- Instruksi proyek **belum mention Superpowers maupun Ponytail sama sekali**; pemetaan skill di `AGENTS.md` hanya 3 skill UI.
- Ada beberapa potensi konflik perilaku (bukan konflik literal): satu-commit-message vs frequent commits, continuous execution vs phase gate/approval, ponytail "smallest version" vs TDD Iron Law & approval gate, dan larangan `git commit` vs workflow Superpowers yang mengasumsikan agent commit.
- Konteks fase di `AGENTS.md` §2 masih membawa aturan "prototype phase" (tanpa database, mock) padahal fase aktif adalah Phase 3 dengan backend nyata — potensi kebingungan skop.

Kesimpulan singkat: **siap dengan revisi sedang** — integrasi bisa dilakukan tanpa mengubah skills, cukup revisi `AGENTS.md` (dan konsistensi dokumen fase).

## B. Daftar File yang Diperiksa

| File | Fungsi | Status | Catatan |
|---|---|---|---|
| `AGENTS.md` | Aturan kerja utama agent | Ada, bermasalah | Duplikasi penuh (baris 223–445 = salinan baris 1–222); baris 419 rusak (backtick hilang); merujuk skill `anti-slop` padahal folder `antislop`; tidak menyebut Superpowers/Ponytail |
| `CLAUDE.md` / `GEMINI.md` | Instruksi agent platform lain | **Tidak ditemukan** | Tidak ada file ini di root maupun subdirektori |
| `.kilo/` | Konfigurasi Kilo | Ada (berisi `plans/`) | `kilo.json` tidak ada di root; tidak ada konfigurasi agent tambahan yang konflik |
| `skills-lock.json` | Lockfile skill | Ada | Hanya mencatat antislop + modern-web-guidance; Superpowers, Ponytail, ui-ux-pro-max tidak terdaftar |
| `.agents/skills/using-superpowers/SKILL.md` | Aturan meta Superpowers | Ada | "Skill check sebelum respons apa pun"; user instructions (AGENTS.md) menang atas skill — ini mekanisme prioritas yang sudah benar |
| `.agents/skills/brainstorming/` | Workflow klarifikasi & design doc | Ada | Wajib sebelum kerja kreatif; meminta approval design doc sebelum implementasi |
| `.agents/skills/writing-plans/` | Menulis plan implementasi | Ada | Menyimpan plan ke `docs/superpowers/plans/` — direktori `docs/` belum ada di repo |
| `.agents/skills/executing-plans/` | Eksekusi plan inline | Ada | "Continuous execution, jangan berhenti antar task"; mengasumsikan agent commit per step |
| `.agents/skills/subagent-driven-development/` | Eksekusi plan via subagent | Ada | Reviewer per task + final review; sama-sama continuous execution |
| `.agents/skills/test-driven-development/` | Iron Law TDD | Ada | "No production code without a failing test first"; prototype/config boleh dikecualikan dengan izin user |
| `.agents/skills/systematic-debugging/` | Root cause sebelum fix | Ada | Tidak konflik dengan aturan proyek |
| `.agents/skills/verification-before-completion/` | Bukti sebelum klaim selesai | Ada | Selaras dengan aturan commit AGENTS.md #5 (checks pass dulu) |
| `.agents/skills/requesting-code-review/` + `receiving-code-review/` | Review workflow | Ada | Dispatch reviewer subagent; verifikasi sebelum implementasi feedback |
| `.agents/skills/finishing-a-development-branch/` | Integrasi branch | Ada | Proteksi file uncommitted; cocok dengan aturan git proyek |
| `.agents/skills/using-git-worktrees/` | Isolasi workspace | Ada | Meminta persetujuan user sebelum worktree — tidak konflik |
| `.agents/skills/dispatching-parallel-agents/` | Subagent paralel | Ada | Untuk masalah independen; tidak konflik |
| `.agents/skills/ponytail/SKILL.md` | Filosofi lazy senior dev | Ada | Smallest complete change; aktif default `full` untuk "any coding task"; tetap melarang memotong validation/security/a11y/testing |
| `.agents/skills/ponytail-review|audit|debt|gain|help|task-to-pr/` | Skill pendukung Ponytail | Ada | `task-to-pr` push + PR otomatis (hanya dipanggil eksplisit); `review` = kualitas/lean review |
| `.agents/skills/antislop*/` (7) | Aturan UI/copy | Ada | Namanya `antislop`, bukan `anti-slop` seperti di AGENTS.md |
| `.agents/skills/modern-web-guidance/` | Best practice web modern | Ada | Guide reference; tidak konflik |
| `.agents/skills/ui-ux-pro-max/` | Desain UI/UX | Ada | Sudah dipetakan di AGENTS.md |
| `PRD.md` | Produk & scope | Ada | Masih menyebut mock.js dan "prototype tidak menyimpan booking" — sebagian sudah usang (Phase 3) |
| `DESIGN.md` | Sistem visual | Ada | Konsisten; tidak ada konflik instruksi agent |
| `ROADMAP.md` | Fase & kriteria | Ada | Aturan split kerja kecil, server-side rules; konsisten dengan Superpowers |
| `ARCHITECTURE.md` | Arsitektur teknis | Ada | Sudah memuat schema Phase 2; tapi §4 masih menggambarkan prototype mock — lebih stale dari PRD |
| `PROGRESS.md` | Status fase | Ada | Sinkron dengan ROADMAP; tidak instruksional |
| `README.md` | Dokumentasi umum | Ada (tidak dibaca detail) | Bukan instruksi agent |

## C. Hasil Audit Superpowers

**Sudah sesuai:**

- Mekanisme pemilihan skill berdasarkan kebutuhan sudah benar: tiap skill punya trigger deskripsi eksplisit (bukan "wajib di setiap tugas"); `using-superpowers` hanya memaksa *skill check* sebelum respons, bukan eksekusi semua skill.
- Hierarki sudah didefinisikan di dalam skill: "User instructions (AGENTS.md) take precedence over skills" (`using-superpowers/SKILL.md:65`). Ini kunci agar AGENTS.md tetap menang.
- Pipeline lengkap dan tidak saling bentrok di dalam keluarga Superpowers: brainstorming → writing-plans → (executing-plans | subagent-driven-development) → TDD per task → verification-before-completion → code review → finishing-a-development-branch.
- `verification-before-completion` selaras dengan aturan commit AGENTS.md #5.

**Perlu perhatian:**

1. Superpowers tidak tercantum di pemetaan skill `AGENTS.md` — agent project tidak diberi tahu kapan memakai workflow ini.
2. `executing-plans`/`subagent-driven-development` meminta "continuous execution, jangan berhenti antar task" dan langkah "Commit" per task; ini bertabrakan dengan (a) aturan AGENTS.md #7 (agent tidak commit tanpa perintah) dan (b) culture phase-gate/approval proyek.
3. `brainstorming` meminta design doc + approval sebelum implementasi untuk kerja non-trivial; proyek memiliki fase/approval gate sendiri — keduanya kompatibel tetapi tumpang tindih dan perlu dinyatakan mana yang menang (AGENTS.md).
4. `writing-plans` menyimpan plan ke `docs/superpowers/plans/` — direktori `docs/` belum ada; perlu keputusan lokasi plan.

## D. Hasil Audit Ponytail

Prinsip Ponytail sudah **terverifikasi langsung** (7 skill terpasang, dibaca satu per satu). Perbandingan dengan prinsip yang Anda tetapkan:

| Prinsip yang diharapkan | tercakup? | Bukti |
|---|---|---|
| Pakai kode/komponen/utilitas/dependency yang ada | Ya | ponytail SKILL.md: "Already in this codebase? Use it… An installed dependency? Use it. Never add a dependency for a few lines" |
| Fitur native framework/std lib dulu | Ya | "Standard library or a platform feature? Use it" |
| Hindari abstraksi/wrapper/boilerplate tak perlu | Ya | "No abstraction, wrapper, type conversion, option, config, boilerplate or 'for later' code" |
| Implementasi paling sederhana yang memenuhi kebutuhan | Ya | "The smallest complete change" |
| Tidak mengorbankan security, validasi, error handling, a11y, testing | Ya | "Never cut: validation at trust boundaries, error handling…, security, accessibility… anything the user asked for" + "Lazy code without its check is unfinished" |

Catatan risiko (bukan ketidaksesuaian prinsip, tapi perilaku yang bisa bentrok):

1. **"Active for the whole session"** — Ponytail aktif default di *setiap* task coding tanpa dipanggil. Untuk project dengan PRD ketat dan TDD, mode default penuh berisiko agent memotong scope. Mitigasi: tentukan level default (mis. `lite` saat fase aktif punya kriteria ketat) di AGENTS.md.
2. **"A vague request gets the smallest version that does the core job"** — potensi menyimpangi requirement bila PRD tidak dibaca. PRD/AGENTS.md adalah acuan, jadi ini bisa dinetralkan dengan aturan eksplisit "Ponytail tidak boleh mengurangi requirement yang tercantum di PRD/phase criteria".
3. **Ultra mode "push back before building"** tumpang tindih dengan brainstorming — perlu urutan: brainstorming/approval dulu, Ponytail hanya mengatur cara implementasi.
4. **`ponytail-task-to-pr`** push dan buka PR otomatis — perlu ditegaskan tetap terlarang kecuali user memanggil namanya (sudah ada `disable-model-invocation: true` di skill, konsisten dengan AGENTS.md #7).

## E. Temuan Konflik

| No. | File/Aturan | Masalah | Dampak Potensial | Rekomendasi |
|---|---|---|---|---|
| 1 | `AGENTS.md` baris 223–445 | Seluruh isi terduplikasi; salinan kedua rusak di baris 419 (`` `ype(scope): subject` ``) | Agent membaca aturan dua kali; risiko edit hanya separuh; instruksi format commit korup | Hapus duplikat; perbaiki satu salinan |
| 2 | `AGENTS.md` §"Required skills" vs `using-superpowers` | Pemetaan skill hanya 3 skill UI; 25 skill lain (termasuk seluruh Superpowers & Ponytail) tidak dipetakan | Agent tidak tahu kapan memakai workflow Superpowers/Ponytail; pemilihan jadi inkonsisten antar sesi | Tambah seksi pemetaan berbasis tahapan + filosofi |
| 3 | `AGENTS.md` §"Mandatory commit rules" #1–#7 vs `executing-plans`/`subagent-driven-development` ("Commit as the plan's commit steps say") vs `finishing-a-development-branch` | Superpowers mengasumsikan agent commit per step; AGENTS.md melarang agent commit tanpa perintah eksplisit | Konflik perilaku saat eksekusi plan; agent bisa berhenti di tengah plan atau commit diam-diam | Tegaskan di AGENTS.md: rekomendasi commit message per batch kerja; commit hanya bila user meminta; workflow Superpowers tetap dipakai untuk tahapan non-git |
| 4 | `AGENTS.md` §9 ("satu tugas = satu commit message") vs `writing-plans` ("Frequent commits", per-task commit steps) | Model commit berbeda: proyek = rekomendasi 1 pesan per tugas; Superpowers = banyak commit kecil | Kebingungangranularitas commit | Putuskan model: tetap satu rekomendasi per tugas (menang, karena user instruction), atau izinkan commit kecil dengan rekomendasi message akhir |
| 5 | `AGENTS.md` §2 "Do not add a database, migrations…" + PRD §7 + ARCHITECTURE §4 (mock.js) vs fase aktif Phase 3 (backend, endpoint, tests sudah ada) | Aturan "prototype" usang tertinggal di dokumen aktif | Agent bisa menolak kerja Phase 3 yang sah, atau sebaliknya mengira backend dilarang; ARCHITECTURE paling stale | Perbarui §2 AGENTS.md menjadi konteks Phase 3; tandai bagian prototype sebagai historis/konsistenkan PRD & ARCHITECTURE |
| 6 | `AGENTS.md` merujuk skill `anti-slop` (path `.agents/skills/anti-slop`) | Folder aktual bernama `antislop` | Instruksi merujuk skill yang "tidak ada"; aturan #5 (stop & report) bisa terpicu | Perbaiki nama/path rujukan |
| 7 | Ponytail default `full` aktif di semua task coding vs `brainstorming` approval gate & TDD Iron Law | Ponytail "smallest version" bisa memotong alur approval/TDD | Implementasi tergesa melewati plan/review | Ponytail hanya mengatur cara menulis kode di dalam tahapan; tidak melewati brainstorming/planning/verification |
| 8 | `skills-lock.json` | Tidak mencatat Superpowers, Ponytail, ui-ux-pro-max | Versi skill tidak terlacak; update/rollback sulit | Daftarkan (opsional, keputusan user) |
| 9 | `writing-plans` lokasi plan `docs/superpowers/plans/` | Direktori `docs/` belum ada di repo | Plan tidak punya lokasi konsisten | Tentukan lokasi plan (mis. tetap `.kilo/plans/` atau buat `docs/superpowers/plans/` dengan persetujuan) |

Konflik yang **tidak** ditemukan: aturan testing (TDD vs test di repo — kompatibel; proyek memang sudah pakai PHPUnit), debugging (systematic-debugging tidak bentrok), accessibility (Ponytail justru melarang memotong a11y, sejalan DESIGN.md WCAG AA), dan aturan git worktree/branch (konsisten).

## F. Rekomendasi Perubahan

Semua perubahan di bawah **menunggu persetujuan Anda**; tidak ada yang sudah diterapkan.

### F1. Perbaiki duplikasi dan korupsi `AGENTS.md`
- **File:** `AGENTS.md`
- **Aksi:** hapus salinan kedua (baris 223–445), perbaiki baris 419 menjadi `` `type(scope): subject` ``.
- **Alasan:** aturan terbaca dua kali dan salah satu instruksi format korup (Temuan #1).
- **Contoh:** tidak perlu teks baru; cukup penghapusan.

### F2. Tambahkan seksi "Workflow & filosofi skill" di `AGENTS.md`
- **File:** `AGENTS.md`, setelah seksi "Required skills (must be used)".
- **Alasan:** Superpowers dan Ponytail terpasang tapi tidak pernah dirujuk (Temuan #2, #7).
- **Contoh instruksi:**

```markdown
### Skill families and division of responsibility

- Superpowers = workflow. Use brainstorming before non-trivial features,
  writing-plans before multi-step implementation, test-driven-development
  when writing behavior code, systematic-debugging for any bug,
  verification-before-completion before claiming done.
- Ponytail = implementation philosophy. Apply inside an approved task:
  reuse existing code, prefer framework-native features, avoid unneeded
  abstractions. It never removes a requirement from PRD/ROADMAP, never
  skips verification, and never bypasses an approval gate.
- Project documents = requirements and architecture. PRD/ROADMAP/DESIGN
  always define what to build; skills define how.

Priority: user instruction > AGENTS.md > project documents > skills.

### Git workflow integration

- Superpowers plan steps may include commits, but this project follows the
  Mandatory commit rules: the agent only recommends ONE commit message per
  task and does not run git commit/add/push unless the user explicitly asks.
- ponytail-task-to-pr may only run when the user invokes it by name.
```

### F3. Sinkronkan konteks fase di `AGENTS.md` §2
- **File:** `AGENTS.md` §2 (dan PRD §2/§7, ARCHITECTURE §4 bila disetujui).
- **Aksi:** ganti kalimat "During the prototype phase: Do not add a database…" menjadi batasan Phase 3 yang aktual (booking engine, server-side validation, tanpa admin panel/OTP/payment); pindahkan aturan prototype ke catatan historis.
- **Alasan:** mencegah agent menolak/menolak kerja Phase 3 atau menganggap backend terlarang (Temuan #5).

### F4. Perbaiki rujukan nama skill
- **File:** `AGENTS.md` bagian skill mapping: `anti-slop` → `antislop` (path `.agents/skills/antislop`).
- **Alasan:** rujukan ke folder yang tidak ada (Temuan #6).

### F5. Tetapkan level default Ponytail dan lokasi plan (keputusan user)
- **Opsi a (direkomendasikan):** level default `lite` untuk pekerjaan dalam fase aktif, `full` untuk refactor/cleanup — tulis satu baris di AGENTS.md.
- **Opsi b:** biarkan `full`, tambahkan guardrail "requirement PRD tidak boleh dikurangi".
- **Lokasi plan Superpowers:** pilih antara `docs/superpowers/plans/` (buat direktori, perlu persetujuan) atau pertahankan `.kilo/plans/`.

## G. Kesimpulan

**Kondisi saat ini: siap dengan revisi sedang** (bukan revisi signifikan, bukan siap tanpa revisi).

- Skills terpasang lengkap dan sehat: Superpowers mengatur workflow, Ponytail mengatur filosofi, dan mekanisme prioritas (user instruction > AGENTS.md > skills) sudah didefinisikan di dalam skill-nya sendiri.
- Yang belum beres semuanya di sisi instruksi proyek: `AGENTS.md` terduplikasi + korup, tidak memetakan Superpowers/Ponytail, membawa aturan prototype yang usang untuk Phase 3, dan satu rujukan nama skill salah.
- Tidak ada konflik yang mengharuskan melepas/mengubah salah satu skill.

### Batasan yang dipatuhi
- Tidak ada file proyek, skill, atau konfigurasi yang diubah/dihapus/dipindah.
- Direktori `docs/` belum ada; laporan ini tidak menulis ke sana (sesuai instruksi) dan disajikan via plan file + respons.
- Semua temuan menyertakan nama file/bukti baris yang dibaca langsung.