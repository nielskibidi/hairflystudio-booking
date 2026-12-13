# Agents — hairflystudio Booking

## 1. Identitas proyek

hairflystudio Booking adalah website booking mobile-first untuk satu barbershop, yaitu hairflystudio. Pelanggan memilih layanan, barber, tanggal, dan jam, lalu mengisi data diri tanpa membuat akun pelanggan.

- Produk bersifat single-tenant, bukan SaaS.
- Bahasa antarmuka: Bahasa Indonesia.
- Kode, komentar, nama file, dan nama variabel: Bahasa Inggris.
- Harga ditampilkan dalam format `Rp60.000`.
- Waktu menggunakan format 24 jam, misalnya `14.30`.

## 2. Fase pengembangan saat ini

**Fase aktif: Phase 2 — Fondasi backend dan database (sedang dikerjakan).**

Prototype customer booking (Fase 1) selesai. Fase 2 membangun skema data dan fondasi Laravel tanpa booking engine, admin panel, atau fitur Phase 3+.

Ikuti status dan urutan pekerjaan di `ROADMAP.md`. Jangan mengerjakan fase berikutnya hanya karena pekerjaan tersebut terlihat mudah.

Pada fase prototype:
- Bangun lima layar customer flow sesuai `PRD.md`.
- Gunakan hardcoded mock data dari `resources/js/data/mock.js`.
- Fokus pada tampilan, alur, dan validasi interaksi lokal yang diperlukan untuk demonstrasi.
- Jangan menambahkan database, migration, autentikasi, backend booking sungguhan, panel admin, atau panel barber.
- Jangan menambahkan pembayaran online, OTP, maupun otomatisasi WhatsApp.
- Tombol yang belum memiliki fungsi backend harus ditandai dan tidak boleh memberikan kesan bahwa transaksi sungguhan telah terjadi.
- Buat kode sederhana dan mudah diganti ketika implementasi produksi dimulai.

## 3. Dokumen acuan

Sebelum mengerjakan tugas, baca dokumen berikut:

1. `AGENTS.md`: aturan kerja dan batasan untuk AI Agent.
2. `PRD.md`: kebutuhan produk, keputusan produk, layar, data contoh, dan ruang lingkup.
3. `DESIGN.md`: sistem visual, komponen, aksesibilitas, dan gaya copy.
4. `ROADMAP.md`: fase pengembangan, urutan implementasi, dependensi, dan kriteria selesai.

Gunakan dokumen sesuai fungsinya. Jika ada konflik:
- Jangan memilih salah satu secara diam-diam.
- Jelaskan bagian yang bertentangan dan dampaknya.
- Usulkan perubahan dokumen sebelum mengubah implementasi.
- Setelah keputusan disetujui, perbarui seluruh dokumen terkait agar konsisten.

`ROADMAP.md` menentukan urutan fase, tetapi tidak menggantikan detail kebutuhan di `PRD.md` atau aturan visual di `DESIGN.md`.

## Skill wajib (wajib dipakai)

Skill berikut terpasang di `.agents/skills/` dan WAJIB dimuat sebelum mengerjakan tugas yang cocok. Jika skill relevan tidak dipakai, tugas dianggap belum selesai.

### A. Mapping skill → jenis tugas

- `ui-ux-pro-max` (`.agents/skills/ui-ux-pro-max`) WAJIB dipakai ketika:
  - merancang atau mengubah layout, komponen UI, halaman booking, action bar, card, form, spacing, tipografi, color token, state visual, mobile layout, atau design system;
  - membuat atau merevisi `DESIGN.md`;
  - ada permintaan yang menyebut "desain", "UI", "UX", "tampilan", "komponen", atau "layout".

- `anti-slop` (`.agents/skills/anti-slop` dan sub-skillnya) WAJIB dipakai ketika:
  - menghasilkan atau merevisi UI, copy UI (Bahasa Indonesia), teks tombol, empty state, error message, heading, atau deskripsi yang terlihat pengguna;
  - mereview hasil UI/copy agar tidak generik, hype, AI-slop, atau pola SaaS generik;
  - ada permintaan yang menghasilkan teks atau UI yang akan dilihat pelanggan.

- `modern-web-guidance` (`.agents/skills/modern-web-guidance`) WAJIB dipakai ketika:
  - menulis atau merefaktor CSS / Tailwind / layout modern;
  - memakai API browser, form native, dialog, popover, view transitions, accessibility patterns, performance, atau fitur web platform modern;
  - ada risiko agent memakai pola legacy (polyfill berat, JavaScript berlebihan, pola lama).

### B. Aturan eksekusi

