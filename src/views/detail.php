<?php

declare(strict_types=1);

/** @var array<string, mixed> $flight */
/** @var array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}> $dateOptions */
/** @var int $selectedOffset */
$activeDate = $dateOptions[$selectedOffset];
$dep = substr((string) $flight['departure_time'], 0, 5);
$arr = substr((string) $flight['arrival_time'], 0, 5);
$basePrice = (int) $flight['base_price'];
$serviceFee = (int) $flight['service_fee'];
$estTotal = $basePrice + $serviceFee;
?>
<section class="card" aria-label="Informasi penerbangan">
  <div class="row-between">
    <strong>Surabaya (SUB) &rarr; Denpasar (DPS)</strong>
    <span class="badge-outline"><?= e($activeDate['short']) ?></span>
  </div>
  <div style="font-size:18px;font-weight:800;"><?= e($dep) ?> &rarr; <?= e($arr) ?></div>
  <div class="flight-meta">
    <?= e((string) $flight['airline']) ?> (<?= e((string) $flight['flight_code']) ?>) &middot;
    <?= e((string) $flight['transit_count']) ?> transit &middot;
    <?= e(format_duration((int) $flight['duration_minutes'])) ?>
  </div>
  <div class="flight-meta">1 penumpang dewasa &middot; <?= e((string) $flight['seat_class']) ?></div>
</section>

<section class="card" aria-label="Ringkasan harga">
  <h2 style="margin:0;font-size:14px;font-weight:800;">Ringkasan harga</h2>
  <div class="row-between">
    <span>Tiket</span>
    <span><?= e(format_rp($basePrice)) ?></span>
  </div>
  <div class="row-between">
    <span>Biaya layanan</span>
    <span><?= e(format_rp($serviceFee)) ?></span>
  </div>
  <hr class="row-divider">
  <div class="row-between row-total">
    <span>Estimasi total</span>
    <span><?= e(format_rp($estTotal)) ?></span>
  </div>
</section>

<div class="card-muted" style="font-size:12px;">
  Belum termasuk layanan tambahan yang Anda pilih nanti.
</div>

<?php ob_start(); ?>
<div class="phone-bottom-bar">
  <div class="bottom-bar-row">
    <div class="bottom-bar-summary">
      <span class="bottom-bar-label">Estimasi total</span>
      <span class="bottom-bar-total"><?= e(format_rp($estTotal)) ?></span>
    </div>
    <form method="post" action="<?= e(route_url('detail')) ?>" style="margin:0;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="select_flight">
      <input type="hidden" name="flight_id" value="<?= e((int) $flight['id']) ?>">
      <input type="hidden" name="offset" value="<?= e($selectedOffset) ?>">
      <button type="submit" class="btn btn-primary">Pilih tiket ini</button>
    </form>
  </div>
</div>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>
