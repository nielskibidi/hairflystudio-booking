# Phase 3 — Booking Engine End-to-End

## Context

- Phase 0–2 **Done** (terverifikasi: 8 migrations custom, 9 models, seeders, 17 test, `migrate:fresh --seed` OK di MySQL).
- Phase 3 **In progress** — 3A selesai: `SlotAvailabilityService` (jam buka, durasi service, exception `start_at/end_at`, aturan Siapa saja, cek tumpang tindih), endpoint read `GET /booking/slots|services|barbers`, 5 test (`SlotAvailabilityTest`).
- **Gap yang tersisa:**
  1. Tidak ada endpoint **submission** booking (POST), booking code, anti double-booking via transaksi/locking.
  2. Frontend masih **100% mock data** (`useBookingFlow.ts`, `SelectService.vue`, `SelectBarber.vue`, `SelectDateTime.vue`, `Confirmation.vue` import dari `@/data/mock`). Endpoint backend belum dipakai halaman manapun.
- **Konflik dokumen** yang harus disinkronkan (AGENTS.md §3): `AGENTS.md` §2 masih "Phase 2 in progress" vs `ROADMAP.md` §7 "Phase 2 COMPLETE". `PROGRESS.md` punya referensi commit salah (`e776b2c` → seharusnya `98ba547`) dan bagian Next steps basi.

**Tujuan:** Phase 3 tuntas — booking tersimpan di database, divalidasi & dihitung dari server, frontend memakai data backend, dokumen konsisten.

## Keputusan

- **Scope:** Phase 3 end-to-end (backend submission + wiring frontend + sinkron dokumen). Bukan lompat ke Phase 4.
- **Booking code:** format `HF-####` (contoh PRD `HF-4821`), unik, retry saat collision.
- **Sumber data frontend:** ganti dari `@/data/mock` ke endpoint backend yang sudah ada; tambah endpoint bila perlu (mis. daftar barber per tanggal).
- **Harga & durasi:** selalu dari data server (Service), tidak pernah dipercaya dari input browser.
- **Mock data:** dipertahankan sebagai file sampai wiring selesai, lalu boleh dihapus di akhir (bukan blokir).

## Tugas (urutan)

### 3B — Backend submission

1. **BookingController@store** (`POST /booking`):
   - Validasi: `date`, `service_id`, `barber_id` (nullable = Siapa saja), `time`/`start_at`, `name`, `phone` (digits only, mulai `08`, panjang 10–13 — sesuai keputusan di PROGRESS.md).
   - Re-validate di server: ambil Service & Barber dari DB, hitung ulang slot via `SlotAvailabilityService`; pastikan slot yang dipilih benar-benar tersedia untuk tanggal/barber/tsb itu.
   - Siapa saja: tetapkan barber available pertama (sudah ditangani service).
   - Bungkus dalam `DB::transaction` + `lockForUpdate` pada cek tumpang tindih booking barber untuk cegah double-booking.
   - Upsert `Customer` dari nomor WhatsApp ternormalisasi.
   - Generate `Booking.code` unik `HF-####` (retry pada collision; pastikan ada unique index di kolom `code`).
   - Simpan `Booking` (price & duration dari Service server).
   - Response: sukses → redirect Inertia ke Confirmation dengan kode booking; gagal → pesan error yang actionable (mis. "Slot sudah terisi, pilih waktu lain").
2. **Route** `POST /booking` di `routes/web.php` (di luar prefix read-only yang ada).
3. ~~Cek/unique index~~ **Sudah terpenuhi**: `bookings.code` sudah `->unique()` dan ada index `['barber_id','start_at','end_at']` (migration `2026_12_13_070005`). Tidak perlu migration baru.
4. **Test** (`tests/Feature/Booking/`):
   - Booking valid tersimpan (start_at/end_at/price/duration benar).
   - Slot sama tidak bisa ditimpa (double-booking ditolak).
   - Slot unavailable ditolak walau request dimanipulasi.
   - Harga/durasi dari server, bukan input browser.
   - Barber exception (`start_at/end_at`) memblokir slot yang bentrok.
   - Validasi phone gagal → pesan actionable.

### 3C — Wiring frontend

5. **SelectService.vue** → fetch `GET /booking/services`.
6. **SelectBarber.vue** → fetch barber + tandai yang off per tanggal (tambah endpoint/aplikasi bila perlu data `offDays`/unavailability dari backend).
7. **SelectDateTime.vue** → fetch `GET /booking/slots` (date+service+barber).
8. **CustomerDetails.vue** → submit `POST /booking`; tampilkan sukses/gagal.
9. **Confirmation.vue** → tampilkan kode booking asli dari server (ganti contoh `HF-4821`).
10. Tangani slot yang terisi saat customer mengisi form (refresh slot / beri pesan).
11. `useBookingFlow.ts` → ubah sumber data dari mock ke fetch backend.

### Docs sync

12. `AGENTS.md` §2: Phase 2 → Done, Phase 3 → In progress.
13. `ROADMAP.md` §3 tabel: Phase 2 "In progress" → "Done" (konsisten dengan §7).
14. `PROGRESS.md`: perbaiki referensi commit (`e776b2c` → `98ba547`), update checklist Done/In-progress, refresh Next steps.

## Skills wajib (AGENTS.md)

- `ui-ux-pro-max` + `anti-slop` + `modern-web-guidance` saat menyentuh UI/kondisi sukses-gagal & wiring tampilan.

## Validation

- `php artisan test` (semua test lama + baru lulus).
- `npm run build` sukses; `npx vue-tsc --noEmit` (typecheck) sukses; `npm run lint` & `npm run format:check` bersih.
- Alur end-to-end manual: pilih service → barber → tanggal → jam → isi detail → submit → booking tersimpan & kode muncul.

## Risks / catatan

- ~~Unique index `bookings.code`~~ sudah ada (terverifikasi). Tinggal pastikan logic retry code tetap aman terhadap race.
- **Data barber off-day** untuk SelectBarber belum punya endpoint; tentukan bentuk (filter per tanggal di server atau kirim daftar unavailability) saat 3C.
- **Anti double-booking** hanya read-check di 3A; submission WAJIB pakai transaksi + `lockForUpdate` (3B) — ini kunci completion criteria Phase 3.
- Jangan lompat ke Phase 4 sebelum gate Phase 3 (booking stabil end-to-end) terpenuhi.