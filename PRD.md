# Product Requirements Document — hairflystudio Booking

## 1. Gambaran umum

hairflystudio saat ini menggunakan Instagram dan Linktree untuk menampilkan informasi kontak, tetapi belum memiliki sistem booking. Ketika barbershop ramai, pelanggan dapat menunggu sekitar 30 menit hingga 1 jam atau lebih. Pelanggan baru juga belum tentu mengenal barber berdasarkan nama, sementara barber pilihan mereka mungkin sedang sibuk ketika barber lain tersedia.

hairflystudio Booking adalah website mobile yang memungkinkan pelanggan memilih layanan, barber, tanggal, dan jam, kemudian memperoleh kode booking. Website dibuka melalui tautan di bio Instagram sehingga pelanggan tidak perlu memasang aplikasi.

Produk ini ditujukan untuk satu barbershop dan bukan platform SaaS.

## 2. Tujuan prototype

Prototype bertujuan untuk:
- Memperlihatkan tampilan dan alur booking kepada owner melalui perangkat mobile.
- Menguji arah visual bernuansa cokelat.
- Menguji alur customer booking dari pemilihan layanan sampai konfirmasi.

Prototype **bukan** sistem booking produksi dan belum memproses transaksi atau menyimpan booking sungguhan.

## 3. Pengguna dan ruang lingkup

| Pengguna | Akun | Prototype |
|---|---|---|
| Customer | Tidak perlu akun; mengisi nama dan nomor WhatsApp | Termasuk |
| Admin / owner | Login | Tidak termasuk |
| Barber | Login | Tidak termasuk |

Tidak ada registrasi atau login customer.

## 4. Keputusan produk

Keputusan berikut menjadi acuan selama implementasi, kecuali diubah melalui revisi dokumen:

- **Mobile web first.** Desktop tetap dapat digunakan, tetapi bukan fokus desain awal.
- **Tanpa login customer.** Identitas customer menggunakan nama dan nomor WhatsApp.
- **Tanpa landing page terpisah.** Halaman booking menjadi halaman utama, dengan header kecil berisi nama, jam operasional, dan tautan Maps serta Instagram.
- **Layanan wajib dipilih.** Regular menjadi pilihan awal agar customer dapat melanjutkan dengan cepat.
- **Harga dan durasi layanan.** Harga ditampilkan kepada customer. Durasi digunakan pada sistem produksi untuk menghitung slot.
- **Pembayaran.** Booking tidak memerlukan pembayaran di website. Pembayaran dilakukan di tempat menggunakan tunai atau QRIS. Tidak ada pembayaran online pada ruang lingkup awal.
- **Pilihan barber.** `Siapa saja` menjadi pilihan default pada layar Pilih barber agar customer dapat melanjutkan dengan cepat. Customer juga dapat memilih barber tertentu untuk mendapatkan jadwal paling cepat.
- **Ketersediaan barber.** Barber tersedia secara default. Ketidakhadiran dicatat sebagai exception berdasarkan tanggal dan rentang waktu, bukan toggle status permanen.
- **Nomor WhatsApp.** Hanya angka, diawali `08`, panjang 10–13 digit (batas bawah dan atas tegas). Kurang dari 10 digit: error "Nomor terlalu pendek. Minimal 10 angka ya." Lebih dari 13 digit: digit ke-14 tidak bisa diketik; jika ditempel lebih dari 13 digit, tampilkan error "Nomor terlalu panjang. Maksimal 13 angka ya." (tidak dipotong diam-diam). Awalan bukan 08 atau karakter tidak valid: error "Nomor WhatsApp belum benar. Cek lagi ya." Ditampilkan dengan spasi setiap 4 angka (contoh `0812 3456 7890`). Menggunakan keyboard angka pada perangkat mobile.
- **Kartu layanan dan barber.** Semua kartu memiliki ukuran sama besar. Nama layanan dan nama barber menggunakan font semibold. State terpilih tidak mengubah ukuran kartu; tampilan terpilih memakai ring inset (`ring-1 ring-inset ring-brass`) dengan border tetap 1 px.

## 5. Customer booking flow

Flow terdiri dari empat langkah input dan satu layar hasil konfirmasi. Dengan demikian, terdapat lima layar, tetapi indikator progres hanya menghitung empat langkah sebelum konfirmasi.

### Layar 1 — Pilih layanan

