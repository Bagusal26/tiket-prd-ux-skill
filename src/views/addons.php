<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
$addedCount = 0;
$answeredCount = 0;
$addonsTotal = 0;

foreach ($addons as $addon) {
    $aid = (int) $addon['id'];
    if (isset($decisions[$aid])) {
        $answeredCount++;
        if ($decisions[$aid] === 'yes') {
            $addedCount++;
            $addonsTotal += (int) $addon['price'];
        }
    }
}

$ticketPrice = (int) $booking['ticket_price'];
$serviceFee = (int) $booking['service_fee'];
$grandTotal = $ticketPrice + $serviceFee + $addonsTotal;
$unansweredCount = count($addons) - $answeredCount;
$isComplete = $unansweredCount === 0;
?>
<div class="step-bar" aria-label="Tahap pemesanan">
  <div class="step-item is-done">1 Data</div>
  <div class="step-item is-active" aria-current="step">2 Layanan</div>
  <div class="step-item">3 Bayar</div>
</div>

<p style="margin:0;font-size:12.5px;font-weight:600;">
  Pilih Ya atau Tidak untuk tiap layanan. Tiket Anda tidak terpengaruh.
</p>

<section class="card-muted" aria-label="Ringkasan layanan tambahan">
  <div class="row-between">
    <span>Layanan ditambahkan:</span>
    <strong id="js-added-count"><?= e($addedCount) ?> dari <?= e(count($addons)) ?></strong>
  </div>
  <div class="row-between">
    <span>Tambahan biaya:</span>
    <strong id="js-addons-total"><?= $addonsTotal === 0 ? 'Rp0' : '+' . e(format_rp($addonsTotal)) ?></strong>
  </div>
  <div class="row-between">
    <span>Sudah dijawab:</span>
    <strong id="js-answered-count"><?= e($answeredCount) ?> dari <?= e(count($addons)) ?></strong>
  </div>
</section>

<form id="addons-form" method="post" action="<?= e(route_url('addons')) ?>" class="field-group" style="gap:12px;">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save_addons">

  <?php foreach ($addons as $addon): ?>
    <?php
      $aid = (int) $addon['id'];
      $code = (string) $addon['code'];
      $price = (int) $addon['price'];
      $choice = $decisions[$aid] ?? null;
      $isInsurance = $code === 'delay_insurance';
    ?>
    <section
      class="card <?= $choice === 'yes' ? 'card-selected-thick' : '' ?>"
      data-addon-card="<?= e($aid) ?>"
      data-addon-code="<?= e($code) ?>"
      data-addon-name="<?= e((string) $addon['name']) ?>"
      data-addon-price="<?= e($price) ?>"
      aria-label="<?= e((string) $addon['name']) ?>"
    >
      <div class="row-between">
        <strong style="font-size:14px;"><?= e((string) $addon['name']) ?></strong>
        <span class="badge-solid" data-added-badge <?= $choice === 'yes' ? '' : 'hidden' ?>>DITAMBAHKAN</span>
      </div>

      <div style="font-size:12.5px;font-weight:700;">
        <?= $isInsurance ? 'Rp250.000 per penumpang' : 'Mulai dari Rp100.000 (1 mobil)' ?>
      </div>
      <div style="font-size:12px;color:var(--text-secondary);">
        <?= e((string) $addon['description']) ?>
      </div>

      <div>
        <a
          href="<?= e(route_url('addon-detail', ['id' => $aid])) ?>"
          class="link-btn"
          data-open-sheet="addon-detail-<?= e($aid) ?>"
        >Lihat detail layanan &gt;</a>
      </div>

      <div class="radio-group" role="radiogroup" aria-label="Pilihan <?= e((string) $addon['name']) ?>">
        <label class="radio-option <?= $choice === 'yes' ? 'is-checked' : '' ?>">
          <input
            type="radio"
            name="addon[<?= e($aid) ?>]"
            value="yes"
            <?= $choice === 'yes' ? 'checked' : '' ?>
          >
          <span class="radio-option-text">
            <?= $isInsurance ? 'Ya, tambahkan (+Rp250.000)' : 'Ya (mulai Rp100.000)' ?>
          </span>
        </label>

        <label class="radio-option <?= $choice === 'no' ? 'is-checked' : '' ?>">
          <input
            type="radio"
            name="addon[<?= e($aid) ?>]"
            value="no"
            <?= $choice === 'no' ? 'checked' : '' ?>
          >
          <span class="radio-option-text">Tidak, terima kasih (tiket tidak terpengaruh)</span>
        </label>
      </div>
    </section>
  <?php endforeach; ?>

  <button
    type="submit"
    name="submit_mode"
    value="reject_all"
    id="js-reject-all-btn"
    class="btn btn-dashed btn-full"
  >
    Tidak untuk semua layanan
  </button>

  <div>
    <a href="<?= e(route_url('help', ['from' => 'addons'])) ?>" class="link-btn" data-open-sheet="help">
      Butuh bantuan? &gt;
    </a>
  </div>
