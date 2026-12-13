# Architecture — hairflystudio Booking

## 1. Tujuan dokumen

Dokumen ini menjelaskan batas arsitektur aplikasi hairflystudio Booking, pemisahan frontend dan backend, alur data, serta rancangan konseptual untuk fase produksi.

Arsitektur dibagi menjadi dua kondisi:
- **Prototype saat ini:** customer booking flow berbasis Vue dan mock data.
- **Target produksi:** Laravel sebagai backend aplikasi, database relasional, customer booking, dan panel admin.

Jangan membangun komponen target produksi selama fase prototype. Ikuti fase aktif pada `ROADMAP.md`.

## 2. Konteks sistem

hairflystudio Booking adalah aplikasi web single-tenant untuk satu barbershop.

Aktor sistem:
- **Customer:** melihat layanan, memilih barber dan slot, lalu mengirim data booking tanpa akun.
- **Admin/owner:** pada fase produksi, mengelola layanan, barber, jadwal, booking, dan operasional.
- **Barber:** belum ditetapkan sebagai pengguna aplikasi pada rilis awal. Kebutuhan akun dan hak akses barber harus dikonfirmasi sebelum implementasi.

Sistem eksternal yang mungkin digunakan pada fase berikutnya:
- WhatsApp melalui tautan `wa.me` untuk komunikasi manual.
- Payment provider hanya jika pembayaran online disetujui kemudian.
- Maps dan Instagram sebagai tautan informasi pada header customer.

Integrasi eksternal tersebut bukan dependency wajib prototype.

## 3. Teknologi dan tanggung jawab

| Lapisan | Teknologi | Tanggung jawab |
|---|---|---|
| Web server dan backend | Laravel 12 | Routing, validasi server, aturan bisnis, autentikasi admin, akses data |
| Frontend | Vue 3 | Komponen UI, state tampilan, interaksi customer dan admin |
| Bridge halaman | Inertia.js | Mengirim props dari Laravel ke halaman Vue dan menangani navigasi |
| Styling | Tailwind CSS | Layout, responsive styling, dan design tokens |
| Build tooling | Vite | Development server dan bundling aset |
| Database produksi | MySQL (direncanakan) | Penyimpanan layanan, barber, booking, jadwal, dan data operasional |

Versi dependency dan konfigurasi aktual harus diperiksa dari `composer.json`, `package.json`, lockfile, serta konfigurasi repository. Jangan mengasumsikan versi Tailwind berdasarkan sintaks di dokumen.

## 4. Arsitektur prototype

Pada fase prototype, alur customer berjalan di frontend dengan data hardcoded.

```text
Browser Customer
       |
       v
Laravel Route / Inertia
       |
       v
Vue Booking Pages
       |
       +----> Mock data
       |      resources/js/data/mock.js
       |
       v
Customer booking UI
```

Batas prototype:
- Tidak ada database atau migration.
- Tidak ada penyimpanan booking sungguhan.
- Tidak ada autentikasi atau otorisasi.
- Tidak ada panel admin atau barber.
- Tidak ada API booking produksi.
- Kode booking dan hasil konfirmasi hanya data demonstrasi.
- Interaksi lokal hanya digunakan untuk memperlihatkan alur dan state UI.

Struktur frontend yang disarankan:

```text
resources/js/
├── Components/
│   └── Booking/
│       ├── StepHeader.vue
│       ├── BottomActionBar.vue
│       ├── ServiceOption.vue
│       ├── BarberCard.vue
│       ├── DateSelector.vue
│       └── TimeSlot.vue
├── data/
│   └── mock.js
└── Pages/
    └── Booking/
        ├── SelectService.vue
        ├── SelectBarber.vue
        ├── SelectDateTime.vue
        ├── CustomerDetails.vue
        └── Confirmation.vue
```

Nama dan pembagian file merupakan struktur yang disarankan, bukan klaim bahwa seluruh file tersebut sudah ada. Periksa struktur repository sebelum membuat atau memindahkan file.

State prototype:
- Simpan pilihan layanan, barber, tanggal, jam, dan data customer pada state alur booking di sisi frontend.
- Pertahankan pilihan ketika berpindah antarlayar.
- Jangan menggunakan `localStorage` sebagai pengganti backend.
- Ketika tanggal berubah dan barber pilihan menjadi tidak tersedia, tampilkan penjelasan dan minta customer memilih ulang. Jangan mengganti pilihan secara diam-diam.

## 5. Target arsitektur produksi

