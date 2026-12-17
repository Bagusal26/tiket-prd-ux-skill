# Hasil Pengujian Acceptance Criteria (`tiket-prd-ux-skill`)

- **URL Diuji**: https://tiket-prd-ux-skill-production.up.railway.app
- **Tanggal Pengujian**: 17 Desember 2026
- **Lingkungan Uji**: Microsoft Edge Chromium (`msedge.exe` v159 headless via Playwright, viewport ponsel `360x700`) terhadap server live Railway PHP 8.2 Apache + MySQL (`HTTP 200 OK`, `0` console error / page error).
- **Ringkasan Hasil**: **18 / 18 PASS (100%)** pada `tiket-prd-ux-skill`.

## Ringkasan Status (`AC-01` s.d. `AC-18`)

| Kriteria | Cakupan | Status Code Review Statis | Status Uji Browser Live | Bukti Screenshot |
| --- | --- | --- | --- | --- |
| `AC-01` | P1 tombol di luar alur (`Hotel`/`Kereta`/`Mobil`) -> toast | Terimplementasi ([home.php](../src/views/home.php), [app.js](../public/assets/app.js)) | **PASS** | [ux-p1-beranda.png](screenshots/ux-p1-beranda.png) |
| `AC-02` | P1 `Tiket Pesawat` -> P2 rute read-only & default `+14` | Terimplementasi ([search.php](../src/views/search.php)) | **PASS** | [ux-p2-pencarian.png](screenshots/ux-p2-pencarian.png) |
| `AC-03` | P2/P3 tanggal `+13 hari` tanpa penerbangan | Terimplementasi ([results.php](../src/views/results.php), [seed.sql](../database/seed.sql)) | **PASS** | [ux-p3-kosong.png](screenshots/ux-p3-kosong.png) |
| `AC-04` | P3 tombol saran tanggal terdekat `+14` (4 penerbangan tampil) | Terimplementasi ([results.php](../src/views/results.php)) | **PASS** | [ux-p3-hasil.png](screenshots/ux-p3-hasil.png) |
| `AC-05` | P3 sortir `Termurah` (`09:05`) / `Paling pagi` (`07:00`) & `Estimasi total` (`Rp2.083.208`) | Terimplementasi ([BookingRepository.php](../src/repositories/BookingRepository.php)) | **PASS** | [ux-p3-hasil.png](screenshots/ux-p3-hasil.png) |
| `AC-06` | P4 `Ringkasan harga` (`Rp2.035.215` + `Rp47.993` = `Rp2.083.208`) | Terimplementasi ([detail.php](../src/views/detail.php)) | **PASS** | [ux-p4-detail.png](screenshots/ux-p4-detail.png) |
| `AC-07` | P5 validasi gagal (`"Al"` & `"123"`) menampilkan 2 `.field-error` spesifik | Terimplementasi ([validation.php](../src/validation.php), [passenger.php](../src/views/passenger.php)) | **PASS** | [ux-p5-error.png](screenshots/ux-p5-error.png) |
| `AC-08` | P5 data valid tersimpan ke MySQL -> P6 | Terimplementasi ([index.php](../public/index.php)) | **PASS** | [ux-p6-awal.png](screenshots/ux-p6-awal.png) |
| `AC-09` | P6 tidak ada pilihan bawaan (`0` tercentang) & tombol `Pilih untuk 2 layanan` | Terimplementasi ([addons.php](../src/views/addons.php)) | **PASS** | [ux-p6-awal.png](screenshots/ux-p6-awal.png) |
| `AC-10` | P6 klik premature -> toast + sorotan 1 kartu belum dijawab + scroll | Terimplementasi ([addons.php](../src/views/addons.php)) | **PASS** | [ux-p6-awal.png](screenshots/ux-p6-awal.png) |
| `AC-11` | P6 pilih Asuransi `Ya` -> bingkai tebal, chip `DITAMBAHKAN`, chip `+Rp250.000 Asuransi`, total `Rp2.333.208` | Terimplementasi ([addons.php](../src/views/addons.php)) | **PASS** | [ux-p6-asuransi.png](screenshots/ux-p6-asuransi.png) |
| `AC-12` | P6 jawab layanan kedua (`Tidak`) -> tombol berubah aktif `Lanjut` | Terimplementasi ([addons.php](../src/views/addons.php)) | **PASS** | [ux-p6-asuransi.png](screenshots/ux-p6-asuransi.png) |
| `AC-13` | P7 bottom sheet Detail Layanan & kalimat tiket aman | Terimplementasi ([addons.php](../src/views/addons.php)) | **PASS** | [ux-p7-detail-sheet.png](screenshots/ux-p7-detail-sheet.png) |
| `AC-14` | P8 bottom sheet Rincian Biaya (`Rp2.333.208`) & `Perubahan terakhir` | Terimplementasi ([addons.php](../src/views/addons.php), [BookingRepository.php](../src/repositories/BookingRepository.php)) | **PASS** | [ux-p8-rincian-sheet.png](screenshots/ux-p8-rincian-sheet.png) |
| `AC-15` | P13 bottom sheet Bantuan & tombol chat simulasi -> toast | Terimplementasi ([layout.php](../src/views/layout.php)) | **PASS** | [ux-p13-bantuan-sheet.png](screenshots/ux-p13-bantuan-sheet.png) |
| `AC-16` | P9 `Ubah layanan tambahan` menyimpan pilihan + timer `Bayar dalam 24:xx` | Terimplementasi ([payment.php](../src/views/payment.php)) | **PASS** | [ux-p9-pembayaran.png](screenshots/ux-p9-pembayaran.png) |
| `AC-17` | P9 bayar tanpa metode (toast) & simulasi gagal sheet (`Pilihan layanan Anda tetap tersimpan.`) -> `Coba lagi` sukses | Terimplementasi ([payment.php](../src/views/payment.php)) | **PASS** | [ux-p9-gagal-sheet.png](screenshots/ux-p9-gagal-sheet.png) |
| `AC-18` | P10 konfirmasi (`Pemesanan berhasil`, kode `TRV-DEMO-*`, `Rp2.333.208`), `Pesanan Saya`, `Profil` (`Nara`), `Mulai ulang` | Terimplementasi ([confirmation.php](../src/views/confirmation.php), [orders.php](../src/views/orders.php), [profile.php](../src/views/profile.php)) | **PASS** | [ux-p10-konfirmasi.png](screenshots/ux-p10-konfirmasi.png), [ux-pesanan-saya.png](screenshots/ux-pesanan-saya.png), [ux-profil.png](screenshots/ux-profil.png) |