1. Sebelum mulai mengerjakan tugas yang cocok dengan mapping di atas, agent HARUS memuat / mengaktifkan skill yang relevan dulu.
2. Jika lebih dari satu skill relevan, pakai semua yang relevan (contoh: UI + copy → `ui-ux-pro-max` + `anti-slop`).
3. Jangan melewati skill hanya karena "tugas terlihat sederhana".
4. Setelah selesai, agent wajib menyatakan skill mana yang dipakai di ringkasan pekerjaan.
5. Jika skill relevan tidak tersedia atau gagal dimuat, agent harus berhenti dan melaporkan, bukan lanjut tanpa skill.

### C. Larangan

- Dilarang menghasilkan UI atau copy yang melanggar `anti-slop` (generik, hype, emoji berlebihan, pola AI slop).
- Dilarang mengabaikan `DESIGN.md` + `ui-ux-pro-max` saat mengerjakan tampilan.
- Dilarang memakai pola web legacy jika `modern-web-guidance` menyediakan solusi modern yang sesuai stack (Laravel + Vue + Inertia + Tailwind).

### D. Integrasi

Section ini selaras dengan aturan mobile-first, larangan kartu SaaS generik, aturan copy Bahasa Indonesia, dan Definition of Done. Jangan hapus aturan lama; perkuat dengan skill.

## 4. Teknologi proyek

Stack yang ditetapkan:
- Laravel 12
- Vue 3 dengan Composition API
- Inertia.js
- Tailwind CSS
- Vite
- TypeScript sesuai konfigurasi proyek yang sudah ada

Jangan mengubah major version framework atau menambahkan library tanpa alasan teknis yang jelas. Sebelum mengubah konfigurasi, periksa `package.json`, lockfile, dan konfigurasi aktual proyek.

**Catatan kompatibilitas Tailwind:** dokumen awal menyebut directive `@theme` yang merupakan pola Tailwind CSS v4, sedangkan konfigurasi repository yang pernah diperiksa menunjukkan Tailwind CSS v3. Jangan mengasumsikan versinya. Verifikasi dependency dan konfigurasi aktual terlebih dahulu. Gunakan cara konfigurasi token yang sesuai dengan versi yang benar-benar terpasang; jangan melakukan upgrade major hanya untuk mengikuti contoh dokumentasi.

Data prototype berada di `resources/js/data/mock.js`. Database MySQL baru masuk pada fase backend sesuai `ROADMAP.md`.

## 5. Aturan mobile-first

- Rancang terlebih dahulu untuk lebar layar 360 px.
- Setelah layout mobile selesai, pastikan tampilan tetap nyaman pada 390 px dan 768 px.
- Pada desktop, pertahankan alur dalam satu kolom dengan lebar maksimum 480 px dan posisi terpusat.
- Target sentuh minimal 44 × 44 px.
- Satu layar berfokus pada satu keputusan utama.
- Tombol aksi utama berada di area bawah layar dan tidak menutupi konten.
- Perhatikan safe area perangkat mobile.
- Jangan membuat layout desktop lebar sebelum ada kebutuhan yang disetujui.

## 6. Aturan ketersediaan barber pada prototype

- Barber dianggap tersedia secara default.
- Jangan menambahkan properti boolean `isAvailable` pada data barber.
- Gunakan `offDays` berupa array tanggal ISO `YYYY-MM-DD` untuk demonstrasi tanggal barber tidak masuk.
- `Siapa saja` menjadi pilihan default pada layar Pilih barber.
- Barber yang tidak masuk tetap ditampilkan, tetapi disabled, dengan label `Tidak masuk hari ini`.
- Opsi `Siapa saja` tidak boleh memilih barber yang tidak tersedia.
- Jika semua barber tidak tersedia pada tanggal tersebut, tampilkan empty state dengan arahan untuk memilih tanggal lain.
- Jika tanggal berubah dan barber pilihan menjadi tidak tersedia, jangan mengganti barber secara diam-diam. Minta pelanggan memilih barber lain atau tanggal lain dan tampilkan penjelasan.
- Jangan membangun panel pengaturan ketersediaan, audit log, undo, atau notifikasi pada fase prototype.

Model `offDays` hanya untuk prototype. Model exception berbasis rentang waktu dan aturan operasional produksi dijelaskan di `PRD.md`.

## 7. Bahasa dan UI copy

- Semua teks yang terlihat oleh pelanggan menggunakan Bahasa Indonesia yang sederhana, ramah, dan singkat.
- Gunakan sentence case, bukan label huruf kapital semua.
- Tombol menjelaskan tindakan, misalnya `Pilih barber` dan `Konfirmasi booking`.
- Gunakan istilah yang sama untuk tindakan yang sama di semua layar.
- Pesan error dan empty state harus menjelaskan masalah serta langkah berikutnya.
- Jangan menggunakan `Submit` atau `Next` pada UI pelanggan.

## 8. Struktur dan gaya kode

