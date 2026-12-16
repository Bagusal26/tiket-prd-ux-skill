# Perbandingan: `tiket-prd-only` vs `tiket-prd-ux-skill`

Dokumen ini membandingkan implementasi aplikasi PHP + MySQL pada repo pertama (`tiket-prd-only`, dibangun hanya dari PRD umum) dan repo kedua (`tiket-prd-ux-skill`, dibangun dari PRD identik ditambah 5 dokumen UX: `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md`, dan `AGENTS.md`).

> **Prinsip Kejujuran Data**: Hanya perbedaan arsitektur dan kode yang benar-benar teramati di berkas kedua repositori yang dilaporkan sebagai fakta. Pengukuran runtime (pass rate live, skor Lighthouse, ketukan aktual di browser, validasi HTML W3C, screenshot Playwright, dan hasil uji pengguna) ditandai `TODO` hingga kedua aplikasi di-deploy dan diuji langsung.

---

## 1. Perbandingan Kuantitatif & Metrik Pengujian (`TODO` Pengukuran Runtime)

| Indikator | `tiket-prd-only` | `tiket-prd-ux-skill` | Sumber / Keterangan |
| --- | --- | --- | --- |
| **Pass Rate `ACCEPTANCE-CRITERIA`** (`AC-01`–`AC-18`) | `TODO` (`_ / 18`) | `TODO` (`_ / 18`) | Jalankan daftar [ACCEPTANCE-CRITERIA.md](../ACCEPTANCE-CRITERIA.md) pada kedua URL deploy |
| **Lighthouse Mobile — Performance** | `TODO` | `TODO` | Jalankan Lighthouse mobile setelah deploy |
| **Lighthouse Mobile — Accessibility** | `TODO` | `TODO` | Jalankan Lighthouse mobile setelah deploy |
| **Lighthouse Mobile — Best Practices** | `TODO` | `TODO` | Jalankan Lighthouse mobile setelah deploy |
| **Ketukan & Layar — Tugas 1** (Cari SUB→DPS hingga konfirmasi tanpa add-on) | `TODO` | `TODO` | Hitung saat uji klik alur pada kedua URL |
| **Ketukan & Layar — Tugas 2** (Pesan dengan Asuransi Keterlambatan + cek rincian) | `TODO` | `TODO` | Hitung saat uji klik alur pada kedua URL |
| **Ketukan & Layar — Tugas 3** (Tangani tanggal kosong `+13` & gagal bayar) | `TODO` | `TODO` | Hitung saat uji klik alur pada kedua URL |
| **Pilihan bawaan layanan tambahan** | Tidak ada (`null`) | Tidak ada (`null`) | Teramati di kedua `addons.php` |
| **Kesalahan validasi HTML (W3C/Nu)** | `TODO` | `TODO` | Periksa output HTML setelah server PHP aktif |

---

## 2. Perbandingan Kualitatif & Struktural (Berdasarkan Kode Kedua Repo)

