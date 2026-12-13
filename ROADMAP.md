# hairflystudio Booking — Development Roadmap

## 1. Tujuan roadmap

Dokumen ini menetapkan urutan pengembangan hairflystudio Booking dari prototype customer hingga sistem booking yang siap digunakan operasional.

Roadmap membedakan:
- **Prototype:** validasi tampilan dan alur dengan mock data.
- **Implementasi produksi:** database, aturan booking, autentikasi, panel operasional, dan integrasi yang disetujui.

Jangan mengerjakan fase berikutnya sebelum kriteria fase aktif terpenuhi dan hasil fase sebelumnya ditinjau.

## 2. Prinsip pelaksanaan

1. Selesaikan customer prototype terlebih dahulu karena tujuan awal proyek adalah meminta masukan owner terhadap tampilan dan alur.
2. Jangan membangun autentikasi atau panel admin selama fase prototype.
3. Implementasikan backend berdasarkan alur dan keputusan produk yang sudah divalidasi, bukan berdasarkan asumsi.
4. Bangun aturan slot dan pencegahan double booking di server. UI tidak boleh menjadi satu-satunya pengaman.
5. Pertahankan model ketersediaan barber berbasis exception waktu. Jangan memakai boolean `is_available` permanen.
6. Pecah pekerjaan menjadi perubahan kecil yang dapat diuji dan ditinjau.
7. Setiap perubahan kebutuhan harus tercermin pada `PRD.md`, `DESIGN.md`, atau `AGENTS.md` sesuai jenisnya.

## 3. Ringkasan fase

| Fase | Nama | Hasil utama | Status |
|---|---|---|---|
| 0 | Persiapan dan pemeriksaan proyek | Baseline repository dan konfigurasi terverifikasi | Selesai |
| 1 | Customer booking prototype | Lima layar customer flow dengan mock data | Selesai |
| 2 | Fondasi backend dan database | Skema data dan fondasi Laravel | Sedang dikerjakan |
| 3 | Booking engine dan customer booking nyata | Ketersediaan slot, validasi, dan penyimpanan booking | Direncanakan |
| 4 | Autentikasi dan admin panel | Login admin dan dashboard operasional | Direncanakan |
| 5 | Operasional booking dan barber | Status booking, walk-in, exception barber, dan penanganan booking terdampak | Direncanakan |
| 6 | Riwayat customer dan notifikasi | Pencarian riwayat dan komunikasi booking | Direncanakan |
| 7 | Evaluasi pembayaran, QA, dan deployment | Keputusan integrasi opsional dan rilis | Direncanakan |

Status fase harus diperbarui ketika pekerjaan benar-benar dimulai atau selesai. Jangan menandai fase selesai hanya karena file atau halaman sudah dibuat.

## 4. Rincian fase

### Fase 0 — Persiapan dan pemeriksaan proyek

**Tujuan:** memastikan baseline teknis diketahui sebelum perubahan kode.

Pekerjaan:
- Periksa struktur repository, branch aktif, dan kondisi Git.
- Periksa versi Laravel, PHP, Vue, Inertia, Tailwind CSS, Vite, dan TypeScript dari dependency serta konfigurasi aktual.
- Jalankan instalasi dependency sesuai lockfile yang tersedia.
- Jalankan build dan pemeriksaan bawaan proyek.
- Catat konflik dokumentasi atau konfigurasi yang perlu diputuskan.
- Pastikan cara menjalankan aplikasi lokal terdokumentasi.

Catatan penting:
- Dokumen awal menyebut `@theme` Tailwind v4, tetapi konfigurasi repository yang pernah diperiksa mengindikasikan Tailwind v3. Verifikasi sebelum mengubah token atau konfigurasi. Jangan melakukan upgrade major sebagai efek samping pekerjaan desain.

