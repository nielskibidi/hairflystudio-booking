# Progress — hairflystudio Booking

## Fase Aktif

Fase 2 — Fondasi backend dan database (Sedang dikerjakan)

## Status per Fase

| Fase | Nama | Status |
|------|------|--------|
| 0 | Persiapan dan pemeriksaan proyek | Selesai |
| 1 | Customer booking prototype | Selesai |
| 2 | Fondasi backend dan database | Sedang dikerjakan |
| 3 | Booking engine dan customer booking nyata | Belum dimulai |
| 4 | Autentikasi dan admin panel | Belum dimulai |
| 5 | Operasional booking dan barber | Belum dimulai |
| 6 | Riwayat customer dan notifikasi | Belum dimulai |
| 7 | Evaluasi pembayaran, QA, dan deployment | Belum dimulai |

## Selesai

- [x] Phase 1: Customer booking prototype (5 layar, 8 komponen reusable, mock data, composable) — commit `b3a0660`
- [x] Final UI refinement Fase 1: font Google Sans Flex konsisten, jam operasional diperbarui, alignment halaman datetime, ikon sosial di header — commit (pending)
- [x] fix: tombol konfirmasi booking pada CustomerDetails (canConfirm) — commit (pending)
- [x] docs: path huruf kecil di AGENTS.md (pages/, components/) — commit (lihat riwayat)
- [x] docs: aturan commit wajib baru di AGENTS.md §9 — commit (lihat riwayat)
- [x] fix: tanggal lokal, mock data dinamis, perilaku reset barber — commit (lihat riwayat)
- [x] docs: buat progress.md — commit (lihat riwayat)

## Sedang Dikerjakan

(Tidak ada)

## Belum Dikerjakan

- [ ] Phase 2: Fondasi backend dan database (menunggu persetujuan)
- [ ] Phase 3: Booking engine dan customer booking nyata
- [ ] Phase 4: Autentikasi dan admin panel
- [ ] Phase 5: Operasional booking dan barber
- [ ] Phase 6: Riwayat customer dan notifikasi
- [ ] Phase 7: Evaluasi pembayaran, QA, dan deployment

## Temuan Terbuka

| # | Masalah | File Terkait | Tingkat | Status |
|---|---------|-------------|---------|--------|
| 1 | Ketidaksesuaian path huruf kapital di AGENTS.md | `AGENTS.md` §8 | Tinggi | Selesai (diperbaiki) |
| 2 | Mock data slot hanya 2 hari | `resources/js/data/mock.js` | Sedang | Selesai (dibuat dinamis, 7 hari) |
| 3 | `toISOString()` UTC untuk tanggal hari ini | `SelectDateTime.vue` | Sedang | Selesai (diganti tanggal lokal) |
| 4 | Barber di-reset diam-diam saat tanggal berubah | `useBookingFlow.ts`, `SelectDateTime.vue` | Tinggi | Selesai (pesan ditampilkan sebelum reset) |
| 5 | Barber tidak tersedia tidak ditandai di SelectBarber pada kunjungan pertama | `SelectBarber.vue` | Rendah | Selesai (pakai tanggal default hari ini) |
| 6 | Tombol demo Confirmation menggunakan `alert()` | `Confirmation.vue` | Rendah | Dipertahankan (sesuai keputusan) |
| 7 | Pesan "tidak masuk" tidak tampil pada initial load | `SelectDateTime.vue` | Rendah | Selesai (watch dengan immediate: true) |

## Keputusan Terbaru (Revisi Prototype)

- Model potongan (chip) dan catatan tambahan dihapus dari layar 4. Customer menyampaikan model potongan langsung ke barber.
- `Siapa saja` menjadi pilihan default di layar Pilih barber.
- Nomor WhatsApp: hanya angka, diawali 08, panjang 10–13 digit (batas tegas, kurang/lebih ditolak), tampil dengan spasi tiap 4 angka, keyboard angka di HP.
- Kartu layanan dan barber: ukuran sama besar, nama semibold, tidak bergeser saat dipilih (ring inset).
- Komponen StyleChips dihapus (Commit 5).
- Warna muted diperbarui dari #8C7A68 ke #706050 (WCAG AA compliant).
- Kursor nomor WhatsApp dapat melompat ke akhir saat edit di tengah angka: diterima untuk prototype.
- Customer booking hanya tema terang (tidak mengikuti dark mode sistem). Teks sekunder memakai token mutedText (#706050).

## Temuan Penyebab Revisi

- Card bergeser saat dipilih: border 1 px → border-2 mengubah ukuran isi.
- Judul menyatu dengan keterangan: nama dan deskripsi tanpa perbedaan weight yang cukup.
- Placeholder hitam pekat: warna placeholder sama dengan teks input.

## Langkah Berikutnya

- Menunggu persetujuan untuk memulai Phase 2: Fondasi backend dan database.
- Review prototype oleh owner sebelum backend dirancang.