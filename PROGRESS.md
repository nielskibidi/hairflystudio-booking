# Progress — hairflystudio Booking

## Fase Aktif

Fase 1 — Customer booking prototype (Selesai)

## Status per Fase

| Fase | Nama | Status |
|------|------|--------|
| 0 | Persiapan dan pemeriksaan proyek | Selesai |
| 1 | Customer booking prototype | Selesai |
| 2 | Fondasi backend dan database | Belum dimulai |
| 3 | Booking engine dan customer booking nyata | Belum dimulai |
| 4 | Autentikasi dan admin panel | Belum dimulai |
| 5 | Operasional booking dan barber | Belum dimulai |
| 6 | Riwayat customer dan notifikasi | Belum dimulai |
| 7 | Evaluasi pembayaran, QA, dan deployment | Belum dimulai |

## Selesai

- [x] Phase 1: Customer booking prototype (5 layar, 8 komponen reusable, mock data, composable) — commit `b3a0660`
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

## Keputusan

- Path di AGENTS.md diubah ke huruf kecil (`pages/`, `components/`).
- Mock data slot dibuat dinamis: 7 hari ke depan mulai hari ini (tanggal lokal).
- offDays Bima relatif terhadap hari ini.
- Barber tidak di-reset diam-diam; pesan ditampilkan sebelum reset.
- SelectBarber menandai barber tidak tersedia menggunakan tanggal default hari ini.
- `alert()` di Confirmation dipertahankan.

## Langkah Berikutnya

- Menunggu persetujuan untuk memulai Phase 2: Fondasi backend dan database.
- Review prototype oleh owner sebelum backend dirancang.