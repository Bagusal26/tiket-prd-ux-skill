# Perbandingan: `tiket-prd-only` vs `tiket-prd-ux-skill`

Dokumen ini membandingkan implementasi aplikasi PHP + MySQL pada repo pertama (`tiket-prd-only`, dibangun hanya dari PRD umum) dan repo kedua (`tiket-prd-ux-skill`, dibangun dari PRD identik ditambah 5 dokumen UX: `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md`, dan `AGENTS.md`).

- **URL Live `tiket-prd-only`**: https://tiket-prd-only-production.up.railway.app
- **URL Live `tiket-prd-ux-skill`**: https://tiket-prd-ux-skill-production.up.railway.app
- **Tanggal Pengukuran Teknis**: 17 Desember 2026 (Playwright + Edge Chromium v159 mobile `360x700`, Lighthouse Mobile, dan W3C Nu HTML Validator).

> **Prinsip Kejujuran Data**: Seluruh metrik teknis di bawah adalah hasil eksekusi aktual pada kedua URL deploy publik di Railway. Bagian pengujian pengguna nyata pada manusia (`ux-testing/`) tetap bertanda `TODO` karena belum ada sesi pengumpulan data responden.

---

## 1. Perbandingan Kuantitatif & Metrik Pengujian Live (17 Desember 2026)

| Indikator | `tiket-prd-only` | `tiket-prd-ux-skill` | Sumber / Keterangan |
| --- | --- | --- | --- |
| **Pass Rate `ACCEPTANCE-CRITERIA`** (`AC-01`–`AC-18`) | **13 / 18 PASS penuh (72,2%)**, 3 PARTIAL (`AC-10`, `AC-11`, `AC-15`), 2 FAIL (`AC-01`, `AC-09`) | **18 / 18 PASS (100%)** | Diuji langsung via Playwright (`360x700`); detail `tiket-prd-ux-skill` di [hasil-acceptance.md](hasil-acceptance.md) |
| **Console / Page Error (JS)** | **0 error** | **0 error** | Teramati selama seluruh sesi uji otomatis |
| **Lighthouse Mobile — Performance** | **100** | **100** | Lighthouse CLI (`formFactor=mobile`, viewport `360x700`) |
| **Lighthouse Mobile — Accessibility** | **94** | **100** | Lighthouse CLI mobile |
| **Lighthouse Mobile — Best Practices** | **100** | **100** | Lighthouse CLI mobile |
| **Ketukan & Layar — Tugas 1** (SUB→DPS hingga konfirmasi tanpa add-on) | **11 ketukan / 8 layar** | **11 ketukan / 8 layar** | Alur berhasil lengkap di kedua situs |
| **Ketukan & Layar — Tugas 2** (Dengan Asuransi + lihat rincian biaya) | **14 ketukan / 9 layar** | **14 ketukan / 8 layar** | `prd-ux` membuka rincian lewat bottom sheet di `P6`, sedangkan `prd-only` berpindah halaman |
| **Ketukan & Layar — Tugas 3** (Tanggal kosong `+13` & simulasi gagal bayar) | **17 ketukan / 9 layar** | **17 ketukan / 9 layar** | Alur pemulihan berhasil di kedua situs |
| **Pilihan bawaan layanan tambahan** | Tidak ada (`null`) | Tidak ada (`null`) | Kedua situs tidak memilih otomatis layanan berbayar |
| **Kesalahan validasi HTML (W3C Nu)** | Beranda `0` (1 warning), Pencarian **3 error** (`div` di dalam `label`), Hasil `0` (4 warning) | Beranda `0` (0 warning), Pencarian **0 error** (0 warning), Hasil `0` (0 warning) | Diuji via `https://validator.w3.org/nu/?out=json` pada HTML hasil render server Railway |

Catatan rincian 5 kriteria yang tidak `PASS` penuh saat daftar [ACCEPTANCE-CRITERIA.md](../ACCEPTANCE-CRITERIA.md) dijalankan pada `tiket-prd-only`:
- `AC-01` (**FAIL**): `tiket-prd-only` tidak memiliki tombol cabang `Hotel`/`Kereta`/`Mobil` beserta toast `"Di luar alur prototype ini."`.
- `AC-09` (**FAIL**): Tombol bawah `P6` berlabel `"Lanjut ke Pembayaran"` alih-alih label dinamis `"Pilih untuk 2 layanan"`.
- `AC-10` (**PARTIAL**): Validasi penolakan `P6` berjalan di server PHP setelah reload (`.alert-error`), tanpa toast real-time, sorotan kartu, maupun `scrollIntoView`.
- `AC-11` (**PARTIAL**): Total real-time (`Rp2.333.208`) terbarui, tetapi tanpa bingkai kartu `3px` dan chip hitam `"+Rp250.000 Asuransi"` di bilah bawah.
- `AC-15` (**PARTIAL**): Halaman `Bantuan` tersedia sebagai halaman terpisah tanpa bottom sheet maupun tombol `"Hubungi bantuan (chat)"`.

