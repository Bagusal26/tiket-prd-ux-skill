<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $orders */
/** @var array<int, array<string, mixed>> $addons */
?>
<div class="card-muted" style="font-size:12px;">
  Daftar pesanan yang selesai pada sesi prototype ini (tersimpan di MySQL).
</div>

<?php if (count($orders) === 0): ?>
  <section class="card" style="padding:16px;gap:10px;">
    <strong style="font-size:14px;">Belum ada pesanan di sesi ini</strong>
    <div style="font-size:12.5px;color:var(--text-secondary);">
      Selesaikan pemesanan hingga halaman Konfirmasi untuk melihat e-tiket dan
      rincian di sini.
    </div>
    <a class="btn btn-primary btn-full" href="<?= e(route_url('search')) ?>">Cari Tiket Pesawat</a>
  </section>
<?php else: ?>
  <?php foreach ($orders as $order): ?>
    <?php
      $decisions = is_array($order['addon_decisions'] ?? null) ? $order['addon_decisions'] : [];
      $dep = substr((string) $order['departure_time'], 0, 5);
      $arr = substr((string) $order['arrival_time'], 0, 5);
    ?>
    <section class="card" aria-label="Pesanan <?= e((string) $order['booking_code']) ?>">
      <div class="row-between">
        <strong style="font-size:13.5px;"><?= e((string) $order['booking_code']) ?></strong>
        <span class="badge-solid">BERHASIL</span>
      </div>
      <div style="font-size:13px;font-weight:700;">
        <?= e((string) $order['origin_code']) ?> &rarr; <?= e((string) $order['destination_code']) ?>
      </div>
      <div style="font-size:12px;color:var(--text-secondary);">
        <?= e((string) $order['flight_date']) ?> &middot; <?= e((string) $order['airline']) ?>
        (<?= e((string) $order['flight_code']) ?>)
      </div>
      <div style="font-size:12px;">Jam: <?= e($dep) ?> &rarr; <?= e($arr) ?></div>
      <?php if (!empty($order['passenger_name'])): ?>
        <div style="font-size:12px;">Penumpang: <strong><?= e((string) $order['passenger_name']) ?></strong></div>
      <?php endif; ?>
      <hr class="row-divider">
      <?php foreach ($addons as $addon): ?>
        <?php $aid = (int) $addon['id']; ?>
        <div class="row-between" style="font-size:12px;">
          <span><?= e((string) $addon['name']) ?></span>
          <span><?= ($decisions[$aid] ?? 'no') === 'yes' ? 'Ditambahkan' : 'Tidak ditambahkan' ?></span>
        </div>
      <?php endforeach; ?>
      <div class="row-between row-total">
        <span>Total dibayar</span>
        <span><?= e(format_rp((int) $order['total_amount'])) ?></span>
      </div>
      <div style="font-size:11.5px;color:var(--text-muted);">
        Metode: <?= e((string) ($order['payment_method'] ?: '-')) ?>
      </div>
      <button
        type="button"
        class="btn btn-secondary btn-full btn-compact"
        data-toast-msg="Simulasi: E-tiket ditampilkan (data ilustrasi)."
      >
        Lihat e-tiket
      </button>
    </section>
  <?php endforeach; ?>
<?php endif; ?>

<div>
  <a href="<?= e(route_url('help', ['from' => 'orders'])) ?>" class="link-btn" data-open-sheet="help">
    Butuh bantuan? &gt;
  </a>
</div>

<?php ob_start(); ?>
<nav class="home-bottom-nav" aria-label="Menu bawah">
  <a href="<?= e(route_url('home')) ?>" class="nav-item-btn">Beranda</a>
  <a href="<?= e(route_url('orders')) ?>" class="nav-item-btn is-active" aria-current="page">Pesanan Saya</a>
  <a href="<?= e(route_url('help', ['from' => 'orders'])) ?>" class="nav-item-btn" data-open-sheet="help">Bantuan</a>
  <a href="<?= e(route_url('profile')) ?>" class="nav-item-btn">Profil</a>
</nav>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>