</form>

<?php ob_start(); ?>
<div class="phone-bottom-bar">
  <div class="bottom-bar-chips" id="js-bottom-chips" <?= $addedCount === 0 ? 'hidden' : '' ?>>
    <?php foreach ($addons as $addon): ?>
      <?php
        $aid = (int) $addon['id'];
        $code = (string) $addon['code'];
        $chipLabel = $code === 'delay_insurance' ? '+Rp250.000 Asuransi' : '+Rp100.000 Mobil';
      ?>
      <span
        class="badge-solid"
        data-bottom-chip="<?= e($aid) ?>"
        <?= ($decisions[$aid] ?? null) === 'yes' ? '' : 'hidden' ?>
      ><?= e($chipLabel) ?></span>
    <?php endforeach; ?>
  </div>

  <div class="bottom-bar-row">
    <div class="bottom-bar-summary">
      <span class="bottom-bar-label">Total 1 orang</span>
      <span class="bottom-bar-total" id="js-grand-total"><?= e(format_rp($grandTotal)) ?></span>
      <a
        href="<?= e(route_url('cost-breakdown', ['from' => 'addons'])) ?>"
        class="link-btn"
        data-open-sheet="cost-breakdown"
      >Lihat rincian biaya &gt;</a>
    </div>
    <button
      type="submit"
      form="addons-form"
      name="submit_mode"
      value="continue"
      id="js-addons-submit"
      class="btn <?= $isComplete ? 'btn-primary' : 'btn-incomplete' ?>"
      aria-disabled="<?= $isComplete ? 'false' : 'true' ?>"
    >
      <?= $isComplete ? 'Lanjut' : 'Pilih untuk ' . e($unansweredCount) . ' layanan' ?>
    </button>
  </div>
</div>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- Sheet P7 Detail Layanan -->
<?php foreach ($addons as $addon): ?>
  <?php $aid = (int) $addon['id']; ?>
  <div
    class="sheet-backdrop"
    data-sheet="addon-detail-<?= e($aid) ?>"
    role="dialog"
    aria-modal="true"
    aria-labelledby="sheet-addon-title-<?= e($aid) ?>"
    hidden
  >
    <div class="sheet-panel">
      <div class="sheet-handle" aria-hidden="true"></div>
      <div class="sheet-header">
        <h2 id="sheet-addon-title-<?= e($aid) ?>" class="sheet-title" tabindex="-1" data-sheet-focus>
          <?= e((string) $addon['name']) ?>
        </h2>
        <span class="badge-outline">P7 Detail Layanan</span>
      </div>
      <div class="card-muted" style="font-size:12.5px;">
        <strong>Harga:</strong> <?= e(format_rp((int) $addon['price'])) ?> (<?= e((string) $addon['price_unit']) ?>)
      </div>
      <div style="font-size:12.5px;">
        <strong>Manfaat &amp; Ketentuan (Ilustrasi):</strong>
        <p style="margin:6px 0 0;"><?= e((string) $addon['terms_summary']) ?></p>
      </div>
      <div class="card" style="font-size:12.5px;font-weight:700;background:var(--bg-muted);">
        Memilih &ldquo;Tidak&rdquo; tidak memengaruhi tiket Anda.
      </div>
      <button type="button" class="btn btn-primary btn-full" data-close-sheet>Tutup</button>
    </div>
  </div>
