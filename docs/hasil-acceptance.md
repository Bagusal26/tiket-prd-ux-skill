# Hasil Pengujian Acceptance Criteria (`tiket-prd-ux-skill`)

- **URL Diuji**: `TODO: Isi URL deploy publik setelah hosting aktif`
- **Tanggal Pengujian**: `TODO: Isi tanggal pengujian live`
- **Status Lingkungan Saat Pembuatan**: Pada lingkungan pengembangan saat ini, `php`, `mysql`/`mariadb`, `docker`, dan koneksi `chrome_devtools` belum tersedia (`NOT_FOUND` / `DevToolsActivePort` tidak aktif). Oleh karena itu, seluruh butir uji live di browser berstatus **PENDING (`TODO`)** dan **tidak diklaim lulus** sebelum dieksekusi secara nyata pada server aktif.

## Ringkasan Status

| Kriteria | Cakupan | Status Code Review Statis | Status Uji Browser Live | Bukti Screenshot |
| --- | --- | --- | --- | --- |
| `AC-01` | P1 tombol di luar alur (`Hotel`/`Kereta`/`Mobil`) -> toast | Terimplementasi ([home.php](../src/views/home.php), [app.js](../public/assets/app.js)) | `TODO` | `TODO: docs/screenshots/p1.png` |
| `AC-02` | P1 `Tiket Pesawat` -> P2 rute read-only & default `+14` | Terimplementasi ([search.php](../src/views/search.php)) | `TODO` | `TODO: docs/screenshots/p2.png` |
| `AC-03` | P2/P3 tanggal `+13 hari` tanpa penerbangan | Terimplementasi ([results.php](../src/views/results.php), [seed.sql](../database/seed.sql)) | `TODO` | `TODO: docs/screenshots/p3-empty.png` |
| `AC-04` | P3 tombol saran tanggal terdekat `+14` | Terimplementasi ([results.php](../src/views/results.php)) | `TODO` | `TODO: docs/screenshots/p3-list.png` |
| `AC-05` | P3 sortir `Termurah` / `Paling pagi` & `Estimasi total` | Terimplementasi ([BookingRepository.php](../src/repositories/BookingRepository.php)) | `TODO` | `TODO: docs/screenshots/p3-sort.png` |
| `AC-06` | P4 `Ringkasan harga` & catatan layanan tambahan | Terimplementasi ([detail.php](../src/views/detail.php)) | `TODO` | `TODO: docs/screenshots/p4.png` |
| `AC-07` | P5 validasi gagal menampilkan pesan galat spesifik | Terimplementasi ([validation.php](../src/validation.php), [passenger.php](../src/views/passenger.php)) | `TODO` | `TODO: docs/screenshots/p5-error.png` |
| `AC-08` | P5 data valid tersimpan ke MySQL -> P6 | Terimplementasi ([index.php](../public/index.php)) | `TODO` | `TODO: docs/screenshots/p5-valid.png` |
| `AC-09` | P6 tidak ada pilihan bawaan & tombol `Pilih untuk 2 layanan` | Terimplementasi ([addons.php](../src/views/addons.php)) | `TODO` | `TODO: docs/screenshots/p6-init.png` |
| `AC-10` | P6 klik premature -> toast + sorotan + scroll | Terimplementasi ([addons.php](../src/views/addons.php)) | `TODO` | `TODO: docs/screenshots/p6-missing.png` |
| `AC-11` | P6 pilih Asuransi `Ya` -> bingkai tebal, chip `DITAMBAHKAN`, chip `+Rp250.000 Asuransi` | Terimplementasi ([addons.php](../src/views/addons.php)) | `TODO` | `TODO: docs/screenshots/p6-added.png` |
| `AC-12` | P6 `Sudah dijawab: 2 dari 2` -> `Lanjut` aktif / `Tidak untuk semua` | Terimplementasi ([addons.php](../src/views/addons.php)) | `TODO` | `TODO: docs/screenshots/p6-ready.png` |
| `AC-13` | P7 bottom sheet Detail Layanan & kalimat tiket aman | Terimplementasi ([addons.php](../src/views/addons.php)) | `TODO` | `TODO: docs/screenshots/p7.png` |
| `AC-14` | P8 bottom sheet Rincian Biaya & `Perubahan terakhir` | Terimplementasi ([addons.php](../src/views/addons.php), [BookingRepository.php](../src/repositories/BookingRepository.php)) | `TODO` | `TODO: docs/screenshots/p8.png` |
| `AC-15` | P13 bottom sheet Bantuan & tombol chat simulasi | Terimplementasi ([layout.php](../src/views/layout.php)) | `TODO` | `TODO: docs/screenshots/p13.png` |
| `AC-16` | P9 `Ubah layanan tambahan` menyimpan pilihan + timer `24:59` | Terimplementasi ([payment.php](../src/views/payment.php)) | `TODO` | `TODO: docs/screenshots/p9.png` |
| `AC-17` | P9 bayar tanpa metode (toast) & simulasi gagal sheet | Terimplementasi ([payment.php](../src/views/payment.php)) | `TODO` | `TODO: docs/screenshots/p9-fail.png` |
| `AC-18` | P10 konfirmasi, `Pesanan Saya`, `Profil`, tombol kembali, `Mulai ulang` | Terimplementasi ([confirmation.php](../src/views/confirmation.php), [orders.php](../src/views/orders.php), [profile.php](../src/views/profile.php)) | `TODO` | `TODO: docs/screenshots/p10.png` |
