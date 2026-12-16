# UX-SPEC — Spesifikasi Pengalaman Pengguna (`tiket-prd-ux-skill`)

> Catatan sumber: Dokumen ini disusun dari konteks proyek Rekayasa Interaksi (masalah `M1`–`M5`, persona **Nara**, kebutuhan `UX-01`–`UX-09`, alur `D1`–`D8`, serta struktur layar `P1`–`P10`, `P13`, `Pesanan Saya`, dan `Profil`). Untuk bagian kutipan mentah dari *Worksheet 8–12* dan bukti riset `R1`–`R3` yang berkas aslinya belum ada di repositori ini, ditandai dengan `TODO` agar tidak ada data riset yang dikarang.

## 1. Persona Target

- **Nama**: Nara (ilustrasi)
- **Usia & Peran**: Mahasiswa, 18–22 tahun, pemesan tiket mandiri.
- **Perangkat Utama**: Ponsel (mobile-first, lebar acuan `360px`).
- **Karakteristik Kunci**: Sensitif terhadap kenaikan harga mendadak, memesan dengan cepat, dan ingin memastikan hanya membayar layanan yang benar-benar dibutuhkan.
- **Frustrasi Utama**: Layanan berbayar tercentang otomatis (`M1`), total harga melonjak tanpa penjelasan (`M2`), label penghapusan/perlindungan ambigu (`M3`), halaman penuh sesak di tengah checkout (`M4`), serta istilah membingungkan tanpa bantuan cepat (`M5`).

## 2. Prinsip UX

1. **Keputusan Sadar (*Explicit Active Choice*)**: Tidak ada layanan berbayar yang dipilih secara bawaan (*opt-in* aktif, bukan *opt-out*).
2. **Transparansi Biaya Berkelanjutan**: Perkiraan total (termasuk biaya layanan `Rp47.993`) ditampilkan sejak hasil pencarian dan rincian perubahan dapat diperiksa kapan saja.
3. **Satu Tujuan per Layar**: Mengurangi beban kognitif di perangkat seluler dengan langkah terstruktur (`1 Data`, `2 Layanan`, `3 Bayar`).
4. **Bahasa Jelas & Tanpa Manipulasi (*No Dark Patterns*)**: Menghindari istilah ambigu; menegaskan bahwa menolak layanan tambahan tidak memengaruhi tiket utama.
5. **Bantuan Kontekstual Dekat Titik Ragu**: Tautan bantuan selalu tersedia di layar Layanan Tambahan, Pembayaran, Konfirmasi, dan menu utama.

## 3. Kebutuhan UX (`UX-01` s.d. `UX-09`)

| ID | Kebutuhan UX | Prioritas | Masalah Terkait | Bukti Riset (`R1`–`R3`) | Alasan & Solusi | Indikator Keberhasilan |
| --- | --- | --- | --- | --- | --- | --- |
| `UX-01` | Penanda layanan yang sudah ditambahkan beserta harganya | Tinggi | `M1`, `M2` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Pengguna perlu langsung melihat layanan mana yang menambah biaya agar tidak kaget saat bayar | Kartu terpilih memiliki bingkai tebal + chip `DITAMBAHKAN`; bilah bawah menampilkan chip `+Rp250.000 Asuransi` |
| `UX-02` | Kontrol menerima/menolak secara sadar tanpa bawaan | Tinggi | `M1`, `M4` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Mencegah pengguna melewatkan layanan berbayar karena terburu-buru atau opsi bawaan | Nilai awal radio `null`; tombol `Lanjut` belum aktif hingga semua layanan dijawab `Ya` atau `Tidak` |
| `UX-03` | Arti "Hapus" dan "terlindungi" jelas | Tinggi | `M3` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Mengganti label ambigu dengan dampak nyata terhadap tiket | Pilihan eksplisit `Tidak, terima kasih (tiket tidak terpengaruh)` dan penegasan di sheet Detail Layanan `P7` |
| `UX-04` | Rincian biaya & penjelasan perubahan harga | Tinggi | `M2` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Pengguna memahami asal selisih harga tiket, layanan tambahan, dan biaya layanan | Sheet `P8 Rincian Biaya` menampilkan setiap komponen + baris `Perubahan terakhir: ...` |
| `UX-05` | Gambaran total sejak pencarian | Sedang | `M2` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Mencegah kejutan biaya layanan `Rp47.993` di akhir checkout | Kartu `P3` menampilkan `Estimasi total` (`harga + Rp47.993`) |
| `UX-06` | Informasi ringkas, satu tujuan per layar | Sedang | `M4` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Mengurangi kepadatan visual di layar ponsel `360px` | Setiap layar memfokuskan satu langkah dengan indikator `1 Data`, `2 Layanan`, `3 Bayar` |
| `UX-07` | Bahasa sederhana | Sedang | `M5` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Menghindari istilah teknis asuransi/transportasi yang berbelit | Istilah seragam (`Lanjut`, `Tidak, terima kasih`, `Lihat rincian biaya`) |
| `UX-08` | Bantuan mudah ditemukan | Rendah | `M5` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Pengguna cepat mendapat jawaban cara ubah layanan & selisih harga | Tautan `Butuh bantuan? >` membuka sheet `P13 Bantuan` dari `P6`, `P9`, `P10`, dan menu bawah |
| `UX-09` | Konfirmasi pemesanan jelas | Rendah | `M2` | `TODO: Lengkapi kutipan/temuan R1–R3 dari Worksheet 8–12` | Memberi kepastian transaksi berhasil, kode booking, dan ringkasan biaya | Layar `P10` menampilkan kode `TRV-DEMO-001`, rincian akhir, dan sinkron ke `Pesanan Saya` |

