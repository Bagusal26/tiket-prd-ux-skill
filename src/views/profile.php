<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $booking */
/** @var array{full_name?:string,phone?:string} $prefill */
$displayName = $booking['passenger_name'] ?? ($prefill['full_name'] ?? 'Belum diisi');
$displayPhone = $booking['passenger_phone'] ?? ($prefill['phone'] ?? 'Belum diisi');
?>
<section class="card" aria-label="Persona ilustrasi">
  <div class="row-between">
    <strong style="font-size:15px;">Nara</strong>
    <span class="badge-outline">Persona Ilustrasi</span>
  </div>
  <div style="font-size:12px;color:var(--text-secondary);">
    Mahasiswa 18&ndash;22 tahun &middot; Pemesan mandiri &middot; Sensitif
    harga &middot; Memesan lewat ponsel.
  </div>
  <form method="post" action="<?= e(route_url('profile')) ?>" style="margin:0;">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="fill_nara">
    <button type="submit" class="btn btn-secondary btn-compact btn-full">
      Isi data contoh Nara untuk formulir penumpang
    </button>
  </form>
</section>

<section class="card" aria-label="Data penumpang sesi ini">
  <strong style="font-size:13.5px;">Data penumpang di sesi ini</strong>
  <div class="row-between" style="font-size:12.5px;">
    <span>Nama lengkap</span>
    <strong><?= e((string) $displayName) ?></strong>
  </div>
  <div class="row-between" style="font-size:12.5px;">
    <span>Nomor ponsel</span>
    <strong><?= e((string) $displayPhone) ?></strong>
  </div>
</section>

<section class="card-muted" style="font-size:12px;">
  Catatan: halaman ini adalah simulasi profil persona tanpa akun permanen.
</section>

<div>
  <a href="<?= e(route_url('help', ['from' => 'profile'])) ?>" class="link-btn" data-open-sheet="help">
    Butuh bantuan? &gt;
  </a>
</div>

<?php ob_start(); ?>
<nav class="home-bottom-nav" aria-label="Menu bawah">
  <a href="<?= e(route_url('home')) ?>" class="nav-item-btn">Beranda</a>
  <a href="<?= e(route_url('orders')) ?>" class="nav-item-btn">Pesanan Saya</a>
  <a href="<?= e(route_url('help', ['from' => 'profile'])) ?>" class="nav-item-btn" data-open-sheet="help">Bantuan</a>
  <a href="<?= e(route_url('profile')) ?>" class="nav-item-btn is-active" aria-current="page">Profil</a>
</nav>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>
