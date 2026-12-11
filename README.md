# hairflystudio Booking

Website booking mobile-first untuk hairflystudio, sebuah barbershop yang membutuhkan alur pemesanan layanan secara online. Pelanggan dapat memilih layanan, barber, tanggal, dan jam, kemudian mengisi data diri tanpa perlu membuat akun.

Project ini dikembangkan sebagai aplikasi web single-tenant untuk satu barbershop, bukan platform SaaS.

> **Status pengembangan: Customer Booking Prototype.** Versi saat ini berfokus pada validasi tampilan dan alur menggunakan mock data. Booking belum disimpan sebagai transaksi sungguhan.

## Daftar Isi

- [Gambaran Proyek](#gambaran-proyek)
- [Tujuan](#tujuan)
- [Fitur dan Alur Booking](#fitur-dan-alur-booking)
- [Teknologi](#teknologi)
- [Dokumentasi Proyek](#dokumentasi-proyek)
- [Persiapan Lokal](#persiapan-lokal)
- [Struktur Proyek](#struktur-proyek)
- [Arah Pengembangan](#arah-pengembangan)
- [Batasan Prototype](#batasan-prototype)
- [Kontribusi dan AI Agent](#kontribusi-dan-ai-agent)

## Gambaran Proyek

Saat barbershop ramai, pelanggan dapat menunggu cukup lama sebelum mendapatkan giliran. Pelanggan juga belum tentu mengenal barber berdasarkan nama, sedangkan barber pilihannya mungkin sedang sibuk ketika barber lain tersedia.

hairflystudio Booking dirancang untuk mempermudah proses tersebut melalui website yang dapat dibuka dari tautan di bio Instagram. Pelanggan tidak perlu menginstal aplikasi atau membuat akun.

## Tujuan

### Tujuan prototype

- Memvalidasi tampilan dan alur booking kepada owner.
- Menguji desain mobile-first dengan nuansa visual barbershop cokelat.
- Memperlihatkan proses pemilihan layanan, barber, tanggal, jam, dan pengisian data pelanggan.
- Menjadi dasar evaluasi sebelum backend dan fitur operasional dibangun.

### Target sistem produksi

Setelah prototype ditinjau dan kebutuhan dikonfirmasi, aplikasi direncanakan berkembang menjadi sistem booking dengan database, validasi ketersediaan, pencegahan double booking, serta panel admin untuk operasional.

## Fitur dan Alur Booking

Customer flow terdiri dari empat langkah input dan satu layar konfirmasi:

| Urutan | Layar | Deskripsi |
|---|---|---|
| 1 | Pilih layanan | Melihat layanan, deskripsi, harga, dan durasi. Regular menjadi pilihan awal. |
| 2 | Pilih barber | Memilih barber tertentu atau `Siapa saja` untuk jadwal paling cepat. |
| 3 | Pilih tanggal dan jam | Memilih tanggal dan slot waktu yang tersedia. |
| 4 | Isi data diri | Mengisi nama, nomor WhatsApp, model potongan opsional, dan catatan. |
| 5 | Konfirmasi | Melihat kode booking contoh dan ringkasan pemesanan. |

Pembayaran pada keputusan produk saat ini dilakukan di tempat menggunakan tunai atau QRIS. Pembayaran online belum termasuk ruang lingkup awal.

## Teknologi

| Teknologi | Kegunaan |
|---|---|
| PHP dan Laravel 12 | Backend aplikasi dan routing |
| Vue 3 | Antarmuka dan komponen frontend |
| Inertia.js | Integrasi halaman Laravel dan Vue |
| Tailwind CSS | Styling dan responsive layout |
| Vite | Development server dan build aset |
| TypeScript | Dukungan tipe pada bagian proyek yang menggunakannya |
| MySQL | Database yang direncanakan untuk fase produksi |

Versi dependency yang benar-benar digunakan mengikuti `composer.json`, `package.json`, dan lockfile repository. Periksa konfigurasi aktual sebelum mengubah versi atau menambahkan dependency.

## Dokumentasi Proyek

Dokumen berikut menjadi acuan pengembangan:

| File | Keterangan |
|---|---|
| [`AGENTS.md`](AGENTS.md) | Aturan kerja, batasan, dan instruksi untuk AI Agent. |
| [`PRD.md`](PRD.md) | Kebutuhan produk, keputusan produk, customer flow, dan ruang lingkup. |
| [`DESIGN.md`](DESIGN.md) | Panduan visual, warna, tipografi, komponen, dan aksesibilitas. |
| [`ARCHITECTURE.md`](ARCHITECTURE.md) | Arsitektur prototype dan target produksi, alur data, serta rancangan domain. |
| [`ROADMAP.md`](ROADMAP.md) | Tahapan pengembangan, dependensi, dan kriteria penyelesaian setiap fase. |

Sebelum mengubah kode, AI Agent harus membaca dokumen tersebut dan mengikuti fase aktif di `ROADMAP.md`.

## Persiapan Lokal

### Prasyarat

Pastikan perangkat pengembangan telah memiliki:

- PHP yang memenuhi persyaratan Laravel 12.
- Composer.
- Node.js dan npm.
- Git.

Ekstensi PHP dan versi dependency lainnya mengikuti persyaratan Laravel serta konfigurasi repository.

### Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/nielskibidi/hairflystudio-booking.git
   cd hairflystudio-booking
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Install dependency frontend:

   ```bash
   npm install
   ```

4. Buat file environment. Pada Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   Pada macOS/Linux:

   ```bash
   cp .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

7. Pada terminal terpisah, jalankan Vite:

   ```bash
   npm run dev
   ```

8. Buka alamat lokal yang ditampilkan oleh Laravel, biasanya:

   ```text
   http://127.0.0.1:8000
   ```

> Catatan: langkah di atas merupakan alur setup Laravel standar. Periksa `.env.example`, script pada `package.json`, serta konfigurasi lokal repository. Fase prototype menggunakan mock data dan tidak memerlukan database booking produksi. Jika konfigurasi aplikasi lokal tetap meminta koneksi database, gunakan konfigurasi development yang sesuai tanpa memasukkan kredensial ke repository.

### Build frontend

Untuk membuat build aset frontend:

```bash
npm run build
```

Jalankan pemeriksaan atau test yang tersedia di repository sebelum membuat commit. Jangan commit file `.env`, `vendor/`, `node_modules/`, atau `public/build/`.

## Struktur Proyek

Struktur aktual dapat berkembang mengikuti implementasi. Area kode utama yang digunakan atau direncanakan:

```text
hairflystudio-booking/
├── app/                    # Kode aplikasi Laravel
├── database/               # Migration dan seeder (fase backend)
├── resources/
│   └── js/
│       ├── Components/     # Komponen Vue yang digunakan ulang
│       ├── data/
│       │   └── mock.js     # Data prototype
│       └── Pages/
│           └── Booking/    # Halaman customer booking
├── routes/                 # Definisi route Laravel
├── docs/                   # Dokumentasi tambahan jika digunakan
├── AGENTS.md
├── PRD.md
├── DESIGN.md
├── ARCHITECTURE.md
├── ROADMAP.md
└── README.md
```

Daftar folder di atas menunjukkan area dan arah pengorganisasian, bukan jaminan bahwa semua folder atau file fase berikutnya sudah dibuat. Periksa repository sebelum menambahkan struktur baru.

## Arah Pengembangan

Pengembangan mengikuti fase pada [`ROADMAP.md`](ROADMAP.md):

1. **Persiapan dan pemeriksaan proyek**: memverifikasi baseline, dependency, dan cara menjalankan aplikasi.
2. **Customer booking prototype**: membangun lima layar customer flow dengan mock data.
3. **Fondasi backend dan database**: merancang skema data dan fondasi Laravel.
4. **Booking engine**: membangun perhitungan slot, validasi server, penyimpanan booking, dan pencegahan double booking.
5. **Autentikasi dan admin panel**: menyediakan akses admin/owner dan dashboard operasional.
6. **Operasional booking dan barber**: mengelola status booking, walk-in, exception barber, dan booking terdampak.
7. **Riwayat customer dan notifikasi**: menambahkan pencarian riwayat dan komunikasi booking.
8. **Evaluasi pembayaran, QA, dan deployment**: mengevaluasi kebutuhan pembayaran online dan menyiapkan rilis.

**Fase aktif saat README ini dibuat: Customer booking prototype.** Jangan mengimplementasikan database, autentikasi, panel admin, atau fitur produksi lainnya sebelum fase dan kebutuhan terkait disetujui.

## Batasan Prototype

Hal-hal berikut belum termasuk prototype:

- Database dan migration.
- Penyimpanan booking sungguhan.
- Perhitungan slot dan pencegahan double booking di backend.
- Login, autentikasi, dan otorisasi.
- Panel admin atau panel barber.
- Pembayaran online dan refund.
- OTP dan otomatisasi WhatsApp.
- Pengelolaan atau pembatalan booking yang benar-benar berfungsi.

Kode booking pada layar konfirmasi hanya contoh untuk demonstrasi.

## Kontribusi dan AI Agent

- Ikuti aturan pada [`AGENTS.md`](AGENTS.md).
- Baca `PRD.md`, `DESIGN.md`, `ARCHITECTURE.md`, dan `ROADMAP.md` sebelum mengerjakan perubahan yang relevan.
- Kerjakan hanya scope fase aktif, kecuali ada persetujuan untuk mengubah scope.
- Gunakan branch terpisah untuk setiap perubahan logis; jangan mengerjakan feature langsung di `main`.
- Gunakan Conventional Commits, misalnya:

  ```text
  feat(booking): add customer details screen
  fix(barber): handle unavailable barber selection
  docs: update project roadmap
  ```

- Jalankan build dan pemeriksaan yang relevan sebelum commit.
- Jangan commit secret, file environment, dependency hasil instalasi, atau build output.

---

**Catatan:** Harga, durasi, data barber, jam operasional, dan aturan operasional yang masih berupa contoh harus dikonfirmasi kepada owner sebelum sistem digunakan secara nyata.