<?php endforeach; ?>

<!-- Sheet P8 Rincian Biaya -->
<div
  class="sheet-backdrop"
  data-sheet="cost-breakdown"
  role="dialog"
  aria-modal="true"
  aria-labelledby="sheet-breakdown-title"
  hidden
>
  <div class="sheet-panel">
    <div class="sheet-handle" aria-hidden="true"></div>
    <div class="sheet-header">
      <h2 id="sheet-breakdown-title" class="sheet-title" tabindex="-1" data-sheet-focus>Rincian Biaya</h2>
      <span class="badge-outline">P8 Rincian</span>
    </div>

    <div class="card">
      <div class="row-between">
        <span>Tiket pergi</span>
        <span><?= e(format_rp($ticketPrice)) ?></span>
      </div>
      <?php foreach ($addons as $addon): ?>
        <?php
          $aid = (int) $addon['id'];
          $dec = $decisions[$aid] ?? null;
        ?>
        <div class="row-between">
          <span><?= e((string) $addon['name']) ?></span>
          <span data-sheet-addon-row="<?= e($aid) ?>">
            <?= $dec === 'yes' ? e(format_rp((int) $addon['price'])) : 'Tidak ditambahkan' ?>
          </span>
        </div>
      <?php endforeach; ?>
      <div class="row-between">
        <span>Biaya layanan</span>
        <span><?= e(format_rp($serviceFee)) ?></span>
      </div>
      <hr class="divider">
      <div class="row-between row-total">
        <span>Total</span>
        <span id="js-sheet-total"><?= e(format_rp($grandTotal)) ?></span>
      </div>
    </div>

    <div class="card-muted" style="font-size:12px;">
      <strong>Perubahan terakhir:</strong>
      <span id="js-last-change"><?= e((string) $booking['last_change_note']) ?></span>
    </div>

    <button type="button" class="btn btn-primary btn-full" data-close-sheet>Tutup</button>
  </div>
</div>
<?php $sheetsHtml = (string) ob_get_clean(); ?>

