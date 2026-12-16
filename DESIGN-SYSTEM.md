# DESIGN-SYSTEM — Sistem Desain Wireframe Grayscale (`tiket-prd-ux-skill`)

Dokumen ini menetapkan token visual, spesifikasi komponen, aturan kontras, target sentuh, dan standar aksesibilitas WCAG AA untuk prototype berbasis PHP + CSS murni.

## 1. Token Desain (CSS Variables)

### Palet Warna (Grayscale Ketat)
| Token | Mode Terang (Default) | Mode Gelap (Opsional) | Penggunaan |
| --- | --- | --- | --- |
| `--bg-page` | `#f5f5f5` | `#111111` | Latar halaman luar bingkai ponsel |
| `--bg-surface` | `#ffffff` | `#1b1b1b` | Latar bingkai ponsel, kartu, input, sheet |
| `--bg-muted` | `#eeeeee` | `#2a2a2a` | Kartu ringkasan, field read-only, banner timer |
| `--bg-muted-alt` | `#e6e6e6` | `#333333` | Tombol Lanjut belum lengkap, sorotan error |
| `--bg-inverse` | `#000000` | `#ffffff` | Tombol utama, langkah aktif, chip status, toast |
| `--text-primary` | `#000000` | `#f5f5f5` | Teks utama, judul, nominal |
| `--text-secondary` | `#333333` | `#dcdcdc` | Metadata penerbangan, deskripsi |
| `--text-muted` | `#555555` | `#b0b0b0` | Subjudul kecil, catatan penjelasan |
| `--text-inverse` | `#ffffff` | `#000000` | Teks di atas `--bg-inverse` |
| `--border-color` | `#000000` | `#e5e5e5` | Garis tepi `1.5px` standar wireframe |
| `--border-subtle` | `#b8b8b8` | `#666666` | Pemisah ringan internal |

### Tipografi, Spasi, Border, & Radius
- **Font Stack**: `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif`.
- **Skala Ukuran**:
  - Judul header: `16px` (`700`)
  - Total harga bilah bawah: `17px`–`18px` (`800`)
  - Teks isi standar: `14px` (`line-height: 1.45`)
  - Label radio & sub-detail: `12.5px`–`13px` (`600`)
  - Keterangan kecil / label bilah: `11px`–`11.5px`
- **Spasi**: `4px`, `6px`, `8px`, `10px`, `12px`, `14px`, `16px`.
- **Border & Radius**:
  - Ketebalan standar: `1.5px solid var(--border-color)`.
  - Ketebalan kartu terpilih (`Ya`) / sorotan error: `3px solid var(--border-color)`.
  - Radius tombol/input/chip: `8px` (`--radius-sm`).
  - Radius kartu/banner: `10px` (`--radius-md`).
  - Bingkai ponsel: `360px × 700px` pada desktop (border `2px`, radius `18px`), mengisi lebar penuh hingga `420px` di layar sempit (`<= 740px`).

## 2. Spesifikasi Komponen

1. **Tombol Utama (`.btn-primary`)**: Latar `--bg-inverse` (`#000`), teks `--text-inverse` (`#FFF`), border `1.5px solid`. Dipakai untuk aksi primer di kanan bawah (`Pilih tiket ini`, `Lanjut`, `Bayar`, `Cari penerbangan`).
2. **Tombol Sekunder (`.btn-secondary`)**: Latar `--bg-surface`, teks `--text-primary`, border `1.5px solid`.
3. **Tombol Cabang / Di Luar Alur (`.btn-dashed`)**: Latar `--bg-surface`, border `1.5px dashed`. Dipakai untuk `Hotel`, `Kereta`, `Mobil`, dan `Tidak untuk semua layanan`.
4. **Tombol Belum Lengkap (`.btn-incomplete`)**: Latar `--bg-muted-alt`, border `1.5px dashed`, `aria-disabled="true"`.
5. **Kartu (`.card`, `.card-muted`, `.card-selected-thick`)**: Padding `12px`, radius `10px`. Kartu layanan tambahan dengan pilihan `Ya` memakai `.card-selected-thick` (`3px`).
6. **Radio Asli (`.radio-option` + `<input type="radio">`)**: Area klik penuh pada `<label>` dengan tinggi minimal `44px`, radio native terlihat jelas (`16px × 16px`, `accent-color: #000`).
7. **Chip Status (`.badge-solid`, `.badge-outline`)**: Chip hitam `DITAMBAHKAN` dan `+Rp250.000 Asuransi` di bilah bawah; chip outline untuk keterangan metadata.
8. **Indikator Langkah (`.step-bar`)**: Grid 3 kolom (`1 Data`, `2 Layanan`, `3 Bayar`), langkah aktif berlatar hitam, langkah selesai berlatar `--bg-muted`.
9. **Kartu Ringkasan (`.card-muted`)**: Menampilkan `Layanan ditambahkan: n dari 2`, `Tambahan biaya`, dan `Sudah dijawab: x dari 2`.
10. **Bilah Total Bawah (`.phone-bottom-bar`)**: Menempel di bagian bawah bingkai ponsel (tidak ikut tergulir) dengan ringkasan total di kiri dan tombol aksi primer di kanan.
11. **Bottom Sheet (`.sheet-backdrop`, `.sheet-panel`)**: Overlay di dalam bingkai ponsel (`max-height: 82%`, gulir internal, radius atas `14px`) untuk `P7 Detail Layanan`, `P8 Rincian Biaya`, `P13 Bantuan`, dan `Pembayaran Gagal`.
12. **Toast (`.toast-container`, `.toast-box`)**: Melayang di bagian bawah konten di atas bilah bawah, latar hitam teks putih.
13. **Input & Pesan Galat (`.field-input`, `.field-error`)**: Border `1.5px` (menjadi `2px` saat error), pesan galat spesifik dengan garis aksen kiri `3px` di bawah input terkait.

## 3. Kontras, Target Sentuh, & Aksesibilitas (WCAG AA)

- **Rasio Kontras**:
  - `#000000` di atas `#FFFFFF`: `21:1` (jauh di atas batas AA `4.5:1`).
  - `#000000` di atas `#EEEEEE` / `#E6E6E6`: `> 15:1`.
  - `#555555` di atas `#FFFFFF`: `7.46:1` (memenuhi AA/AAA).
  - Pada mode gelap (`#F5F5F5` di atas `#1B1B1B`): `> 15:1`.
- **Target Sentuh Minimum**: Semua tombol utama, tombol kembali (`34px`–`40px` dalam area klik memadai -> atur minimal `40px × 40px` / padding cukup), opsi radio, dan chip tanggal dirancang nyaman disentuh di layar `360px` (`min-height: 44px` untuk tombol & opsi radio).
- **Semantik & Fokus**:
  - Semua kontrol klik menggunakan `<button>` atau `<a>` yang semantik (bukan `<div>` klik).
  - Setiap grup radio memiliki `role="radiogroup"` dan `aria-label`.
  - Fokus keyboard selalu terlihat (`outline: 2.5px solid var(--focus-ring); outline-offset: 2px` pada `:focus-visible`).
  - Sheet memiliki `role="dialog"` dan `aria-modal="true"`.