---

## 2. Perbandingan Kualitatif & Struktural

| Aspek | `tiket-prd-only` (Hanya PRD) | `tiket-prd-ux-skill` (PRD + 5 Dokumen UX) | Kaitannya ke `UX-01`–`UX-09` & `M1`–`M5` |
| --- | --- | --- | --- |
| **Tata Letak Mobile-First** | Kontainer web responsif biasa (`max-width: 760px`), header biru penuh di atas. | Bingkai ponsel terstandar `360x700` (penuh di layar sempit) dengan bilah atas dan bilah aksi bawah tetap (*sticky bottom bar*) serta panel kontrol uji. | `UX-06`, Persona Nara (pemesan lewat ponsel) |
| **Sistem Warna & Konsistensi Komponen** | Palet biru-netral ad-hoc per komponen; tombol navigasi dan kartu tidak memiliki hierarki stroke yang ketat. | Token CSS grayscale ketat (`#000`, `#EEE`, `#E6E6E6`, `#FFF`), border `1.5px`/`3px`, radius `8–10px`, tombol primer/sekunder/cabang terpisah jelas, target sentuh `>= 44px`, dan mode gelap opsional. | `UX-01`, `UX-07`, konsistensi komponen `DESIGN-SYSTEM.md` |
| **Penanda Layanan Ditambahkan (`P6`)** | Kartu berubah warna latar/border tipis + teks badge kecil. | Bingkai tebal `3px`, chip hitam `DITAMBAHKAN`, serta chip hitam `"+Rp250.000 Asuransi"` langsung di bilah bawah. | `UX-01`, `M1`, `M2` |
| **Pencegahan Lanjut Prematur (`P6`)** | Tombol `"Lanjut ke Pembayaran"` selalu bertipe primer dan mengandalkan reload halaman PHP saat ditolak. | Tombol tampil abu-abu putus-putus (`"Pilih untuk 2 layanan"` / `"Pilih untuk 1 layanan"`), klik awal langsung memicu toast `"Pilih Ya atau Tidak untuk <nama layanan>"`, sorotan kartu, dan `scrollIntoView` + fokus ke radio terkait (serta tetap divalidasi di server). | `UX-02`, `M1`, `M4` |
| **Detail Layanan, Rincian Biaya, & Bantuan (`P7`, `P8`, `P13`)** | Berupa navigasi halaman terpisah (`/addon-detail`, `/cost-breakdown`, `/help`), sehingga meninggalkan konteks halaman `P6`/`P9`. | Berupa **bottom sheet** di dalam bingkai ponsel sehingga pilihan yang belum disimpan di halaman `P6` tidak hilang, sambil tetap menyediakan rute PHP sebagai *fallback*. | `UX-03`, `UX-04`, `UX-08`, `M2`, `M3`, `M5` |
| **Penanganan Gagal Pembayaran (`P9`)** | Menampilkan kotak alert error di bagian atas halaman. | Menampilkan bottom sheet terkunci `"Pembayaran Gagal"` dengan pesan `"Pilihan layanan Anda tetap tersimpan."`, tombol `"Coba lagi"` yang mematikan toggle simulasi gagal, dan `"Pesan ulang"` ke `P3`. | `UX-04`, `D8` |
| **Kontras & Validitas Markup** | Lighthouse Accessibility `94` dan 3 error HTML pada `search` (`div` di dalam `label`). | Lighthouse Accessibility `100`, rasio kontras grayscale `21:1`, `0` error validasi HTML, `role="radiogroup"`, `role="dialog"`, `aria-live="polite"`, dan `aria-invalid`. | `DESIGN-SYSTEM.md` (WCAG AA) |

---

## 3. Screenshot Berdampingan (Playwright, `360x700`)

Seluruh tangkapan layar diambil langsung pada kedua website Railway (`docs/screenshots/`).

