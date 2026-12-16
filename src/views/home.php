<?php

declare(strict_types=1);
?>
<section class="card-muted" aria-label="Pengantar prototype">
  <div style="font-weight:700;font-size:13px;">Simulasi Pemesanan Tiket Pesawat</div>
  <div style="font-size:12px;color:var(--text-secondary);">
    Prototype wireframe PHP + MySQL untuk tugas Rekayasa Interaksi. Semua
    harga dan jadwal bersifat ilustrasi.
  </div>
</section>

<section aria-label="Menu layanan">
  <div style="font-size:12px;font-weight:700;margin-bottom:8px;">Pilih layanan</div>
  <div class="service-grid">
    <a class="btn btn-primary service-tile" href="<?= e(route_url('search')) ?>">
      <span>Tiket Pesawat</span>
      <span class="service-tile-sub">Aktif &middot; Mulai alur</span>
    </a>

    <button
      type="button"
      class="btn btn-dashed service-tile"
      data-toast-msg="Di luar alur prototype ini."
    >
      <span>Hotel</span>
      <span class="service-tile-sub">Di luar prototype</span>
    </button>

    <button
      type="button"
      class="btn btn-dashed service-tile"
      data-toast-msg="Di luar alur prototype ini."
    >
      <span>Kereta</span>
      <span class="service-tile-sub">Di luar prototype</span>
    </button>

    <button
      type="button"
      class="btn btn-dashed service-tile"
      data-toast-msg="Di luar alur prototype ini."
    >
      <span>Mobil</span>
      <span class="service-tile-sub">Di luar prototype</span>
    </button>
  </div>
</section>

<section class="promo-wireframe" aria-label="Banner promo ilustrasi">
  <div class="row-between">
    <strong style="font-size:13px;">Promo Ilustrasi</strong>
    <span class="badge-outline">Wireframe</span>
  </div>
  <div class="promo-graphic">[ BANNER PROMO ILUSTRASI ]</div>
  <div style="font-size:12px;color:var(--text-secondary);">
    Contoh rute SUB &rarr; DPS tersedia untuk pengujian alur layanan tambahan.
  </div>
</section>

<?php ob_start(); ?>
<nav class="home-bottom-nav" aria-label="Menu bawah">
  <a href="<?= e(route_url('home')) ?>" class="nav-item-btn is-active" aria-current="page">Beranda</a>
  <a href="<?= e(route_url('orders')) ?>" class="nav-item-btn">Pesanan Saya</a>
  <a href="<?= e(route_url('help', ['from' => 'home'])) ?>" class="nav-item-btn" data-open-sheet="help">Bantuan</a>
  <a href="<?= e(route_url('profile')) ?>" class="nav-item-btn">Profil</a>
</nav>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>
