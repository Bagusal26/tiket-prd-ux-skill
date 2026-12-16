<?php

declare(strict_types=1);

/** @var array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}> $dateOptions */
/** @var int $selectedOffset */
?>
<form method="get" action="index.php" class="field-group" style="gap:12px;height:100%;">
  <input type="hidden" name="route" value="results">

  <div class="card">
    <div class="field-group">
      <span class="field-label">Asal (read-only)</span>
      <div class="field-readonly">Surabaya (SUB)</div>
    </div>

    <div class="field-group">
      <span class="field-label">Tujuan (read-only)</span>
      <div class="field-readonly">Denpasar (DPS)</div>
    </div>

    <div class="field-group">
      <span class="field-label">Tanggal berangkat</span>
      <div class="chip-row" role="radiogroup" aria-label="Pilihan tanggal">
        <?php foreach ($dateOptions as $opt): ?>
          <label class="date-chip <?= $opt['offset'] === $selectedOffset ? 'is-selected' : '' ?>" style="cursor:pointer;">
            <input
              type="radio"
              name="offset"
              value="<?= e($opt['offset']) ?>"
              <?= $opt['offset'] === $selectedOffset ? 'checked' : '' ?>
              style="position:absolute;opacity:0;pointer-events:none;"
              onchange="this.closest('.chip-row').querySelectorAll('.date-chip').forEach(function(c){c.classList.remove('is-selected')});this.closest('.date-chip').classList.add('is-selected');"
            >
            <span><?= e($opt['short']) ?></span>
            <span class="date-chip-sub">
              <?= $opt['has_flights'] ? '+' . e($opt['offset']) . ' hari' : 'Tidak ada' ?>
            </span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="field-group">
      <span class="field-label">Penumpang &amp; kelas</span>
      <div class="field-readonly">1 penumpang dewasa &middot; Ekonomi</div>
    </div>
  </div>

  <div class="card-muted" style="font-size:12px;">
    <div>
      Hasil pencarian langsung menampilkan <strong>estimasi total</strong>
      (termasuk biaya layanan Rp47.993) sejak awal.
    </div>
    <div>
      Petunjuk uji: tanggal <strong>+13 hari</strong> tidak memiliki jadwal penerbangan.
    </div>
  </div>

  <div style="margin-top:auto;">
    <button type="submit" class="btn btn-primary btn-full">Cari penerbangan</button>
  </div>
</form>