<?php ob_start(); ?>
<script>
(function () {
  var baseTotal = <?= (int) ($ticketPrice + $serviceFee) ?>;
  var cards = document.querySelectorAll('[data-addon-card]');
  var totalCount = cards.length;
  var addedEl = document.getElementById('js-added-count');
  var totalAddonsEl = document.getElementById('js-addons-total');
  var answeredEl = document.getElementById('js-answered-count');
  var grandTotalEl = document.getElementById('js-grand-total');
  var sheetTotalEl = document.getElementById('js-sheet-total');
  var lastChangeEl = document.getElementById('js-last-change');
  var chipsWrap = document.getElementById('js-bottom-chips');
  var submitBtn = document.getElementById('js-addons-submit');
  var rejectAllBtn = document.getElementById('js-reject-all-btn');
  var form = document.getElementById('addons-form');
  var highlightTimer = null;

  function formatRp(num) {
    return 'Rp' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function updateUI(changedName, changedVal, changedPrice) {
    var added = 0;
    var answered = 0;
    var addonsTotal = 0;

    cards.forEach(function (card) {
      var aid = card.getAttribute('data-addon-card');
      var price = parseInt(card.getAttribute('data-addon-price') || '0', 10);
      var badge = card.querySelector('[data-added-badge]');
      var bottomChip = document.querySelector('[data-bottom-chip="' + aid + '"]');
      var sheetRow = document.querySelector('[data-sheet-addon-row="' + aid + '"]');
      var radios = card.querySelectorAll('input[type="radio"]');
      var checked = card.querySelector('input[type="radio"]:checked');

      radios.forEach(function (r) {
        var opt = r.closest('.radio-option');
        if (opt) opt.classList.toggle('is-checked', r.checked);
      });

      card.classList.remove('card-selected-thick');
      if (badge) badge.hidden = true;
      if (bottomChip) bottomChip.hidden = true;
      if (sheetRow) sheetRow.textContent = 'Tidak ditambahkan';

      if (checked) {
        answered += 1;
        card.classList.remove('card-highlight-error');
        if (checked.value === 'yes') {
          added += 1;
          addonsTotal += price;
          card.classList.add('card-selected-thick');
          if (badge) badge.hidden = false;
          if (bottomChip) bottomChip.hidden = false;
          if (sheetRow) sheetRow.textContent = formatRp(price);
        }
      }
    });

    if (chipsWrap) chipsWrap.hidden = added === 0;
    if (addedEl) addedEl.textContent = added + ' dari ' + totalCount;
    if (totalAddonsEl) totalAddonsEl.textContent = addonsTotal === 0 ? 'Rp0' : '+' + formatRp(addonsTotal);
    if (answeredEl) answeredEl.textContent = answered + ' dari ' + totalCount;
    var grand = baseTotal + addonsTotal;
    if (grandTotalEl) grandTotalEl.textContent = formatRp(grand);
    if (sheetTotalEl) sheetTotalEl.textContent = formatRp(grand);

    if (lastChangeEl && changedName) {
      lastChangeEl.textContent =
        changedVal === 'yes'
          ? changedName + ' ditambahkan: +' + formatRp(changedPrice)
          : changedName + ': Tidak, terima kasih';
    }

    var remaining = totalCount - answered;
    if (submitBtn) {
      if (remaining === 0) {
        submitBtn.classList.remove('btn-incomplete');
        submitBtn.classList.add('btn-primary');
        submitBtn.setAttribute('aria-disabled', 'false');
        submitBtn.textContent = 'Lanjut';
      } else {
        submitBtn.classList.remove('btn-primary');
        submitBtn.classList.add('btn-incomplete');
        submitBtn.setAttribute('aria-disabled', 'true');
        submitBtn.textContent = 'Pilih untuk ' + remaining + ' layanan';
      }
    }
  }

  cards.forEach(function (card) {
    var name = card.getAttribute('data-addon-name') || '';
    var price = parseInt(card.getAttribute('data-addon-price') || '0', 10);
    card.querySelectorAll('input[type="radio"]').forEach(function (r) {
      r.addEventListener('change', function () {
        updateUI(name, r.value, price);
      });
    });
  });

  if (rejectAllBtn) {
    rejectAllBtn.addEventListener('click', function () {
      cards.forEach(function (card) {
        var noRadio = card.querySelector('input[type="radio"][value="no"]');
        if (noRadio) noRadio.checked = true;
      });
      updateUI('Semua layanan tambahan', 'no', 0);
    });
  }

  if (submitBtn && form) {
    submitBtn.addEventListener('click', function (ev) {
      var firstMissing = null;
      cards.forEach(function (card) {
        if (!firstMissing && !card.querySelector('input[type="radio"]:checked')) {
          firstMissing = card;
        }
      });

      if (firstMissing) {
        ev.preventDefault();
        var missingName = firstMissing.getAttribute('data-addon-name') || 'layanan ini';
        if (window.AppShowToast) {
          window.AppShowToast('Pilih Ya atau Tidak untuk ' + missingName);
        }
        cards.forEach(function (c) { c.classList.remove('card-highlight-error'); });
        firstMissing.classList.add('card-highlight-error');
        if (highlightTimer) window.clearTimeout(highlightTimer);
        highlightTimer = window.setTimeout(function () {
          firstMissing.classList.remove('card-highlight-error');
        }, 2200);
        firstMissing.scrollIntoView({ behavior: 'smooth', block: 'center' });
        var firstRadio = firstMissing.querySelector('input[type="radio"]');
        if (firstRadio) firstRadio.focus();
      }
    });
  }
})();
</script>
<?php $extraScriptHtml = (string) ob_get_clean(); ?>
