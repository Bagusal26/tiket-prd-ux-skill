<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
/** @var string $fromRoute */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
?>
<section class="card">
  <div class="row-between">
    <strong>Tiket pergi</strong>
    <span><?= e(format_rp((int) $booking['ticket_price'])) ?></span>
  </div>
  <?php foreach ($addons as $addon): ?>
    <?php
      $aid = (int) $addon['id'];
      $dec = $decisions[$aid] ?? null;
    ?>
    <div class="row-between">
      <span><?= e((string) $addon['name']) ?></span>
      <span><?= $dec === 'yes' ? e(format_rp((int) $addon['price'])) : 'Tidak ditambahkan' ?></span>
    </div>
  <?php endforeach; ?>
  <div class="row-between">
    <span>Biaya layanan</span>
    <span><?= e(format_rp((int) $booking['service_fee'])) ?></span>
  </div>
  <hr class="row-divider">
  <div class="row-between row-total">
    <span>Total</span>
    <span><?= e(format_rp((int) $booking['total_amount'])) ?></span>
  </div>
</section>

<div class="card-muted" style="font-size:12px;">
  <strong>Perubahan terakhir:</strong> <?= e((string) $booking['last_change_note']) ?>
</div>

<a class="btn btn-primary btn-full" href="<?= e(route_url($fromRoute)) ?>">Tutup</a>