Kriteria selesai:
- Aplikasi dapat dijalankan secara lokal.
- Versi dependency dan cara build diketahui.
- Tidak ada perubahan major dependency tanpa keputusan eksplisit.
- Konflik konfigurasi yang relevan telah diselesaikan atau dicatat.

### Fase 1 — Customer booking prototype

<badge>Fase aktif</badge>

**Tujuan:** mendapatkan masukan owner terhadap tampilan dan alur customer pada perangkat mobile.

Batasan:
- Mock data saja.
- Tidak ada database, migration, backend booking, autentikasi, admin panel, atau barber panel.
- Tidak ada pembayaran online, OTP, maupun otomatisasi WhatsApp.
- Tombol yang belum berfungsi nyata harus diperlakukan sebagai elemen demonstrasi.

Urutan pekerjaan:
1. Siapkan design tokens, font, layout dasar, header, progress indicator, dan bottom action bar.
2. Buat data mock layanan, barber, dan slot.
3. Buat layar pilih layanan.
4. Buat layar pilih barber, termasuk state barber tidak tersedia.
5. Buat layar pilih tanggal dan jam.
6. Buat layar data diri dan ringkasan.
7. Buat layar konfirmasi dengan kode booking contoh.
8. Hubungkan navigasi dan state antarlayar.
9. Periksa tampilan dan interaksi pada viewport 360 px, 390 px, dan 768 px.
10. Demonstrasikan kepada owner dan catat masukan.

Kriteria selesai:
- Lima layar dapat dijangkau dalam urutan yang benar.
- Data pilihan tetap konsisten di seluruh alur.
- State available, selected, dan unavailable ditampilkan dengan benar.
- Perilaku `offDays` dan `Siapa saja` sesuai `PRD.md`.
- Tampilan mengikuti `DESIGN.md`.
- Build berhasil dan tidak ada error penting pada alur utama.
- Owner telah meninjau prototype atau status persetujuan/masukannya dicatat.

**Gate ke fase 2:** alur dan kebutuhan inti prototype telah ditinjau. Perubahan hasil masukan owner diperbarui di dokumen sebelum backend dirancang.

### Fase 2 — Fondasi backend dan database

**Tujuan:** menyiapkan struktur data produksi setelah alur customer disetujui.

Pekerjaan:
- Tetapkan skema database berdasarkan keputusan produk yang sudah dikonfirmasi.
- Rancang entitas minimal untuk layanan, barber, jam operasional, exception ketersediaan, booking, dan detail customer.
- Tentukan relasi, indeks, constraint, status, timestamp, serta aturan penghapusan data.
- Buat migration dan model Laravel.
- Siapkan seeder untuk data layanan, barber, dan data pengembangan.
- Tentukan strategi penyimpanan nomor WhatsApp dan pencarian riwayat customer.
- Dokumentasikan keputusan arsitektur dan aturan integritas data.

Kriteria selesai:
- Skema dan relasi ditinjau sebelum migration dianggap final.
- Migration dapat dijalankan dari database kosong.
- Seeder menghasilkan data pengembangan yang konsisten.
- Aturan ketersediaan berbasis exception waktu tetap dipertahankan.
- Tidak ada data sensitif atau kredensial yang masuk repository.

**Gate ke fase 3:** model data cukup stabil untuk mendukung perhitungan slot dan penyimpanan booking.

### Fase 3 — Booking engine dan customer booking nyata

**Tujuan:** mengubah prototype menjadi alur booking yang benar-benar tersimpan dan divalidasi server.

Pekerjaan:
- Ambil layanan, barber, jam operasional, dan slot dari backend.
- Implementasikan perhitungan durasi layanan terhadap jam operasional.
- Terapkan exception barber berdasarkan `start_at` dan `end_at`.
- Terapkan aturan `Siapa saja` untuk mencari slot paling awal dari barber yang tersedia.
- Validasi ulang pilihan tanggal, barber, layanan, dan slot di server saat booking dikirim.
- Cegah double booking melalui transaksi dan constraint/locking yang sesuai.
- Simpan data booking dan hasil ringkasan.
- Buat kode booking yang unik.
- Tampilkan hasil berhasil dan gagal secara jelas.
- Tangani slot yang sudah diambil sebelum customer menyelesaikan booking.