- Header kecil: nama/logo `hairflystudio`, jam operasional, tombol Maps, dan Instagram.
- Daftar layanan dengan nama, deskripsi singkat, harga, dan perkiraan durasi.
- `Regular` dipilih secara default.
- Tombol bawah: `Pilih barber`.

### Layar 2 — Pilih barber

- `Siapa saja` menjadi pilihan default dengan keterangan `Jadwal paling cepat`.
- Tampilkan setiap barber menggunakan placeholder foto, nama, dan spesialisasi.
- Barber yang tidak tersedia tetap ditampilkan dalam keadaan disabled.
- Tombol bawah: `Pilih jam`.

### Layar 3 — Pilih tanggal dan jam

- Pemilih tanggal horizontal untuk tujuh hari berikutnya.
- Tampilkan slot waktu dengan state tersedia, dipilih, dan tidak tersedia.
- Jika customer memilih `Siapa saja`, tampilkan gabungan slot barber yang tersedia.
- Tombol bawah: `Isi data diri`.

### Layar 4 — Isi data diri

- Input nama.
- Input nomor WhatsApp (keyboard angka, hanya angka, diawali 08, panjang 10–13 digit tegas, ditampilkan dengan spasi setiap 4 angka, error saat kurang/lebih/awalan salah).
- Ringkasan layanan, barber, tanggal, jam, dan harga.
- Tombol bawah: `Konfirmasi booking`.
- Caption kecil di bawah form: `Model potongan bisa kamu sampaikan langsung ke barber ya.`

### Layar 5 — Booking dikonfirmasi

- Tampilkan kode booking contoh, misalnya `HF-4821`.
- Tampilkan ringkasan layanan, barber, tanggal, jam, dan total harga.
- Tampilkan keterangan `Bayar di tempat (tunai atau QRIS).`
- Tombol `Kirim ke WhatsApp` dan `Lihat atau ubah booking` hanya berupa elemen demonstrasi pada prototype dan belum menjalankan integrasi atau pengelolaan booking sungguhan.

## 6. Data contoh prototype

Harga dan durasi di bawah merupakan data contoh dan perlu dikonfirmasi owner sebelum digunakan pada sistem produksi.

| Layanan | Deskripsi | Harga | Durasi |
|---|---|---:|---:|
| Regular | Potong, cuci, hair tonic, styling | Rp60.000 | 30 menit |
| Executive | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C | Rp110.000 | 60 menit |
| Executive Masker | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker | Rp150.000 | 75 menit |
| Shaving Head | Foam, shaving, handuk H/C | Rp100.000 | 30 menit |
| Shaving | Foam, shaving, handuk H/C, scrub | Rp60.000 | 20 menit |
| Full service | Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut | Rp170.000 | 90 menit |

Data barber:
- Gunakan empat barber placeholder dengan nama depan dan satu spesialisasi.
- Gunakan placeholder foto sampai foto asli tersedia.
- Data prototype menggunakan `offDays`, yaitu array tanggal berformat ISO `YYYY-MM-DD`.
- Jam operasional contoh: Sen–Kam dan Min 07.00–22.00, Jum 13.00–22.00, Sab 07.00–18.00.
- Sebagian slot dapat ditandai tidak tersedia untuk memperlihatkan state UI.

Bentuk data mock dan contoh implementasinya ditetapkan di `AGENTS.md`.

## 7. Di luar ruang lingkup prototype

Hal-hal berikut tidak boleh dibangun pada fase prototype:
- Database dan migration.
- Logika ketersediaan slot yang terhubung ke database.
- Pencegahan double booking di backend.
- Panel admin dan panel barber.
- Login dan autentikasi.
- Pembayaran online atau pemrosesan pembayaran QRIS.
- Refund.
- Otomatisasi WhatsApp dan OTP.
- Halaman pengelolaan atau pembatalan booking yang benar-benar berfungsi.
- Review, loyalty, dan laporan.
- Layout khusus desktop.

## 8. Roadmap implementasi

Urutan fase, dependensi, dan kriteria penyelesaian dijelaskan di `ROADMAP.md`. Ringkasan arah pengembangan setelah prototype:

1. Menyelesaikan dan mendapatkan persetujuan prototype customer.
2. Membangun database dan logika booking serta slot.
3. Membangun autentikasi dan panel admin untuk operasional.
4. Menambahkan pengelolaan status booking dan pencatatan waktu selesai.
5. Menambahkan riwayat customer berdasarkan nomor WhatsApp.
6. Mengevaluasi integrasi pembayaran online sebagai fitur opsional.

