# INTERACTION-SPEC — Spesifikasi Interaksi (`tiket-prd-ux-skill`)

Dokumen ini mendefinisikan keadaan, event, transisi, aturan validasi, pembaruan real-time, perilaku scroll, fokus keyboard, dan durasi umpan balik untuk setiap layar.

## 1. Keadaan & Transisi Global

- **Navigasi Kembali (`<-`)**: Tersedia di kiri atas pada semua layar alur kecuali `P1` dan `P10`. Menekan tombol kembali menjaga data yang sudah tersimpan di database/sesi tetap utuh.
- **Toast Notifikasi**:
  - Posisi di atas bilah bawah di dalam bingkai ponsel.
  - Durasi tampil: `3200 ms` (otomatis hilang; timer lama dibatalkan jika toast baru dipicu).
  - Atribut aksesibilitas: `role="status"` dan `aria-live="polite"`.
- **Fokus Keyboard**:
  - Seluruh elemen interaktif menggunakan `<button>`, `<a href>`, `<input>`, dan `<label>` asli.
  - Urutan Tab mengikuti urutan visual dari atas ke bawah (header -> konten -> bilah bawah).
  - Saat bottom sheet (`P7`, `P8`, `P13`, `Gagal`) dibuka, fokus dipindahkan ke judul/tombol tutup sheet dan tombol `Escape` menutup sheet (kecuali sheet Gagal yang mewajibkan pilihan `Coba lagi` / `Pesan ulang`).

## 2. Matriks Keadaan & Interaksi per Layar

### P1 Beranda
- **Keadaan Awal**: Tombol `Tiket Pesawat` aktif (hitam); tombol `Hotel`, `Kereta`, `Mobil` berbingkai putus-putus; menu bawah menyorot `Beranda`.
- **Event**:
  - Klik `Tiket Pesawat` -> navigasi ke `P2`.
  - Klik `Hotel` / `Kereta` / `Mobil` -> memunculkan toast `"Di luar alur prototype ini."`.
  - Klik menu bawah `Pesanan Saya` / `Bantuan` / `Profil` -> pindah ke `Pesanan Saya` / buka sheet `P13` / pindah ke `Profil`.

### P2 Pencarian Tiket Pesawat
- **Keadaan Awal**: Asal `Surabaya (SUB)` dan Tujuan `Denpasar (DPS)` *read-only*; tanggal `+14 hari` terpilih secara bawaan.
- **Event**: Klik chip tanggal (`+13`, `+14`, `+15`) mengubah pilihan aktif; klik `Cari penerbangan` -> navigasi ke `P3` dengan `offset` terpilih.

### P3 Hasil Pencarian
- **Keadaan Awal / Memuat**: Menampilkan daftar 4 penerbangan terurut `Termurah` (`+14` atau `+15`), atau keadaan kosong (`+13`).
- **Event**:
  - Klik chip tanggal -> memuat hasil untuk tanggal tersebut (`+13` menampilkan pesan kosong + tombol saran tanggal `+14`).
  - Klik `Termurah` / `Paling pagi` -> mengurutkan daftar berdasarkan `base_price ASC` / `departure_time ASC`.
  - Klik kartu penerbangan -> navigasi ke `P4`.

### P4 Detail Penerbangan
- **Keadaan Awal**: Menampilkan jadwal dan `Ringkasan harga` (`Tiket`, `Biaya layanan Rp47.993`, `Estimasi total`).
- **Event**: Klik `Pilih tiket ini` (`POST`) -> menyimpan/memperbarui draf booking di MySQL lalu mengarahkan ke `P5`.

### P5 Data Penumpang (Langkah 1)
- **Keadaan Awal / Terisi**: Mengisi nilai lama jika pengguna kembali dari `P6` (atau dari tombol isi contoh Nara di `Profil`).
- **Keadaan Galat**:
  - Nama lengkap: minimal 3 huruf alfabet (`A-Z`/`a-z`). Jika kurang -> pesan galat tepat di bawah input nama: `"Nama lengkap harus berisi minimal 3 huruf."`.
  - Nomor ponsel: setelah menghapus spasi/strip, harus `^\d{9,13}$`. Jika gagal -> pesan galat tepat di bawah input ponsel: `"Nomor ponsel harus terdiri dari 9 sampai 13 angka."`.
  - Fokus dipindahkan ke input pertama yang galat saat submit gagal.
- **Validasi**: Dijalankan di browser (sebelum kirim atau saat submit) **dan** wajib divalidasi ulang di server PHP (`validate_passenger_input`).

