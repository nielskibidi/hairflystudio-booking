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
