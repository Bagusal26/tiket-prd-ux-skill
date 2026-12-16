<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $booking */
/** @var array<int, array<string, mixed>> $addons */
?>
<?php if ($booking === null): ?>
  <section class="card">
    <strong>Belum ada pemesanan terkonfirmasi</strong>
    <div style="font-size:12.5px;color:var(--text-secondary);">
      Selesaikan alur pencarian hingga pembayaran terlebih dahulu untuk melihat
      konfirmasi pemesanan.
    </div>
    <a class="btn btn-primary btn-full" href="<?= e(route_url('search')) ?>">Cari penerbangan</a>
  </section>
<?php else: ?>
  <?php
    $decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
    $dep = substr((string) $booking['departure_time'], 0, 5);
    $arr = substr((string) $booking['arrival_time'], 0, 5);
  ?>
  <section class="confirm-hero" aria-label="Status pemesanan">
    <div class="confirm-check" aria-hidden="true">&#10003;</div>
    <div style="font-size:16px;font-weight:800;">Pemesanan berhasil</div>
    <div style="font-size:12px;color:var(--text-secondary);">
      Kode pemesanan: <strong><?= e((string) $booking['booking_code']) ?></strong>
    </div>
    <?php if (!empty($booking['passenger_name'])): ?>
      <div style="font-size:12px;color:var(--text-secondary);">
        Penumpang: <strong><?= e((string) $booking['passenger_name']) ?></strong>
      </div>
    <?php endif; ?>
  </section>

  <section class="card" aria-label="Detail penerbangan">
    <div style="font-weight:800;font-size:13.5px;">Surabaya (SUB) &rarr; Denpasar (DPS)</div>
    <div style="font-size:12.5px;">
      <?= e((string) $booking['flight_date']) ?> &middot; <?= e((string) $booking['airline']) ?>
      (<?= e((string) $booking['flight_code']) ?>)
    </div>
    <div style="font-size:12.5px;font-weight:700;">
      Jam: <?= e($dep) ?> &rarr; <?= e($arr) ?> (<?= e((string) $booking['transit_count']) ?> transit)
    </div>
  </section>

  <section class="card" aria-label="Rincian biaya dibayar">
    <strong style="font-size:13.5px;">Rincian biaya</strong>
    <div class="row-between">
      <span>Tiket pergi</span>
      <span><?= e(format_rp((int) $booking['ticket_price'])) ?></span>
    </div>
    <?php foreach ($addons as $addon): ?>
      <?php $aid = (int) $addon['id']; ?>
      <div class="row-between">
        <span><?= e((string) $addon['name']) ?></span>
        <span><?= ($decisions[$aid] ?? 'no') === 'yes' ? e(format_rp((int) $addon['price'])) : 'Tidak ditambahkan' ?></span>
      </div>
    <?php endforeach; ?>
    <div class="row-between">
      <span>Biaya layanan</span>
      <span><?= e(format_rp((int) $booking['service_fee'])) ?></span>
    </div>
    <hr class="row-divider">
    <div class="row-between row-total">
      <span>Total dibayar</span>
      <span><?= e(format_rp((int) $booking['total_amount'])) ?></span>
    </div>
    <div class="row-between" style="font-size:12px;">
      <span>Metode pembayaran</span>
      <strong><?= e((string) ($booking['payment_method'] ?: '-')) ?></strong>
    </div>
  </section>

  <button
    type="button"
    class="btn btn-secondary btn-full"
    data-toast-msg="Simulasi: E-tiket ditampilkan (data ilustrasi)."
  >
    Lihat e-tiket
  </button>

  <div style="display:flex;flex-direction:column;gap:6px;">
    <button
      type="button"
      class="link-btn"
      data-toast-msg="Simulasi: Hubungi bantuan untuk mengelola layanan setelah pembayaran."
    >
      Kelola layanan tambahan &gt;
    </button>
    <a
      href="<?= e(route_url('help', ['from' => 'confirmation'])) ?>"
      class="link-btn"
      data-open-sheet="help"
    >
      Butuh bantuan? &gt;
    </a>
  </div>

  <a class="btn btn-primary btn-full" href="<?= e(route_url('home')) ?>">
    Kembali ke Beranda
  </a>
<?php endif; ?>
