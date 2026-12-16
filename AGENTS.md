# AGENTS.md — Panduan Agen AI (`tiket-prd-ux-skill`)

Dokumen ini mengikat setiap agen AI atau pengembang yang memodifikasi repositori `tiket-prd-ux-skill`.

## 1. Urutan Wajib Membaca Dokumen

Sebelum mengubah kode atau melakukan verifikasi, baca secara berurutan:
1. `README.md` (PRD produk)
2. `UX-SPEC.md`
3. `INTERACTION-SPEC.md`
4. `DESIGN-SYSTEM.md`
5. `ACCEPTANCE-CRITERIA.md`
6. `CHANGELOG.md`

## 2. Larangan Keras (*Hard Rules*)

- **Dilarang memberi pilihan bawaan (`checked`)** pada layanan tambahan berbayar di halaman `P6`. Nilai awal harus `null` hingga pengguna memilih `Ya` atau `Tidak` secara sadar.
- **Dilarang memakai `localStorage` atau `sessionStorage`** sebagai sumber kebenaran transaksi; seluruh state booking harus disimpan di database MySQL/MariaDB melalui PHP PDO + sesi server.
- **Dilarang meng-commit kredensial, password produksi, atau token API** (`config/config.php` dan `.env*` harus selalu di `.gitignore`).
- **Dilarang mengarang data riset, skor Lighthouse, atau hasil pass/fail pengujian** yang tidak benar-benar dijalankan dan diamati dari output alat. Jika data belum ada, tuliskan `TODO`.
- **Dilarang memakai framework UI eksternal**; pertahankan PHP 8.x native + PDO dan CSS murni berbasis CSS variables sesuai `DESIGN-SYSTEM.md`.

## 3. Definisi Selesai (*Definition of Done*)

Sebuah perubahan dianggap selesai apabila:
1. Memenuhi seluruh kriteria `AC-01` s.d. `AC-18` yang relevan tanpa regresi.
2. Seluruh kueri SQL memakai prepared statements PDO, seluruh form `POST` memakai token CSRF valid, dan seluruh output HTML memakai `e(...)`.
3. Tampilan berfungsi responsif mulai lebar `360px` (ponsel) hingga desktop tanpa scroll horizontal yang merusak tata letak.
4. Perubahan dicatat di `CHANGELOG.md` dengan format *Keep a Changelog*.
5. Hasil verifikasi nyata dicatat secara jujur di `docs/hasil-acceptance.md`.

## 4. Cara Menguji

1. Jalankan environment PHP 8.x + MySQL/MariaDB (disarankan `docker compose up --build` atau `php -S localhost:8000 -t public`).
2. Pastikan `database/schema.sql` dan `database/seed.sql` sudah dimuat.
3. Uji alur utama dari `P1` hingga `P10` serta seluruh kasus galat/edge (`+13 hari`, validasi `P5`, klik `Lanjut` prematur di `P6`, `P7`, `P8`, `P13`, simulasi gagal di `P9`, `Pesanan Saya`, `Profil`).
4. Periksa konsistensi total (`harga_tiket + asuransi + mobil + 47.993`) di `P6`, `P8`, `P9`, `P10`, dan `Pesanan Saya`.