Setelah prototype disetujui, aplikasi berkembang menjadi arsitektur Laravel monolith dengan Vue/Inertia sebagai UI.

```text
Customer Browser                 Admin Browser
       |                                |
       +---------------+----------------+
                       |
                       v
                 Laravel App
                       |
        +--------------+---------------+
        |              |               |
        v              v               v
   Web/Inertia     Validation &     Authentication
     Routes        Authorization     (Admin)
        |              |               |
        +--------------+---------------+
                       |
                       v
                 Application Logic
                       |
        +--------------+---------------+
        |              |               |
        v              v               v
   Booking Rules   Availability      Admin Operations
                   Rules
        |              |               |
        +--------------+---------------+
                       |
                       v
                 Eloquent Models
                       |
                       v
                    MySQL
```

Prinsip:
- Laravel menjadi sumber kebenaran untuk harga, durasi, ketersediaan, status booking, dan otorisasi.
- Vue bertanggung jawab atas presentasi dan interaksi, bukan keputusan keamanan atau validasi final.
- Inertia menjadi penghubung request halaman antara Laravel dan Vue.
- MySQL menyimpan data produksi.
- Aturan bisnis penting tidak boleh hanya berada di browser.

## 6. Pembagian tanggung jawab aplikasi

### 6.1 Customer UI

Tanggung jawab:
- Menampilkan layanan dan harga dari server.
- Memilih layanan, barber, tanggal, dan jam.
- Mengirim nama dan nomor WhatsApp.
- Menampilkan ringkasan dan hasil booking.
- Menampilkan error validasi dan slot yang sudah tidak tersedia.

Customer tidak memerlukan akun pada keputusan produk saat ini.

### 6.2 Admin UI

Ruang lingkup target:
- Login admin/owner.
- Melihat jadwal dan daftar booking.
- Mengelola layanan dan barber sesuai izin.
- Mengubah status booking.
- Mengelola exception ketersediaan barber.
- Meninjau riwayat perubahan.

Panel admin baru dibangun pada fase 4 dan 5 di `ROADMAP.md`.

### 6.3 Laravel backend

Tanggung jawab:
- Validasi seluruh input.
- Memeriksa harga dan durasi berdasarkan data server.
- Menghitung slot yang tersedia.
- Memeriksa exception barber.
- Mencegah double booking.
- Menyimpan booking dan menghasilkan kode unik.
- Memeriksa autentikasi dan otorisasi admin.
- Mencatat perubahan operasional penting.

### 6.4 Database

MySQL direncanakan sebagai database produksi. Skema final harus ditetapkan pada fase 2 setelah keputusan produk dikonfirmasi.

## 7. Domain model konseptual

Daftar berikut adalah rancangan awal untuk membantu diskusi dan perencanaan fase backend. Ini **bukan** skema migration final. Nama kolom, tipe data, relasi, constraint, dan kebijakan retensi harus ditinjau sebelum implementasi.

| Entitas | Tanggung jawab | Atribut konseptual |
|---|---|---|
| `services` | Daftar layanan yang dapat dipesan | nama, deskripsi, harga, durasi, status aktif |
| `barbers` | Data barber | nama, spesialisasi, foto, status operasional |
| `business_hours` | Jam operasional toko | hari, jam buka, jam tutup |
| `barber_unavailability` | Exception ketidakhadiran barber | barber, mulai, selesai, tipe, alasan, pembuat |
| `bookings` | Data utama booking | kode, customer, layanan, barber, waktu mulai/selesai, harga snapshot, status |
| `booking_status_histories` | Riwayat perubahan status booking | booking, status lama, status baru, aktor, waktu, catatan |
| `audit_logs` | Jejak perubahan operasional penting | aktor, aksi, target, nilai lama/baru, alasan, waktu |

Catatan:
- Detail customer dapat disimpan pada booking atau dipisahkan ke entitas customer setelah kebutuhan riwayat berdasarkan nomor WhatsApp dipastikan.
- Snapshot harga dan durasi pada booking diperlukan agar perubahan harga layanan di masa depan tidak mengubah catatan booking lama.
- Jangan menambahkan tabel akun barber sebelum kebutuhan login barber disetujui.
- Entitas pembayaran tidak diperlukan selama model pembayaran tetap bayar di tempat.
- `booking_status_histories` dan `audit_logs` memiliki tujuan berbeda: riwayat status booking menjelaskan siklus booking, sedangkan audit log mencatat perubahan administratif penting.

## 7.1 Skema fondasi Phase 2 yang sudah diimplementasikan

