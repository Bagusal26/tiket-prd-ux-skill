<?php

declare(strict_types=1);

/** @var array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}> $dateOptions */
/** @var int $selectedOffset */
/** @var string $sort */
/** @var array<int, array<string, mixed>> $flights */
$activeDate = $dateOptions[$selectedOffset];
$nearestDate = $dateOptions[14];
?>
<div class="chip-row" role="group" aria-label="Pilih tanggal penerbangan">
  <?php foreach ($dateOptions as $opt): ?>
    <a
      class="date-chip <?= $opt['offset'] === $selectedOffset ? 'is-selected' : '' ?>"
      href="<?= e(route_url('results', ['offset' => $opt['offset'], 'sort' => $sort])) ?>"
    >
      <span><?= e($opt['short']) ?></span>
      <span class="date-chip-sub"><?= $opt['has_flights'] ? 'Tersedia' : 'Tidak ada' ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if (count($flights) === 0): ?>
  <div class="card-muted" style="gap:10px;padding:16px;">
    <div style="font-weight:700;font-size:14px;">Tidak ada penerbangan pada tanggal ini.</div>
    <div style="font-size:12px;color:var(--text-secondary);">
      Jadwal rute Surabaya (SUB) &rarr; Denpasar (DPS) pada <?= e($activeDate['full']) ?> tidak tersedia.
    </div>
    <a class="btn btn-primary" href="<?= e(route_url('results', ['offset' => 14, 'sort' => $sort])) ?>">
      Pilih tanggal terdekat (<?= e($nearestDate['short']) ?>)
    </a>
  </div>
<?php else: ?>
  <div class="sort-row" role="group" aria-label="Urutkan penerbangan">
    <a
      class="sort-btn <?= $sort === 'cheapest' ? 'is-active' : '' ?>"
      href="<?= e(route_url('results', ['offset' => $selectedOffset, 'sort' => 'cheapest'])) ?>"
    >Termurah</a>
    <a
      class="sort-btn <?= $sort === 'earliest' ? 'is-active' : '' ?>"
      href="<?= e(route_url('results', ['offset' => $selectedOffset, 'sort' => 'earliest'])) ?>"
    >Paling pagi</a>
  </div>

  <div style="display:flex;flex-direction:column;gap:10px;">
    <?php foreach ($flights as $flight): ?>
      <?php
        $dep = substr((string) $flight['departure_time'], 0, 5);
        $arr = substr((string) $flight['arrival_time'], 0, 5);
        $basePrice = (int) $flight['base_price'];
        $estTotal = $basePrice + (int) $flight['service_fee'];
      ?>
      <a
        class="flight-card"
        href="<?= e(route_url('detail', ['flight_id' => (int) $flight['id'], 'offset' => $selectedOffset])) ?>"
      >
        <div class="flight-card-top">
          <div>
            <div class="flight-time"><?= e($dep) ?> &rarr; <?= e($arr) ?></div>
            <div class="flight-meta">
              <strong><?= e((string) $flight['airline']) ?></strong> &middot;
              <?= e((string) $flight['transit_count']) ?> transit &middot;
              <?= e(format_duration((int) $flight['duration_minutes'])) ?>
            </div>
          </div>
          <div class="flight-price"><?= e(format_rp($basePrice)) ?></div>
        </div>
        <div class="flight-est">
          Estimasi total <strong><?= e(format_rp($estTotal)) ?></strong>
          (termasuk biaya layanan; belum termasuk layanan tambahan)
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