| Layar | `tiket-prd-only` | `tiket-prd-ux-skill` |
| --- | --- | --- |
| **P1 Beranda** | ![only-p1](screenshots/only-p1-beranda.png) | ![ux-p1](screenshots/ux-p1-beranda.png) |
| **P2 Pencarian** | ![only-p2](screenshots/only-p2-pencarian.png) | ![ux-p2](screenshots/ux-p2-pencarian.png) |
| **P3 Tanggal Kosong (+13)** | ![only-p3-kosong](screenshots/only-p3-kosong.png) | ![ux-p3-kosong](screenshots/ux-p3-kosong.png) |
| **P3 Hasil Pencarian (+14)** | ![only-p3-hasil](screenshots/only-p3-hasil.png) | ![ux-p3-hasil](screenshots/ux-p3-hasil.png) |
| **P4 Detail Penerbangan** | ![only-p4](screenshots/only-p4-detail.png) | ![ux-p4](screenshots/ux-p4-detail.png) |
| **P5 Validasi Penumpang** | ![only-p5](screenshots/only-p5-error.png) | ![ux-p5](screenshots/ux-p5-error.png) |
| **P6 Layanan Tambahan (Awal)** | ![only-p6-awal](screenshots/only-p6-awal.png) | ![ux-p6-awal](screenshots/ux-p6-awal.png) |
| **P6 Asuransi Dipilih** | ![only-p6-asuransi](screenshots/only-p6-asuransi.png) | ![ux-p6-asuransi](screenshots/ux-p6-asuransi.png) |
| **P7 Detail Layanan** | ![only-p7](screenshots/only-p7-detail-page.png) | ![ux-p7](screenshots/ux-p7-detail-sheet.png) |
| **P8 Rincian Biaya** | ![only-p8](screenshots/only-p8-rincian-page.png) | ![ux-p8](screenshots/ux-p8-rincian-sheet.png) |
| **P13 Bantuan** | ![only-p13](screenshots/only-p13-bantuan-page.png) | ![ux-p13](screenshots/ux-p13-bantuan-sheet.png) |
| **P9 Pembayaran** | ![only-p9](screenshots/only-p9-pembayaran.png) | ![ux-p9](screenshots/ux-p9-pembayaran.png) |
| **P9 Simulasi Gagal** | ![only-p9-gagal](screenshots/only-p9-gagal.png) | ![ux-p9-gagal](screenshots/ux-p9-gagal-sheet.png) |
| **P10 Konfirmasi** | ![only-p10](screenshots/only-p10-konfirmasi.png) | ![ux-p10](screenshots/ux-p10-konfirmasi.png) |
| **Pesanan Saya & Profil** | ![only-orders](screenshots/only-pesanan-saya.png) | ![ux-orders](screenshots/ux-pesanan-saya.png) · ![ux-profil](screenshots/ux-profil.png) |

---

## 4. Hasil Pengujian Pengguna

Hasil kuesioner *within-subject* nyata (`n = 6`, Varian A `3` + Varian B `3`, seluruhnya menggunakan ponsel) sudah dihitung di [tiket-ux-testing/03-analisis-kuesioner/analisis-kuesioner.md](https://github.com/Bagusal26/tiket-ux-testing/blob/main/ux-testing/03-analisis-kuesioner/analisis-kuesioner.md) dan [analisis-ux.md](https://github.com/Bagusal26/tiket-ux-testing/blob/main/ux-testing/04-analisis-ux/analisis-ux.md):

- **Success Rate (`T1 / T2 / T3`)**: Keduanya `100,0% / 100,0% / 100,0%` (`T2`: `2/6` kesulitan pada `PRD Only` vs `1/6` kesulitan pada `PRD+UX Skill`; akurasi total `Rp2.333.208` pada `T2`: `4/6` vs `5/6`).
- **SEQ Rata-rata (`1–7`)**: `PRD+UX Skill` lebih tinggi di ketiga tugas (**`6,67 / 6,67 / 6,50`**) dibanding `PRD Only` (**`5,67 / 6,00 / 5,33`**).
- **Skor SUS (`0–100`, deskriptif `n = 6`)**: `PRD Only` **`50,00`** (`SD 0,00`) vs `PRD+UX Skill` **`48,75`** (`SD 3,06`), selisih `-1,25` (`SD 3,06`). Catatan jujur: `5/6` responden mengisi angka `5` seragam untuk semua item SUS positif & negatif (*straight-lining*), sehingga tidak ada klaim signifikansi statistik (`n < 10`).
- **Preferensi Eksplisit**: `PRD Only` = `3` (`50,0%`), `Sama saja` = `2` (`33,3%`), `PRD+UX Skill` = `1` (`16,7%`).
- **Observasi Langsung 3 Pengguna (`P1`–`P3`) & Bukti Penyebaran (`02-bukti-penyebaran/`)**: `TODO` (belum diunggah oleh pengumpul).

- Folder paket pengujian pengguna: [tiket-ux-testing / ux-testing](https://github.com/Bagusal26/tiket-ux-testing) (juga salinan pengantar di [ux-testing/](../ux-testing/README.md)).

---

## 5. Keterbatasan Perbandingan

1. **Pengujian Pengguna Manusia Belum Berjalan**: Evaluasi sejauh ini mengukur kelayakan fungsional, aksesibilitas, validasi markup, dan jumlah ketukan terotomasi; skor SUS, SEQ, dan temuan observasi 3 pengguna (`P1`–`P3`) baru dapat disimpulkan setelah responden nyata mengisi kuesioner dan observasi.
2. **Ketidakhadiran Berkas Worksheet 8–12 Asli**: Kutipan bukti riset `R1`–`R3` pada `UX-SPEC.md` bertanda `TODO` karena berkas sumber Worksheet 8–12 tidak berada di workspace ini.
3. **Sifat Data Ilustrasi**: Seluruh harga tiket, jadwal, dan transaksi merupakan data simulasi tanpa integrasi maskapai/payment gateway pihak ketiga.
