# Design Guidelines — hairflystudio Booking

## 1. Arah visual

Gunakan nuansa barbershop cokelat yang terinspirasi dari kulit, kayu gelap, brass, dan kertas hangat. Tampilan harus tenang, tegas, dan mudah dibaca melalui layar ponsel di lingkungan toko yang terang.

Elemen visual utama adalah **barber card dengan state terpilih beraksen brass**. Elemen lain dibuat lebih tenang agar pilihan utama tetap jelas.

Desain ini masih berupa arah visual prototype. Warna dan tipografi dapat dievaluasi setelah owner memberikan masukan.

**Tema terang saja.** Customer booking hanya menggunakan tema terang (linen/paper). Tidak mengikuti dark mode sistem. Teks sekunder selalu memakai token `mutedText` (`#706050`), bukan token shadcn (`muted`, `muted-foreground`).

## 2. Color tokens

| Token | Hex | Penggunaan |
|---|---|---|
| `espresso` | `#2A1A12` | Teks utama dan latar header |
| `walnut` | `#5B290C` | Tombol utama dan langkah aktif |
| `leather` | `#82512F` | Aksen teks sekunder dan ikon |
| `brass` | `#B88A44` | State terpilih, highlight, dan progress |
| `linen` | `#F6F0E8` | Latar halaman |
| `sand` | `#E6D8C6` | Border, divider, dan slot tidak tersedia |
| `paper` | `#FFFBF5` | Permukaan kartu dan input |
| `muted` | `#706050` | Teks sekunder di atas `sand` atau `paper` |

Warna status, hanya jika dibutuhkan:
- Success: `#4F7A4A`
- Error: `#A23B2A`

Aturan warna:
- Teks di atas `linen` atau `paper` menggunakan `espresso`.
- Teks di atas `walnut` atau `espresso` menggunakan `paper`.
- Jangan menggunakan hitam murni atau putih murni.
- Brass hanya untuk state terpilih dan progress, bukan dekorasi.
- Pastikan kontras minimal WCAG AA.
- Definisikan token secara terpusat menggunakan mekanisme yang sesuai dengan versi Tailwind yang terpasang. Jangan mengasumsikan directive Tailwind v4 jika proyek masih menggunakan Tailwind v3.

## 3. Tipografi

- Heading: **Young Serif**, fallback `Georgia, serif`.
- Body dan UI: **Google Sans Flex**, fallback `ui-sans-serif, system-ui, sans-serif`.
- Muat Google Fonts dengan `display=swap`.
- Hindari `@import` CSS jika font dapat dimuat melalui stylesheet link di Blade.

| Peran | Ukuran / line height | Weight |
|---|---|---|
| Page title | 28 / 34 px | Young Serif 400 |
| Section title | 20 / 26 px | Young Serif 400 |
| Body | 16 / 24 px | Google Sans Flex 400 |
| Label dan harga | 15 / 20 px | Google Sans Flex 600 |
| Catatan kecil | 13 / 18 px | Google Sans Flex 400 |

Aturan:
- Gunakan sentence case.
- Jangan gunakan label huruf kapital semua.
- Ukuran teks input minimal 16 px untuk menghindari auto-zoom pada iOS.

## 4. Spacing dan bentuk

- Unit dasar: 4 px.
- Padding sisi layar: 20 px.
- Jarak antarbagian: 24 px.
- Jarak antaritem daftar: 12 px.
- Radius kartu: 12 px.
- Tombol berbentuk pill.
- Chip dan time slot: radius 10 px.
- Avatar foto: bulat penuh.
- Hindari shadow sebagai default. Pisahkan permukaan menggunakan border `sand` 1 px.
- Lebar konten maksimum: 480 px.
- Pada layar lebih lebar, konten dipusatkan dan sisi halaman menggunakan latar `linen`.

## 5. Layout dan navigasi

Layout satu kolom dan rata kiri.

```text
┌──────────────────────┐
│ hairflystudio   [icons] │  header (espresso)
│ Sen–Kam & Min: 07.00–22.00
│ Jumat: 13.00–22.00 · Sabtu: 07.00–18.00
├──────────────────────┤
│ Langkah 1 dari 4     │  progress (brass)
│ Pilih layanan        │
│                      │
│ ( ) Regular          │
│     Rp60.000 · 30 mnt│
│ ( ) Executive        │
│ ( ) Full service     │
│                      │
├──────────────────────┤
│ [   Pilih barber   ] │  fixed bottom action
└──────────────────────┘
```

- Alur memiliki empat langkah input: layanan, barber, tanggal/jam, dan data diri.
- Layar konfirmasi merupakan hasil akhir, bukan langkah input kelima.
- Progress indicator menggunakan empat segmen.
- Action bar bawah menggunakan latar `linen` dan border atas `sand`.
- Action bar memperhatikan safe area perangkat.
- Mulai layar kedua, tampilkan total harga berjalan pada action bar bawah.
- Tombol kembali harus tersedia setelah layar pertama.

## 6. Spesifikasi komponen

### Step header

- Progress bar empat segmen.
- Segmen yang telah selesai menggunakan brass.
- Tampilkan teks, misalnya `Langkah 2 dari 4`.
- Sertakan tombol kembali.

### Kartu layanan dan barber
- Semua kartu memiliki ukuran sama besar (tinggi tetap atau min-height cukup untuk deskripsi 2–3 baris pada lebar 360 px).
- Nama layanan dan nama barber: font-semibold (600), warna espresso.
- Keterangan (deskripsi, spesialisasi, durasi): ukuran caption, warna muted, weight normal.
- State terpilih tidak mengubah ukuran kartu. Border tetap 1 px; tampilan 2 px dibuat dengan `ring-1 ring-inset ring-brass` + `border-brass`.
- Isi kartu di-center secara vertikal. Teks tidak boleh terpotong.