- Gunakan Vue `<script setup>` dan Composition API.
- Satu page component untuk setiap layar di `resources/js/pages/Booking/`.
- Komponen yang digunakan ulang, seperti service option, barber card, time slot, dan step header, ditempatkan di `resources/js/components/`.
- Simpan mock data di `resources/js/data/mock.js`.
- Ikuti struktur, alias, dan pola import yang sudah digunakan repository.
- Hindari duplikasi data dan logika antarhalaman.
- Jangan membuat API palsu atau backend berbasis `localStorage`.
- Jangan menambahkan dependency tanpa kebutuhan yang dapat dijelaskan.
- Jangan menyebarkan nilai warna mentah; gunakan design token dari `DESIGN.md` melalui konfigurasi yang sesuai dengan versi Tailwind terpasang.

### Bentuk data mock

`resources/js/data/mock.js` menyediakan tiga array dengan bentuk stabil:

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

Ketentuan data:
- `price` berupa angka, bukan string berformat.
- `duration` dalam menit.
- `description` singkat dan berbahasa Indonesia.
- `badge` bersifat opsional. Hanya layanan Regular yang memiliki badge `Rekomendasi`.
- Jangan mengubah bentuk data tanpa memeriksa semua komponen yang menggunakannya.

## 9. Aturan perubahan dan Git

Gunakan Conventional Commits. Pesan commit ditulis dalam Bahasa Inggris, singkat (maksimal 72 karakter), menggunakan bentuk imperatif, dan tanpa titik di akhir.

Format:
```text
type(scope): subject

optional body

optional footer
```

Jenis commit:
- `feat`: fitur baru yang terlihat pengguna.
- `fix`: perbaikan bug.
- `docs`: perubahan dokumentasi.
- `style`: perubahan format tanpa perubahan logika.
- `refactor`: perubahan struktur kode tanpa fitur atau perbaikan perilaku.
- `chore`: tooling, dependency, atau konfigurasi.
- `test`: penambahan atau perubahan pengujian.

Contoh:
```text
feat(service): add service selection state
feat(barber): disable unavailable barber cards
fix(time): reset invalid barber selection after date change
docs: align booking prototype documentation
```

Aturan Git:
- Satu commit untuk satu perubahan logis.
- Gunakan branch singkat seperti `feat/...`, `fix/...`, atau `docs/...`.
- Jangan mengerjakan feature langsung di `main`.
- Jangan commit `.env`, `vendor/`, `node_modules/`, atau `public/build/`.
- Jangan amend atau force-push commit yang sudah dipush.
- Pastikan aplikasi atau pemeriksaan yang relevan berhasil sebelum commit. Jika harus menyimpan pekerjaan sementara, gunakan prefix `wip:` dan selesaikan sebelum melanjutkan.

### Aturan commit wajib (AI Agent)

1. Setiap tugas yang mengubah file wajib diakhiri blok "Commit message" sebagai bagian terakhir jawaban. Tanpa blok ini, tugas dianggap belum selesai.
2. Satu perubahan logis = satu pesan commit. Jika tugas berisi beberapa perubahan logis, tulis beberapa pesan commit, satu per perubahan.
3. Tugas yang hanya membaca atau menganalisis tidak perlu pesan commit.
4. Pesan commit ditulis setelah build, lint, dan format check lulus. Jika ada yang gagal, laporkan dan perbaiki dulu.
5. Format: `type(scope): subject`, Bahasa Inggris, imperatif, maks. 72 karakter, tanpa titik di akhir.
6. Agent hanya menuliskan pesan commit. Agent tidak menjalankan `git commit` kecuali diminta.

## 10. Larangan

- Jangan membangun fitur di luar fase aktif tanpa persetujuan.
- Jangan membuat database, migration, autentikasi, panel admin, atau panel barber selama fase prototype.
- Jangan membuat backend palsu dengan `localStorage`.
- Jangan mengarang endpoint atau API yang belum tersedia.
- Jangan menambahkan animasi di luar `DESIGN.md`.
- Jangan menggunakan pola visual kartu SaaS generik berupa kumpulan kartu seragam dengan bayangan abu-abu.
- Jangan menggunakan foto stok barber. Gunakan placeholder sampai foto asli tersedia.
- Jangan menggunakan toggle boolean untuk status ketersediaan barber.
- Jangan mengganti pilihan barber pelanggan secara diam-diam.

## 11. Definition of Done fase prototype

Prototype dinyatakan selesai jika:
- Lima layar customer flow pada `PRD.md` dapat dijangkau dalam urutan yang benar.
- Alur dapat didemonstrasikan menggunakan mock data.
- Pilihan layanan, barber, tanggal, dan jam tercermin dengan benar pada ringkasan.
- State tersedia, terpilih, dan tidak tersedia ditampilkan dengan jelas.
- Tidak ada fitur backend atau panel di luar ruang lingkup prototype.
- Tampilan diperiksa pada lebar 360 px, 390 px, dan 768 px.
- Warna, tipografi, spacing, aksesibilitas, dan copy mengikuti `DESIGN.md`.
- Build dan pemeriksaan yang tersedia pada repository berhasil.