## 4. Arsitektur Informasi (IA) & Alur Pengguna (`D1`–`D8`)

```text
[P1 Beranda] ──> [P2 Pencarian] ──> [P3 Hasil] ──(D1: ada penerbangan?)──Tidak──> [Pesan kosong + saran +14]
    │                                   │
    │                                   Ya (D2: pilih jadwal)
    │                                   v
    │                            [P4 Detail Penerbangan]
    │                                   │
    │                                   v
    │                            [P5 Data Penumpang] ──(D3: data valid?)──Tidak──> [Galat spesifik]
    │                                   │
    │                                   Ya
    │                                   v
    │                            [P6 Layanan Tambahan] <──(Ubah layanan)──┐
    │                               ├── [P7 Detail Layanan (sheet)]       │
    │                               ├── [P8 Rincian Biaya (sheet)]        │
    │                               ├── [P13 Bantuan (sheet)]             │
    │                               └──(D4/D5: semua dijawab Ya/Tidak?)   │
    │                                   │                                 │
    │                                   Ya                                │
    │                                   v                                 │
    │                            [P9 Pembayaran] ─────────────────────────┘
    │                               ├──(D6/D7: total diterima & metode dipilih?)
    │                               └──(D8: bayar berhasil?)──Tidak──> [Sheet Gagal: Coba lagi / Pesan ulang]
    │                                   │
    │                                   Ya
    │                                   v
    ├── [Pesanan Saya] <──────── [P10 Konfirmasi]
    └── [Profil]
```

## 5. Spesifikasi per Layar (`P1`–`P10`, `P13`, `Pesanan Saya`, `Profil`)