Kriteria selesai:
- Booking valid tersimpan di database.
- Booking pada slot yang sama tidak dapat saling menimpa.
- Slot yang tidak tersedia tidak dapat dipesan melalui manipulasi request.
- Harga dan durasi dihitung dari data server, bukan dipercaya dari input browser.
- Kegagalan validasi memberikan pesan yang dapat ditindaklanjuti.

**Gate ke fase 4:** alur booking customer stabil dan dapat diuji dari awal sampai akhir.

### Fase 4 — Autentikasi dan admin panel

**Tujuan:** menyediakan akses aman bagi owner/admin untuk mengelola operasional.

Pekerjaan:
- Gunakan mekanisme autentikasi Laravel yang sesuai dengan starter kit dan versi proyek.
- Sediakan akun admin melalui proses yang dikendalikan owner.
- Jangan menyediakan registrasi admin publik.
- Terapkan middleware dan otorisasi di server; menyembunyikan menu di frontend bukan pengamanan.
- Buat layout admin yang terpisah dari customer booking.
- Buat dashboard dan tampilan jadwal harian.
- Tampilkan booking dengan informasi layanan, customer, barber, tanggal, jam, dan status.
- Batasi akses sesuai peran yang benar-benar diperlukan.

Kriteria selesai:
- Halaman admin hanya dapat diakses pengguna yang terautentikasi dan berwenang.
- Endpoint admin juga dilindungi di server.
- Tidak ada jalur registrasi publik yang dapat membuat akun admin.
- Owner dapat melihat booking dan jadwal harian.
- Tampilan admin dapat digunakan pada ukuran layar yang menjadi target operasional.

**Catatan:** detail role, kebutuhan akun barber, dan hak akses perlu dikonfirmasi sebelum dibuat. Jangan menganggap barber wajib memiliki akun pada rilis awal.

### Fase 5 — Operasional booking dan barber

**Tujuan:** mendukung aktivitas harian toko dan perubahan jadwal tanpa merusak booking yang sudah ada.

Pekerjaan:
- Tambahkan input walk-in.
- Terapkan status booking: booked, done, canceled, dan no-show sesuai alur yang disetujui.
- Tambahkan tindakan `Selesai` untuk mencatat waktu selesai aktual.
- Implementasikan pengelolaan exception ketersediaan barber.
- Hanya owner yang dapat menetapkan exception; barber hanya dapat mengajukan permintaan jika fitur tersebut disetujui.
- Wajibkan alasan perubahan ketersediaan.
- Tampilkan preview booking terdampak sebelum exception disimpan.
- Wajibkan penyelesaian tindakan untuk booking terdampak sebelum penyimpanan.
- Tambahkan undo window, soft delete, riwayat ketersediaan, dan audit log.
- Tangani booking yang sudah ada dengan opsi alihkan barber, minta customer booking ulang, atau batalkan.
- Gunakan status `needs_reschedule`, `reassigned`, dan `canceled_by_shop` bila disetujui pada desain status final.

Kriteria selesai:
- Admin dapat mengelola status booking sesuai izin.
- Perubahan ketersediaan tidak diam-diam menghapus atau mengabaikan booking yang sudah ada.
- Semua perubahan penting tercatat dengan aktor, waktu, alasan, dan nilai perubahan.
- Owner dapat meninjau riwayat perubahan.
- Pengujian mencakup konflik booking dan perubahan exception.

### Fase 6 — Riwayat customer dan notifikasi

**Tujuan:** membantu customer dan owner menelusuri serta mengomunikasikan booking.