Tabel dan relasi berikut sudah dibuat pada Phase 2. Skema ini adalah fondasi data, bukan booking engine.

| Tabel | Kolom utama | Relasi |
|---|---|---|
| `services` | `name`, `description`, `price`, `duration`, `is_active` | has many `bookings` |
| `barbers` | `name`, `specialty`, `photo_path`, `is_active` | has many `bookings`, has many `barber_unavailabilities` |
| `business_hours` | `day_of_week`, `open_time`, `close_time` | - |
| `barber_unavailabilities` | `barber_id`, `start_at`, `end_at`, `type`, `reason`, `created_by`, `deleted_at` | belongs to `barber`, belongs to `users` (`created_by`) |
| `customers` | `name`, `phone` (unique) | has many `bookings` |
| `bookings` | `code` (unique), `customer_id`, `service_id`, `barber_id`, `start_at`, `end_at`, `price`, `duration`, `status` | belongs to `customer`, `service`, `barber`; has many `booking_status_histories` |
| `booking_status_histories` | `booking_id`, `old_status`, `new_status`, `actor_id`, `actor_role`, `note` | belongs to `booking`, belongs to `users` (`actor`) |
| `audit_logs` | `actor_id`, `actor_role`, `action`, `target`, `old_value`, `new_value`, `reason`, `ip`, `user_agent` | belongs to `users` (`actor`) |

Aturan integritas data:
- Harga dan durasi disnapshot pada `bookings.price` dan `bookings.duration`.
- Ketersediaan barber memakai rentang waktu pada `barber_unavailabilities`, bukan boolean `is_available`.
- `barbers` tidak memiliki kolom `is_available`.
- Nomor WhatsApp dinormalisasi dan unik pada `customers.phone`.
- Soft delete dipakai pada `barber_unavailabilities`.
- Status booking disimpan sebagai string agar transisi final dapat disempurnakan saat Phase 5.

## 8. Aturan domain booking

### 8.1 Harga dan durasi

- Customer memilih `service_id`, bukan mengirim harga yang dipercaya backend.
- Backend mengambil harga dan durasi dari data layanan.
- Booking menyimpan snapshot harga dan durasi saat booking dibuat.
- Durasi layanan menjadi input perhitungan waktu selesai dan konflik slot.

### 8.2 Ketersediaan barber

- Barber tersedia secara default selama jam operasional, kecuali ada exception.
- Gunakan exception dengan `start_at` dan `end_at`, bukan boolean `is_available` permanen.
- Prototype hanya menggunakan `offDays` untuk demonstrasi UI.
- Sistem produksi harus memeriksa exception dan booking yang sudah ada pada rentang waktu yang diminta.
- Aturan buffer antarbooking belum ditetapkan dan harus dikonfirmasi sebelum implementasi.

### 8.3 Pemilihan `Siapa saja`

- Backend mencari slot paling awal dari barber yang tersedia.
- Barber yang memiliki exception atau konflik booking tidak boleh ditawarkan untuk slot tersebut.
- Respons harus mengembalikan barber dan waktu yang benar-benar dapat dipesan.
- Aturan tie-break jika beberapa barber memiliki slot paling awal yang sama perlu ditetapkan saat implementasi.

### 8.4 Pencegahan double booking

- Validasi ketersediaan di server saat customer meminta slot.
- Validasi ulang saat customer mengirim booking.
- Gunakan transaksi database dan mekanisme locking/constraint yang sesuai untuk mencegah dua request mengambil slot yang sama.
- Jangan mengandalkan status slot dari halaman yang mungkin sudah kedaluwarsa.
- Jika slot sudah diambil, kembalikan error yang meminta customer memilih slot lain.

### 8.5 Status booking

Status awal yang tercantum dalam kebutuhan operasional:
- `booked`
- `done`
- `canceled`
- `no_show`

Status tambahan yang diusulkan untuk perubahan dari pihak toko:
- `needs_reschedule`
- `reassigned`
- `canceled_by_shop`

Status final dan transisi yang diizinkan harus diputuskan sebelum membangun panel operasional. Jangan membiarkan frontend mengubah status secara bebas.

## 9. Alur request produksi

### 9.1 Membuat booking

```text
Customer
   |
   v
Meminta layanan, barber, tanggal
   |
   v
Laravel mengambil data layanan dan jadwal
   |
   v
Availability rules menghitung slot
   |
   v
Customer memilih slot dan mengisi data
   |
   v
POST booking request
   |
   v
Validasi server + cek konflik ulang
   |
   v
Database transaction
   |
   +---- slot konflik ----> Kembalikan error, minta pilih slot lain
   |
   v
Simpan booking + kode unik
   |
   v
Kirim hasil booking ke halaman konfirmasi
```