| Layar | Tujuan | Komponen Utama | Microcopy Kunci |
| --- | --- | --- | --- |
| `P1 Beranda` | Pintu masuk alur tiket pesawat & menu utama | Header `"Traveloka"`, tombol aktif `"Tiket Pesawat"`, tombol cabang `"Hotel"`, `"Kereta"`, `"Mobil"` (toast di luar alur), banner promo ilustrasi, menu bawah 4 item | `"Di luar alur prototype ini."` |
| `P2 Pencarian` | Memilih tanggal keberangkatan rute tetap | Field read-only `"Surabaya (SUB)"` & `"Denpasar (DPS)"`, 3 chip tanggal (`+13`, `+14` default, `+15`), keterangan penumpang, tombol `"Cari penerbangan"` | `"1 penumpang dewasa · Ekonomi"` |
| `P3 Hasil` | Membandingkan jadwal dan estimasi total | Header `"SUB -> DPS"`, chip tanggal (label `"Tidak ada"` untuk `+13`), pengurut `"Termurah"` / `"Paling pagi"`, kartu penerbangan, blok kosong + saran `+14` | `"Tidak ada penerbangan pada tanggal ini."`, `"Estimasi total ... (termasuk biaya layanan; belum termasuk layanan tambahan)"` |
| `P4 Detail` | Konfirmasi pilihan penerbangan & biaya dasar | Kartu jadwal, kartu `"Ringkasan harga"` (Tiket, Biaya layanan `Rp47.993`, Estimasi total), bilah bawah + `"Pilih tiket ini"` | `"Belum termasuk layanan tambahan yang Anda pilih nanti."` |
| `P5 Data Penumpang` | Mengisi dan memvalidasi data kontak | Indikator langkah `1 Data`, input `"Nama lengkap"` & `"Nomor ponsel"`, pesan galat spesifik per field, bilah bawah `"Lanjut"` | `"Nama lengkap minimal 3 huruf."`, `"Nomor ponsel harus 9–13 angka."` |
| `P6 Layanan Tambahan` | Memutuskan layanan berbayar secara sadar | Indikator langkah `2 Layanan`, kartu ringkasan abu-abu, Kartu `Asuransi Keterlambatan` (`Rp250.000`), Kartu `Pesan Mobil Bandara` (`Rp100.000`), radio tanpa bawaan, tombol `"Tidak untuk semua layanan"`, `"Butuh bantuan? >"`, bilah bawah total + chip + `"Lihat rincian biaya >"` + `"Lanjut"` | `"Layanan Tambahan (berbayar)"`, `"Pilih Ya atau Tidak untuk tiap layanan. Tiket Anda tidak terpengaruh."`, `"Pilih untuk n layanan"` |
| `P7 Detail Layanan` (sheet) | Menjelaskan manfaat dan syarat | Judul layanan, harga, daftar manfaat ilustrasi, penegasan dampak tiket, tombol `"Tutup"` | `Memilih "Tidak" tidak memengaruhi tiket Anda.` |
| `P8 Rincian Biaya` (sheet) | Menjelaskan komponen harga & perubahan | Daftar Tiket pergi, Asuransi, Mobil, Biaya layanan `Rp47.993`, Total, catatan perubahan terakhir, tombol `"Tutup"` | `"Perubahan terakhir: ..."` |
| `P13 Bantuan` (sheet) | Menjawab kebingungan layanan & harga | Cara ubah layanan, asal selisih harga, tombol `"Hubungi bantuan (chat)"` (toast simulasi), tombol `"Tutup"` | `"Cara mengubah layanan tambahan: ubah pilihan Ya/Tidak di halaman Layanan Tambahan sebelum membayar."` |
| `P9 Pembayaran` | Membayar dalam batas waktu & menangani gagal | Indikator `3 Bayar`, timer `"Bayar dalam 24:59"`, rincian + `"Ubah layanan tambahan"`, radio metode (`Virtual Account`, `Dompet Digital`, `Kartu Kredit/Debit`), toggle simulasi gagal, tombol `"Bayar"`, sheet Gagal | `"Pilih metode pembayaran terlebih dahulu"`, `"Pilihan layanan Anda tetap tersimpan."` |
| `P10 Konfirmasi` | Menampilkan bukti pemesanan berhasil | Ikon centang + `"Pemesanan berhasil"`, kode `TRV-DEMO-001`, jadwal, rincian & `"Total dibayar"`, metode bayar, `"Lihat e-tiket"`, `"Kelola layanan tambahan >"`, `"Butuh bantuan? >"`, `"Kembali ke Beranda"` | `"Pemesanan berhasil"` |
| `Pesanan Saya` | Melihat riwayat pesanan sesi aktif | Kartu pesanan tersimpan dari database (atau status kosong + CTA cari tiket) | `"Belum ada pesanan di sesi ini."` |
| `Profil` | Menampilkan profil persona ilustrasi | Kartu persona **Nara**, tombol isi cepat data Nara, ringkasan data penumpang sesi aktif | `"Persona Ilustrasi"` |

## 6. Keadaan Galat dan *Edge Case*

- **Tanggal `+13 hari` kosong (`D1`)**: Menampilkan pesan kosong yang informatif dan tombol aksi satu ketukan untuk berpindah ke tanggal `+14 hari`.
- **Validasi `P5` gagal (`D3`)**: Menampilkan pesan galat di bawah input yang bermasalah tanpa menghapus input lain yang sudah benar.
- **Lanjut di `P6` sebelum semua layanan dijawab (`D5`)**: Tombol bawah tetap abu-abu putus-putus (`Pilih untuk n layanan`), klik akan memunculkan toast `"Pilih Ya atau Tidak untuk <nama layanan>"`, menyorot kartu terkait, dan menggulir ke kartu tersebut; di sisi server (`POST`), PHP juga menolak penyimpanan ke tahap bayar dan mengembalikan pesan galat spesifik.
- **Simulasi pembayaran gagal (`D8`)**: Menampilkan sheet gagal dengan opsi `Coba lagi` (mempertahankan pilihan layanan dan data penumpang) atau `Pesan ulang` (kembali ke `P3`).
- **Timer pembayaran `24:59` habis**: Draf pembayaran kedaluwarsa di server, status diarahkan ulang dengan pesan pemberitahuan.