### P6 Layanan Tambahan (Berbayar — Langkah 2)
- **Keadaan Awal**: Kedua radio (`Asuransi Keterlambatan`, `Pesan Mobil Bandara`) berstatus **belum dipilih** (`null`). Ringkasan menampilkan `Layanan ditambahkan: 0 dari 2`, `Tambahan biaya: Rp0`, `Sudah dijawab: 0 dari 2`. Tombol aksi bawah bertuliskan `"Pilih untuk 2 layanan"` dengan gaya nonaktif/putus-putus.
- **Pembaruan Real-time (Saat Radio Berubah)**:
  - Memilih `Ya` pada Asuransi -> kartu mendapat bingkai tebal (`3px solid #000`) + chip `"DITAMBAHKAN · +Rp250.000"`, bilah bawah menampilkan chip hitam `"+Rp250.000 Asuransi"`, total bertambah `+Rp250.000`.
  - Memilih `Ya` pada Mobil Bandara -> kartu mendapat bingkai tebal + chip `"DITAMBAHKAN · +Rp100.000"`, bilah bawah menampilkan chip hitam `"+Rp100.000 Mobil"`, total bertambah `+Rp100.000`.
  - Memilih `Tidak, terima kasih (tiket tidak terpengaruh)` -> chip ditambahkan hilang, total berkurang sesuai harga layanan.
  - Klik `Tidak untuk semua layanan` -> kedua grup radio diset ke `Tidak` dan ringkasan berubah menjadi `Sudah dijawab: 2 dari 2`, `Tambahan biaya: Rp0`.
- **Aturan Tombol `Lanjut` & Pesan Pengganti**:
  - Selama `answeredCount < 2`: tombol tidak memakai atribut HTML `disabled` agar tetap bisa ditekan dan memberi umpan balik; tampil dengan kelas `.btn-incomplete` (latar abu-abu, border putus-putus), `aria-disabled="true"`, dan teks `"Pilih untuk 2 layanan"` atau `"Pilih untuk 1 layanan"`.
  - Saat `answeredCount === 2`: tombol berubah menjadi `.btn-primary` (hitam solid) dengan teks `"Lanjut"`.
- **Perilaku Klik Saat Belum Lengkap**:
  1. Mencegah pengiriman form ke `P9`.
  2. Menentukan kartu pertama yang belum dijawab (`Asuransi Keterlambatan` atau `Pesan Mobil Bandara`).
  3. Menampilkan toast `"Pilih Ya atau Tidak untuk <nama layanan>"`.
  4. Memberi kelas sorotan `.card-highlight-error` selama `2200 ms` pada kartu tersebut.
  5. Memanggil `scrollIntoView({ behavior: 'smooth', block: 'center' })` menuju kartu tersebut dan memindahkan fokus ke radio pertamanya.
- **Sheet Pendukung di `P6`**:
  - Klik `Lihat detail layanan >` -> membuka sheet `P7` dengan data layanan terkait.
  - Klik `Lihat rincian biaya >` -> membuka sheet `P8` dengan nominal dan `Perubahan terakhir` mutakhir (mengikuti pilihan radio saat ini di halaman).
  - Klik `Butuh bantuan? >` -> membuka sheet `P13`.

### P9 Pembayaran (Langkah 3)
- **Keadaan Awal**: Indikator `3 Bayar` aktif; timer `Bayar dalam MM:SS` berjalan mundur per `1000 ms` berdasarkan selisih `payment_expires_at` dari server (`1499` detik = `24:59` saat awal). Tidak ada metode bayar bawaan. Tombol `Bayar` berstatus belum siap (`.btn-incomplete`, `aria-disabled="true"`).
- **Event**:
  - Klik `Ubah layanan tambahan` -> kembali ke `P6` dengan pilihan `booking_addons` tetap tersimpan di database.
  - Klik `Bayar` tanpa memilih metode -> mencegah submit dan memunculkan toast `"Pilih metode pembayaran terlebih dahulu"`.
  - Memilih salah satu metode (`Virtual Account`, `Dompet Digital`, `Kartu Kredit/Debit`) -> tombol `Bayar` menjadi `.btn-primary` (hitam solid).
  - Submit saat toggle `Simulasikan pembayaran gagal` aktif -> server mencatat attempt `failed` di tabel `payments` dan menampilkan sheet `Pembayaran Gagal` (`"Pilihan layanan Anda tetap tersimpan."`):
    - Klik `Coba lagi` -> menutup sheet gagal dan menonaktifkan checkbox simulasi gagal.
    - Klik `Pesan ulang` -> mengarahkan ke `P3`.
  - Saat timer mencapai `00:00` -> tombol bayar tidak lagi menerima transaksi baru, memunculkan toast `"Waktu pembayaran habis. Pemesanan dimulai ulang."`, dan kembali ke `P2`/`P1`.

### P10 Konfirmasi Pemesanan
- **Keadaan Awal**: Tidak ada tombol kembali di header. Menampilkan centang, `"Pemesanan berhasil"`, kode `TRV-DEMO-001` (atau kode unik sesi dari DB), rincian biaya, dan metode bayar.
- **Event**:
  - Klik `Lihat e-tiket` -> toast `"Simulasi: E-tiket ditampilkan (data ilustrasi)."`.
  - Klik `Kelola layanan tambahan >` -> toast `"Simulasi: Hubungi bantuan untuk mengelola layanan setelah pembayaran."`.
  - Klik `Butuh bantuan? >` -> membuka sheet `P13`.
  - Klik `Kembali ke Beranda` -> membersihkan draf checkout aktif (pesanan selesai tetap terlihat di `Pesanan Saya`) dan mengarahkan ke `P1`.