| Aspek | `tiket-prd-only` (Hanya PRD) | `tiket-prd-ux-skill` (PRD + 5 Dokumen UX) | Kaitannya ke `UX-01`–`UX-09` & `M1`–`M5` |
| --- | --- | --- | --- |
| **Tata Letak Mobile-First** | Kontainer web responsif biasa (`max-width: 760px`), header biru penuh di atas. | Bingkai ponsel terstandar `360x700` (penuh di layar sempit) dengan bilah atas dan bilah aksi bawah tetap (*sticky bottom bar*) serta panel kontrol uji. | `UX-06`, Persona Nara (pemesan lewat ponsel) |
| **Sistem Warna & Konsistensi Komponen** | Palet biru-netral ad-hoc per komponen; tombol navigasi dan kartu tidak memiliki hierarki stroke yang ketat. | Token CSS grayscale ketat (`#000`, `#EEE`, `#E6E6E6`, `#FFF`), border `1.5px`/`3px`, radius `8–10px`, tombol primer/sekunder/cabang terpisah jelas, target sentuh `>= 44px`, dan mode gelap opsional. | `UX-01`, `UX-07`, konsistensi komponen `DESIGN-SYSTEM.md` |
| **Penanda Layanan Ditambahkan (`P6`)** | Kartu berubah warna latar/border tipis + teks badge kecil. | Bingkai tebal `3px`, chip hitam `DITAMBAHKAN`, serta chip hitam `"+Rp250.000 Asuransi"` langsung di bilah bawah. | `UX-01`, `M1`, `M2` |
| **Pencegahan Lanjut Prematur (`P6`)** | Tombol `"Lanjut ke Pembayaran"` selalu bertipe primer dan mengandalkan reload halaman PHP saat ditolak. | Tombol tampil abu-abu putus-putus (`"Pilih untuk 2 layanan"` / `"Pilih untuk 1 layanan"`), klik awal langsung memicu toast `"Pilih Ya atau Tidak untuk <nama layanan>"`, sorotan kartu, dan `scrollIntoView` + fokus ke radio terkait (serta tetap divalidasi di server). | `UX-02`, `M1`, `M4` |
| **Detail Layanan, Rincian Biaya, & Bantuan (`P7`, `P8`, `P13`)** | Berupa navigasi halaman terpisah (`/addon-detail`, `/cost-breakdown`, `/help`), sehingga meninggalkan konteks halaman `P6`/`P9`. | Berupa **bottom sheet** di dalam bingkai ponsel sehingga pilihan yang belum disimpan di halaman `P6` tidak hilang, sambil tetap menyediakan rute PHP sebagai *fallback*. | `UX-03`, `UX-04`, `UX-08`, `M2`, `M3`, `M5` |
| **Penanganan Gagal Pembayaran (`P9`)** | Menampilkan kotak alert error di bagian atas halaman. | Menampilkan bottom sheet terkunci `"Pembayaran Gagal"` dengan pesan `"Pilihan layanan Anda tetap tersimpan."`, tombol `"Coba lagi"` yang mematikan toggle simulasi gagal, dan `"Pesan ulang"` ke `P3`. | `UX-04`, `D8` |
| **Kontras & Label Aksesibilitas** | Kontras cukup baik secara umum, namun label error tidak selalu terikat `aria-invalid` dan tombol radio belum memakai `min-height: 44px` seragam. | Rasio kontras grayscale `#000`/`#FFF` (`21:1`), `role="radiogroup"`, `role="dialog"` + `aria-modal="true"`, `aria-live="polite"` pada toast, `aria-invalid` pada input `P5`, dan `:focus-visible` tebal. | `DESIGN-SYSTEM.md` (WCAG AA) |

---

## 3. Screenshot Berdampingan (Playwright)

Simpan hasil tangkapan layar berdampingan (`tiket-prd-only` vs `tiket-prd-ux-skill`) untuk tiap layar (`P1`–`P10`, `P7`, `P8`, `P13`, `Pesanan Saya`, `Profil`) di folder [docs/screenshots/](screenshots/).

- `TODO`: Jalankan skrip Playwright setelah kedua aplikasi berjalan (lokal via Docker atau hosting publik) untuk menghasilkan pasangan screenshot tiap layar.

---

## 4. Hasil Pengujian Pengguna

`TODO`: Bagian ini sengaja dikosongkan karena belum ada sesi pengujian pengguna nyata. Jangan mengisi angka responden, skor kuesioner, atau kutipan sebelum pengujian dilakukan.

- Folder pencatatan uji pengguna: [ux-testing/](../ux-testing/README.md)

---

## 5. Keterbatasan Perbandingan

1. **Belum Ada Pengukuran Runtime**: Pada waktu penyusunan repositori ini, runtime PHP + MySQL, Docker, Lighthouse, dan Playwright tidak terpasang di lingkungan pembuatan sehingga metrik runtime belum diukur.
2. **Ketidakhadiran Dokumen Worksheet Asli**: Kutipan bukti riset `R1`–`R3` dari Worksheet 8–12 belum tersedia di workspace sehingga ditandai `TODO`.
3. **Sifat Data Ilustrasi**: Seluruh harga tiket, jadwal, dan transaksi merupakan data simulasi tanpa integrasi pihak ketiga.
