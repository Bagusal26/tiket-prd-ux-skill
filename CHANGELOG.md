# Changelog

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.0.0/).

## [Unreleased]
### TODO
- Pengujian live `AC-01` s.d. `AC-18` di browser pada URL deploy publik beserta bukti screenshot di `docs/screenshots/`.
- Pengukuran skor Lighthouse mobile, validasi HTML, dan pembaruan hasil perbandingan pada `docs/perbandingan.md` dan `docs/hasil-acceptance.md`.
- Pengisian data pengujian pengguna nyata pada folder `ux-testing/` setelah sesi evaluasi pengguna berlangsung.

## [0.3.0] - 2026-12-16
### Ditambahkan
- Aplikasi PHP 8.x native + PDO mengikuti penuh 5 dokumen UX (`UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md`, `AGENTS.md`).
- Implementasi wireframe grayscale mobile-first (`360x700` + responsif penuh di layar sempit, mode gelap opsional via CSS variables) dan panel kontrol bantu (`Lompat ke layar`, `Simulasikan pembayaran gagal`, `Mode gelap`, `Mulai ulang`).
- Layar `P6 Layanan Tambahan (berbayar)` dengan radio tanpa pilihan bawaan (`null`), tombol `Pilih untuk n layanan` yang memicu toast + sorotan kartu + `scrollIntoView` saat belum lengkap, chip `DITAMBAHKAN`, chip bilah bawah `+Rp250.000 Asuransi`, tombol `Tidak untuk semua layanan`, dan pembaruan total real-time yang tetap divalidasi & disimpan di MySQL.
- Bottom sheet interaktif di dalam bingkai ponsel untuk `P7 Detail Layanan`, `P8 Rincian Biaya` (dengan baris `Perubahan terakhir: ...`), `P13 Bantuan`, dan `Pembayaran Gagal` (dengan fallback rute PHP bila JS nonaktif).
- Halaman `P9 Pembayaran` (countdown `24:59` tersinkronisasi ke `payment_expires_at` server, `Ubah layanan tambahan`, toast saat metode belum dipilih), `P10 Konfirmasi`, `Pesanan Saya`, dan `Profil` (persona Nara).
- Dokumen `docs/hasil-acceptance.md`, `docs/perbandingan.md`, dan `ux-testing/README.md` dengan `TODO` eksplisit untuk data runtime yang belum tersedia.

## [0.2.0] - 2026-12-16
### Ditambahkan
- Salinan identik PRD 12 bagian di `README.md`, skema database 7 tabel (`database/schema.sql`), dan data ilustrasi awal (`database/seed.sql`).
- Lapisan inti PHP (`bootstrap.php`, `db.php`, `security.php`, `validation.php`, `BookingRepository.php`), konfigurasi `config/config.example.php`, `Dockerfile`, `docker-compose.yml`, dan `.gitignore`.

## [0.1.0] - 2026-12-16
### Ditambahkan
- Lima dokumen spesifikasi UX sebelum implementasi kode: `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md`, dan `AGENTS.md`.