### Service option

- Gunakan baris full-width, bukan tumpukan kartu besar.
- Nama dan deskripsi singkat di kiri.
- Harga di kanan, durasi di bawah harga.
- State terpilih: border brass 2 px dan radio mark brass terisi.
- State tidak terpilih: border sand 1 px.
- Badge opsional hanya untuk Regular:
  - Teks `Rekomendasi`.
  - Google Sans Flex 13 px, weight 400.
  - Teks espresso di atas latar sand.
  - Radius 10 px.
  - Tidak interaktif, bukan brass, dan tidak berbentuk pill penuh.

### Barber card

- Placeholder foto bulat menggunakan inisial di atas latar leather sampai foto asli tersedia.
- Tampilkan nama dan spesialisasi satu baris.
- State terpilih: border brass 2 px dan check mark brass kecil.
- `Siapa saja` menjadi pilihan pertama dengan ikon berbeda dan catatan `Jadwal paling cepat`.

### Barber card: tidak tersedia

- Tetap ditampilkan, bukan disembunyikan.
- Latar sand dan teks muted.
- Placeholder avatar menggunakan sand dan inisial muted.
- Tampilkan catatan `Tidak masuk hari ini`.
- Tidak memiliki border brass atau check mark.
- Tidak dapat diklik dan tidak masuk urutan tab keyboard.
- Tinggi dan susunan layout tidak berubah antarstate.
- Tinggi target sentuh minimum 44 px.
- Jangan mengandalkan warna saja untuk menyampaikan status.

### Date selector

- Scroll horizontal berisi nama hari dan tanggal.
- State terpilih: latar walnut dan teks paper.

### Time slot

- Gunakan tiga kolom pada viewport 360 px.
- Tersedia: latar paper dengan border sand.
- Terpilih: latar walnut dan teks paper.
- Tidak tersedia: latar sand, teks muted, strikethrough, dan tidak interaktif.

### Input

- Tinggi 48 px.
- Latar paper dan border sand 1 px.
- Focus ring brass 2 px.
- Label berada di atas field, bukan hanya placeholder.

### Input nomor WhatsApp
- Keyboard angka (`inputmode="numeric"`, `autocomplete="tel"`).
- Hanya angka, diawali `08`, panjang 10–13 digit (batas tegas).
- Digit ke-14 tidak bisa diketik. Paste lebih dari 13 digit: tampilkan error, tidak dipotong diam-diam.
- Ditampilkan dengan spasi setiap 4 angka (contoh `0812 3456 7890`).
- Placeholder terlihat abu-abu/lebih terang dari teks yang diketik.

### Primary button

- Bentuk pill, tinggi 52 px, lebar penuh.
- Latar walnut, teks paper.
- Google Sans Flex 600, 16 px.
- Disabled: latar sand dan teks muted.
- Pressed: warna lebih gelap menuju espresso.

### Secondary button

- Ukuran dan bentuk sama dengan primary button.
- Latar paper, border walnut 1 px, teks walnut.

### Confirmation screen

- Kode booking menggunakan Young Serif 32 px.
- Letakkan di dalam kotak paper dengan border dashed leather, menyerupai struk.
- Ringkasan ditampilkan dalam baris label di kiri dan nilai di kanan.
- Bedakan dengan jelas bahwa data pada prototype adalah data demonstrasi.

## 7. Motion

Gunakan animasi hanya ketika membantu menjelaskan respons terhadap tindakan:
- Perubahan state terpilih: 120 ms.
- Perpindahan layar: fade singkat 160 ms.
- Jangan menambahkan entrance animation.
- Jangan menambahkan hover effect untuk layout touch.
- Hormati `prefers-reduced-motion`.

## 8. Aksesibilitas

- Setiap elemen interaktif memiliki keyboard focus yang terlihat.
- State terpilih tidak boleh hanya dibedakan dengan warna; gunakan ketebalan border serta check atau radio mark.
- Target sentuh minimal 44 × 44 px.
- Pastikan kontras teks dan latar memenuhi WCAG AA.
- Elemen disabled tidak boleh dapat diaktifkan melalui mouse, keyboard, atau touch.

## 9. Gaya copy

Gunakan Bahasa Indonesia yang ramah, singkat, dan jelas.

Contoh:
- `Mau potong sama siapa?`
- `Pilih jam yang masih kosong`
- `Booking kamu sudah tercatat`
- Error: `Nomor WhatsApp belum benar. Cek lagi ya.`
- Barber tidak tersedia: `Bima tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya.`
- Tidak ada barber tersedia: `Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.`
- Pemberitahuan booking terdampak pada fase berikutnya: `Maaf barber [nama] tidak bisa hadir pada [tanggal] pukul [jam]. Booking kamu [kode]. Mau ganti jam, ganti barber, atau batalkan?`

## 10. Larangan visual

- Jangan gunakan gradient, glass effect, atau decorative blobs.
- Jangan gunakan grid kartu identik dengan shadow abu-abu.
- Jangan gunakan foto stok barber. Gunakan placeholder sampai foto asli diberikan.
- Jangan menggunakan penanda nomor selain progress step yang memang menunjukkan urutan.
- Jangan menggunakan brass sebagai warna dekoratif atau fill yang dominan.

## 11. Skill wajib untuk perubahan visual

- Setiap perubahan visual atau komponen harus mengacu `DESIGN.md` dan memakai skill `ui-ux-pro-max`.
- Hasil UI harus lolos filter `anti-slop`.
- Preferensi modern web patterns mengikuti `modern-web-guidance` bila relevan.
- Jangan abaikan aturan ini meskipun tugas terlihat sederhana.
