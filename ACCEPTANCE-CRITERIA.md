# ACCEPTANCE-CRITERIA — Kriteria Penerimaan (`tiket-prd-ux-skill`)

Setiap kriteria ditulis dalam format **Given / When / Then** dan dipetakan ke kebutuhan `UX-01`–`UX-09` serta alur utama `D1`–`D8`.

## Daftar Kriteria Penerimaan (`AC-01` s.d. `AC-18`)

| ID | Cakupan | Given | When | Then | Status |
| --- | --- | --- | --- | --- | --- |
| `AC-01` | Alur `P1` | Pengguna berada di `P1 Beranda` | Pengguna menekan `Hotel`, `Kereta`, atau `Mobil` | Muncul toast `"Di luar alur prototype ini."` dan layar tetap di `P1` | `PASS` |
| `AC-02` | Alur `P1`–`P2` | Pengguna berada di `P1 Beranda` | Pengguna menekan `Tiket Pesawat` | Sistem berpindah ke `P2 Pencarian` dengan Asal `Surabaya (SUB)`, Tujuan `Denpasar (DPS)` read-only, dan tanggal `+14 hari` terpilih bawaan | `PASS` |
| `AC-03` | `D1` (`P2`–`P3`) | Pengguna berada di `P2` atau `P3` | Pengguna memilih tanggal `+13 hari` dan mencari | `P3` menampilkan `"Tidak ada penerbangan pada tanggal ini."` dan tombol saran tanggal terdekat (`+14 hari`) | `PASS` |
| `AC-04` | `D1` recovery | Pesan kosong `+13 hari` tampil di `P3` | Pengguna menekan tombol saran tanggal terdekat (`+14`) | `P3` menampilkan 4 penerbangan (`09:05 Lion Air`, `07:00 Super Air Jet`, `07:40 Batik Air`, `11:05 Lion Air`) | `PASS` |
| `AC-05` | `UX-05`, `D2` | Daftar penerbangan tampil di `P3` | Pengguna beralih antara pengurut `Termurah` dan `Paling pagi` | `Termurah` menempatkan `Lion Air 09:05 (Rp2.035.215)` di urutan pertama; `Paling pagi` menempatkan `Super Air Jet 07:00` di urutan pertama; tiap kartu menampilkan `Estimasi total` (`harga + Rp47.993`) | `PASS` |
| `AC-06` | `UX-05` (`P4`) | Pengguna memilih `Lion Air 09:05` | Halaman `P4 Detail Penerbangan` terbuka | Kartu `Ringkasan harga` menampilkan Tiket `Rp2.035.215`, Biaya layanan `Rp47.993`, Estimasi total `Rp2.083.208`, serta catatan belum termasuk layanan tambahan | `PASS` |
| `AC-07` | `D3` (`P5`) | Pengguna berada di `P5 Data Penumpang` | Pengguna menekan `Lanjut` dengan nama `"Al"` dan ponsel `"123"` (atau kosong) | Halaman tetap di `P5` dan menampilkan pesan galat spesifik di bawah masing-masing input | `PASS` |
| `AC-08` | `D3` (`P5`–`P6`) | Pengguna mengisi nama >= 3 huruf dan ponsel 9–13 angka | Pengguna menekan `Lanjut` | Data penumpang tersimpan di MySQL dan pengguna masuk ke `P6 Layanan Tambahan (berbayar)` | `PASS` |
| `AC-09` | `UX-02` (`P6`) | Pengguna baru masuk ke `P6` | Pengguna belum memilih apa pun | Kedua layanan tidak memiliki radio terpilih bawaan (`Sudah dijawab: 0 dari 2`) dan tombol bawah bertuliskan `"Pilih untuk 2 layanan"` | `PASS` |
| `AC-10` | `UX-02`, `D5` (`P6`) | Minimal satu layanan di `P6` belum dijawab | Pengguna menekan tombol bawah (`Pilih untuk n layanan`) | Muncul toast `"Pilih Ya atau Tidak untuk <nama layanan>"`, kartu yang belum dijawab tersorot, halaman menggulir ke kartu tersebut, dan tidak berpindah ke `P9` | `PASS` |
| `AC-11` | `UX-01`, `UX-03` (`P6`) | Pengguna berada di `P6` | Pengguna memilih `Ya, tambahkan (+Rp250.000)` pada Asuransi Keterlambatan | Kartu Asuransi berbingkai tebal dan menampilkan chip `DITAMBAHKAN`; bilah bawah menampilkan chip hitam `"+Rp250.000 Asuransi"`, total berubah menjadi `Rp2.333.208`, dan tombol menjadi `"Pilih untuk 1 layanan"` | `PASS` |
| `AC-12` | `UX-02`, `UX-03` (`P6`) | Kedua layanan belum dipilih atau baru satu dipilih | Pengguna memilih `Tidak, terima kasih` untuk layanan kedua atau menekan `"Tidak untuk semua layanan"` | `Sudah dijawab: 2 dari 2` tercapai dan tombol bawah berubah aktif menjadi `"Lanjut"` | `PASS` |
| `AC-13` | `UX-03`, `UX-07`, `D4` (`P7`) | Pengguna berada di `P6` | Pengguna menekan `"Lihat detail layanan >"` | Sheet `P7 Detail Layanan` terbuka, memuat manfaat, harga, kalimat `Memilih "Tidak" tidak memengaruhi tiket Anda.`, dan dapat ditutup dengan tombol `Tutup` | `PASS` |
| `AC-14` | `UX-04` (`P8`) | Pengguna telah mengubah layanan di `P6` | Pengguna menekan `"Lihat rincian biaya >"` | Sheet `P8 Rincian Biaya` menampilkan Tiket pergi, status kedua layanan, Biaya layanan `Rp47.993`, Total identik dengan `P6`, serta baris `"Perubahan terakhir: ..."` | `PASS` |
| `AC-15` | `UX-08` (`P13`) | Pengguna berada di `P6`, `P9`, `P10`, atau menu bawah | Pengguna menekan `"Butuh bantuan? >"` atau menu `Bantuan` | Sheet `P13 Bantuan` terbuka dengan panduan ubah layanan & asal selisih harga serta tombol `"Hubungi bantuan (chat)"` yang memicu toast simulasi | `PASS` |
| `AC-16` | `UX-04`, `D6/D7` (`P9`) | Pengguna berada di `P9 Pembayaran` | Pengguna menekan `"Ubah layanan tambahan"` lalu kembali ke `P6` | Pilihan layanan sebelumnya tetap tersimpan; kembali ke `P9` menampilkan timer hitung mundur `24:xx` | `PASS` |
| `AC-17` | `D8` (`P9`) | Pengguna di `P9` belum memilih metode bayar / mengaktifkan toggle gagal | Pengguna menekan `Bayar` | Tanpa metode -> toast `"Pilih metode pembayaran terlebih dahulu"`; dengan metode + toggle gagal -> muncul sheet `Pembayaran Gagal` dengan `"Pilihan layanan Anda tetap tersimpan."`, `Coba lagi` menutup sheet & mematikan toggle, `Pesan ulang` menuju `P3` | `PASS` |
| `AC-18` | `UX-09`, `Nav` (`P10` & global) | Pembayaran berhasil tanpa toggle gagal | Pengguna melihat `P10` lalu memeriksa `Pesanan Saya`, `Profil`, tombol `<-`, dan `Mulai ulang` | `P10` menampilkan `"Pemesanan berhasil"`, kode `TRV-DEMO-001` (atau `TRV-DEMO-*` berurutan di sesi DB aktif), `Total dibayar` konsisten (`Rp2.333.208`), `Pesanan Saya` menampilkan pesanan selesai, tombol kembali `<-` mempertahankan data, dan `Mulai ulang` mereset seluruh sesi | `PASS` |

## Daftar Periksa Eksekusi Pass/Fail

Salin status aktual ke [docs/hasil-acceptance.md](docs/hasil-acceptance.md) setelah menjalankan uji langsung di browser pada URL deploy.

- [x] `AC-01` s.d. `AC-06` (Alur Awal, Tanggal Kosong, Sortir, & Estimasi Harga) — **PASS (Live 17 Des 2026)**
- [x] `AC-07` s.d. `AC-08` (Validasi Penumpang Client & Server) — **PASS (Live 17 Des 2026)**
- [x] `AC-09` s.d. `AC-15` (Inti Rancangan P6, P7, P8, P13) — **PASS (Live 17 Des 2026)**
- [x] `AC-16` s.d. `AC-18` (Pembayaran, Simulasi Gagal, Konfirmasi, Pesanan Saya, Navigasi) — **PASS (Live 17 Des 2026)**