### 9.2 Mengubah ketersediaan barber

```text
Admin/Owner
    |
    v
Memilih barber dan rentang waktu
    |
    v
Laravel memeriksa otorisasi dan alasan
    |
    v
Tampilkan booking yang terdampak
    |
    v
Admin menyelesaikan tindakan untuk setiap booking
    |
    v
Simpan exception dan perubahan booking
    |
    v
Catat audit log
    |
    v
Tampilkan hasil dan sediakan undo sesuai aturan
```

Alur kedua merupakan target fase operasional, bukan fitur prototype.

## 10. Keamanan dan privasi

Persyaratan target produksi:
- Semua validasi penting dilakukan di server.
- Semua route dan aksi admin dilindungi autentikasi serta otorisasi server-side.
- Tidak ada registrasi admin publik.
- Password dikelola melalui mekanisme hashing Laravel.
- CSRF protection dan validasi request mengikuti mekanisme Laravel.
- Jangan mengekspos data customer yang tidak diperlukan ke halaman publik.
- Batasi akses riwayat booking berdasarkan mekanisme verifikasi yang disetujui.
- Jangan menaruh secret, kredensial, atau data pribadi nyata di repository.
- Catat aksi admin penting tanpa memasukkan data sensitif yang tidak diperlukan ke log.
- Terapkan HTTPS pada deployment.

Detail masa simpan data customer, penghapusan data, dan mekanisme verifikasi riwayat belum ditetapkan. Konfirmasikan sebelum rilis produksi.

## 11. Integrasi eksternal

| Integrasi | Keputusan saat ini | Catatan |
|---|---|---|
| Google Maps | Tautan keluar | Tidak memerlukan backend pada prototype |
| Instagram | Tautan keluar | Tidak memerlukan backend pada prototype |
| WhatsApp | Manual melalui `wa.me` pada fase berikutnya | Otomatisasi belum disetujui |
| Pembayaran online | Tidak termasuk keputusan awal | Bayar di tempat menggunakan tunai atau QRIS |
| Email / OTP | Tidak termasuk | Jangan menambahkan tanpa kebutuhan yang disetujui |

## 12. Struktur kode target

Struktur berikut adalah arah pengorganisasian, bukan kewajiban untuk membuat semua folder sekarang. Ikuti konvensi Laravel dan repository yang ada.

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Booking/
│   │   └── Admin/
│   ├── Requests/
│   └── Middleware/
├── Models/
└── Services/
    ├── Booking/
    └── Availability/

resources/js/
├── Components/
│   ├── Booking/
│   └── Admin/
├── Pages/
│   ├── Booking/
│   └── Admin/
└── data/
    └── mock.js   # hanya selama prototype; hapus saat tidak diperlukan

database/
├── migrations/
└── seeders/

routes/
├── web.php
└── ...
```

Jangan membuat lapisan service atau abstraksi hanya demi memenuhi diagram. Tambahkan kelas ketika tanggung jawab dan kompleksitas domain memang membutuhkannya.

## 13. Keputusan arsitektur yang belum final

Hal berikut perlu diputuskan sebelum fase terkait:
- Versi dan konfigurasi dependency aktual, terutama Tailwind CSS.
- Skema final customer dan booking.
- Aturan buffer antarbooking.
- Batas pemesanan ke depan dan aturan pembatalan/perubahan.
- Apakah barber memerlukan akun.
- Detail role dan hak akses admin.
- Verifikasi untuk melihat riwayat booking berdasarkan nomor WhatsApp.
- Masa simpan dan penghapusan data customer.
- Apakah otomatisasi WhatsApp diperlukan.
- Apakah pembayaran online diperlukan.

## 14. Hubungan dengan dokumen lain

- `AGENTS.md`: aturan yang harus diikuti AI Agent.
- `PRD.md`: kebutuhan, keputusan produk, customer flow, dan ruang lingkup.
- `DESIGN.md`: sistem visual dan perilaku komponen UI.
- `ROADMAP.md`: urutan fase dan kriteria untuk berpindah fase.
- `ARCHITECTURE.md` ini: batas teknis dan rancangan struktur sistem.

Jika keputusan produk berubah, perbarui `PRD.md` terlebih dahulu. Setelah itu perbarui dokumen arsitektur dan dokumen lain yang terdampak.