Pekerjaan:
- Buat pencarian riwayat booking berdasarkan nomor WhatsApp.
- Tentukan verifikasi yang diperlukan sebelum menampilkan atau mengubah data booking.
- Sediakan alur komunikasi manual melalui tautan WhatsApp dan template pesan.
- Siapkan notifikasi untuk perubahan booking dan ketersediaan jika kebutuhan telah dikonfirmasi.
- Evaluasi otomatisasi WhatsApp secara terpisah, termasuk provider, biaya, persetujuan, dan batasan teknis.

Kriteria selesai:
- Riwayat hanya dapat diakses melalui mekanisme verifikasi yang disetujui.
- Pesan perubahan booking memuat informasi yang benar.
- Kegagalan pengiriman notifikasi tidak merusak data booking.
- Otomatisasi hanya dibangun setelah provider dan kebutuhan operasional diputuskan.

### Fase 7 — Evaluasi pembayaran, QA, dan deployment

**Tujuan:** menyiapkan sistem untuk penggunaan nyata dengan risiko operasional yang terkendali.

Pekerjaan:
- Evaluasi apakah pembayaran online diperlukan. Keputusan awal adalah bayar di tempat menggunakan tunai atau QRIS.
- Jika pembayaran online disetujui, tentukan provider, alur status pembayaran, callback/webhook, refund, dan rekonsiliasi sebelum implementasi.
- Uji alur customer dan admin pada perangkat serta browser target.
- Uji validasi, otorisasi, konflik slot, dan skenario error.
- Periksa keamanan konfigurasi, environment, logging, backup, dan pemulihan database.
- Siapkan deployment, domain, HTTPS, dan proses update aplikasi.
- Siapkan panduan operasional singkat untuk owner.

Kriteria selesai:
- Pengujian utama lulus.
- Tidak ada bug kritis yang diketahui pada alur booking.
- Akses dan data terlindungi sesuai kebutuhan rilis.
- Backup dan prosedur pemulihan telah diuji.
- Owner menyetujui kesiapan operasional.

## 5. Aturan prioritas dan perubahan scope

- Pekerjaan dalam fase aktif memiliki prioritas lebih tinggi daripada ide fase berikutnya.
- Bug yang menghalangi kriteria selesai fase aktif boleh didahulukan.
- Permintaan fitur baru harus diklasifikasikan ke fase yang sesuai.
- Jangan menyelipkan fitur fase berikutnya ke fase aktif tanpa persetujuan dan pembaruan dokumen.
- Jika masukan owner mengubah keputusan produk, perbarui `PRD.md` terlebih dahulu, lalu sesuaikan `DESIGN.md`, `AGENTS.md`, dan roadmap bila terdampak.
- Fitur opsional seperti pembayaran online dan otomatisasi WhatsApp tidak otomatis menjadi kewajiban rilis.

## 6. Cara AI Agent menggunakan roadmap

Sebelum mengerjakan tugas:
1. Baca `AGENTS.md`, `PRD.md`, `DESIGN.md`, dan `ROADMAP.md`.
2. Identifikasi fase aktif.
3. Cocokkan tugas dengan pekerjaan dan kriteria fase tersebut.
4. Jika tugas berada di luar fase aktif, jelaskan alasannya dan jangan mulai implementasi tanpa persetujuan.
5. Pecah pekerjaan menjadi unit kecil.
6. Setelah selesai, jalankan pemeriksaan yang relevan dan laporkan file yang berubah, hasil tes/build, serta pekerjaan yang belum selesai.

## 7. Catatan status

- Fase aktif saat dokumen ini diperbarui: **Fase 1 — Customer booking prototype (Selesai)**. Menunggu persetujuan sebelum memulai Fase 2.
- Fase 0 harus diverifikasi terhadap kondisi repository aktual sebelum implementasi lanjutan.
- Fase berikutnya tetap berstatus direncanakan sampai gate fase sebelumnya terpenuhi.