Jangan menganggap seluruh fitur fase berikutnya otomatis disetujui untuk implementasi. Periksa keputusan dan kriteria di `ROADMAP.md` sebelum memulai setiap fase.

## 9. Aturan ketersediaan barber

Bagian ini menetapkan model yang harus dipertahankan oleh prototype agar implementasi berikutnya tidak terkunci pada model data yang keliru.

### 9.1 Model data produksi (belum dibangun pada prototype)

- Barber tersedia secara default.
- Jangan menyimpan `is_available` sebagai status boolean permanen.
- Ketidakhadiran dicatat sebagai exception berdasarkan waktu.
- Bentuk tabel konseptual:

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
- Ketersediaan dijawab melalui query: apakah ada exception yang mencakup barber pada tanggal dan waktu yang diminta?
- Tidak diperlukan scheduler atau cron untuk membalik status ketersediaan setelah rentang waktu berakhir.
- Batas maksimum durasi exception, misalnya 14 hari, perlu ditetapkan agar kesalahan input dapat terdeteksi. Pengecualian memerlukan persetujuan owner.

### 9.2 Perilaku customer

- Barber dengan exception aktif pada tanggal yang dipilih tetap ditampilkan, tetapi disabled.
- Label prototype: `Tidak masuk hari ini`.
- Barber yang disabled tidak memiliki border brass, check mark, atau interaksi keyboard.
- `Siapa saja` mengecualikan barber yang tidak tersedia.
- Jika semua barber tidak tersedia, tampilkan: `Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.`
- Jika customer memilih barber tertentu lalu mengganti tanggal ke tanggal ketika barber tersebut tidak tersedia, jangan mengganti barber secara diam-diam. Tampilkan pesan yang menjelaskan masalah dan minta customer memilih barber atau tanggal lain. Pilihan barber yang tidak valid harus di-reset setelah pesan ditampilkan.

### 9.3 Pengamanan panel admin (fase berikutnya)

- Hanya owner yang dapat menetapkan ketidakhadiran barber.
- Barber hanya dapat mengajukan permintaan.
- Alasan wajib diisi.
- Sebelum menyimpan, tampilkan booking yang terdampak, misalnya `Ada 3 booking terdampak`.
- Jika ada booking terdampak, admin harus memilih tindakan untuk setiap booking sebelum exception disimpan: alihkan barber, minta customer booking ulang, atau batalkan.
- Sediakan jendela undo sekitar 10 detik setelah penyimpanan.
- Gunakan soft delete dan halaman riwayat ketersediaan per barber.
- Catat perubahan dalam audit log:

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

- Owner menerima pemberitahuan setiap kali ada perubahan ketersediaan.

### 9.4 Penanganan booking yang sudah ada

- Booking baru harus dicegah untuk barber yang sedang tidak tersedia.
- Booking yang sudah dibuat harus ditangani dengan salah satu tindakan: alihkan ke barber lain pada jam yang sama, minta customer booking ulang, atau batalkan dengan pesan yang jelas.
- Status yang diusulkan untuk membedakan perubahan dari pihak toko:
  - `needs_reschedule`
  - `reassigned`
  - `canceled_by_shop`
- Pada tahap awal, pemberitahuan dapat dilakukan secara manual dengan membuka `wa.me` beserta template pesan. Otomatisasi dapat dievaluasi kemudian.

### 9.5 Batas prototype

Tidak satu pun fitur pada bagian 9.1–9.4 dibangun pada prototype. Prototype hanya menggunakan `offDays` di `mock.js` untuk mendemonstrasikan barber disabled dan pengecualian barber tidak tersedia dari pilihan `Siapa saja`.

## 10. Pertanyaan yang masih perlu dikonfirmasi

Hal-hal berikut belum ditetapkan secara final dan tidak boleh diisi dengan asumsi tanpa konfirmasi:
- Harga dan durasi final setiap layanan.
- Daftar barber, spesialisasi, dan foto asli.
- Jam operasional dan hari libur toko yang sebenarnya.
- Aturan buffer antarbooking, jika diperlukan.
- Batas pemesanan ke depan dan aturan pembatalan/perubahan booking.
- Apakah pembayaran online benar-benar diperlukan setelah sistem dasar berjalan.
