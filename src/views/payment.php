<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
/** @var int $remainingSeconds */
/** @var string|null $paymentFailedMsg */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
$mins = intdiv($remainingSeconds, 60);
$secs = $remainingSeconds % 60;
$countdownText = sprintf('%02d:%02d', $mins, $secs);
$methods = [
    'Virtual Account' => 'Transfer melalui nomor VA (ilustrasi)',
    'Dompet Digital' => 'Saldo dompet elektronik (ilustrasi)',
    'Kartu Kredit/Debit' => 'Kartu berlogo Visa/Mastercard (ilustrasi)',
];
?>
<div class="step-bar" aria-label="Tahap pemesanan">
  <div class="step-item is-done">1 Data</div>
  <div class="step-item is-done">2 Layanan</div>
  <div class="step-item is-active" aria-current="step">3 Bayar</div>
</div>

<div class="timer-banner" role="timer" aria-live="off">
  <span>Batas waktu pembayaran</span>
  <span id="js-countdown">Bayar dalam <?= e($countdownText) ?></span>
</div>

<section class="card" aria-label="Rincian biaya pembayaran">
  <div class="row-between">
    <strong style="font-size:14px;">Rincian biaya</strong>
    <a href="<?= e(route_url('addons')) ?>" class="link-btn">Ubah layanan tambahan</a>
  </div>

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
    <span>Total</span>
    <span><?= e(format_rp((int) $booking['total_amount'])) ?></span>
  </div>
</section>

<form id="payment-form" method="post" action="<?= e(route_url('payment')) ?>" class="card">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="process_payment">
  <input type="hidden" name="simulate_failure" id="js-sim-fail-hidden" value="0">

  <strong style="font-size:14px;">Metode pembayaran</strong>
  <div class="radio-group" role="radiogroup" aria-label="Metode pembayaran">
    <?php foreach ($methods as $methodName => $methodDesc): ?>
      <label class="radio-option">
        <input type="radio" name="payment_method" value="<?= e($methodName) ?>">
        <div>
          <div class="radio-option-text"><?= e($methodName) ?></div>
          <div style="font-size:11px;color:var(--text-muted);"><?= e($methodDesc) ?></div>
        </div>
      </label>
    <?php endforeach; ?>
  </div>
</form>

<div>
  <a href="<?= e(route_url('help', ['from' => 'payment'])) ?>" class="link-btn" data-open-sheet="help">
    Butuh bantuan? &gt;
  </a>
</div>

<?php ob_start(); ?>
<div class="phone-bottom-bar">
  <div class="bottom-bar-row">
    <div class="bottom-bar-summary">
      <span class="bottom-bar-label">Total pembayaran</span>
      <span class="bottom-bar-total"><?= e(format_rp((int) $booking['total_amount'])) ?></span>
    </div>
    <button
      type="submit"
      form="payment-form"
      id="js-pay-btn"
      class="btn btn-incomplete"
      aria-disabled="true"
    >Bayar</button>
  </div>
</div>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>

<?php ob_start(); ?>
<!-- Sheet Pembayaran Gagal -->
<div
  class="sheet-backdrop"
  data-sheet="payment-failed"
  data-sheet-locked="true"
  role="dialog"
  aria-modal="true"
  aria-labelledby="sheet-fail-title"
  <?= empty($paymentFailedMsg) ? 'hidden' : '' ?>
>
  <div class="sheet-panel">
    <div class="sheet-handle" aria-hidden="true"></div>
    <div class="sheet-header">
      <h2 id="sheet-fail-title" class="sheet-title" tabindex="-1" data-sheet-focus>Pembayaran Gagal</h2>
      <span class="badge-solid">Simulasi</span>
    </div>

    <div class="card-muted" style="font-size:12.5px;">
      Transaksi tidak dapat diproses pada simulasi ini.
      <strong>Pilihan layanan Anda tetap tersimpan.</strong>
    </div>

    <button type="button" class="btn btn-primary btn-full" id="js-retry-btn">
      Coba lagi
    </button>

    <a
      class="btn btn-secondary btn-full"
      href="<?= e(route_url('results', ['offset' => (int) $booking['flight_date_offset']])) ?>"
    >
      Pesan ulang
    </a>
  </div>
</div>
<?php $sheetsHtml = (string) ob_get_clean(); ?>

<?php ob_start(); ?>
<script>
(function () {
  var remaining = <?= (int) $remainingSeconds ?>;
  var countdownEl = document.getElementById('js-countdown');
  var payBtn = document.getElementById('js-pay-btn');
  var payForm = document.getElementById('payment-form');
  var methodRadios = document.querySelectorAll('input[name="payment_method"]');
  var simFailControl = document.getElementById('js-sim-fail-control');
  var simFailHidden = document.getElementById('js-sim-fail-hidden');
  var retryBtn = document.getElementById('js-retry-btn');
  var failedSheet = document.querySelector('[data-sheet="payment-failed"]');

  if (simFailControl && simFailHidden) {
    var syncFail = function () {
      simFailHidden.value = simFailControl.checked ? '1' : '0';
    };
    simFailControl.addEventListener('change', syncFail);
    syncFail();
  }

  if (retryBtn && failedSheet) {
    retryBtn.addEventListener('click', function () {
      failedSheet.hidden = true;
      if (simFailControl) simFailControl.checked = false;
      if (simFailHidden) simFailHidden.value = '0';
      if (window.AppShowToast) {
        window.AppShowToast('Simulasi gagal dimatikan. Silakan tekan Bayar lagi.');
      }
    });
  }

  methodRadios.forEach(function (r) {
    r.addEventListener('change', function () {
      methodRadios.forEach(function (other) {
        var opt = other.closest('.radio-option');
        if (opt) opt.classList.toggle('is-checked', other.checked);
      });
      if (payBtn) {
        payBtn.classList.remove('btn-incomplete');
        payBtn.classList.add('btn-primary');
        payBtn.setAttribute('aria-disabled', 'false');
      }
    });
  });

  if (payBtn && payForm) {
    payBtn.addEventListener('click', function (ev) {
      var selected = document.querySelector('input[name="payment_method"]:checked');
      if (!selected) {
        ev.preventDefault();
        if (window.AppShowToast) {
          window.AppShowToast('Pilih metode pembayaran terlebih dahulu');
        }
      }
    });
  }

  if (countdownEl) {
    var timer = window.setInterval(function () {
      remaining -= 1;
      if (remaining <= 0) {
        window.clearInterval(timer);
        countdownEl.textContent = 'Bayar dalam 00:00';
        if (window.AppShowToast) {
          window.AppShowToast('Waktu pembayaran habis. Pemesanan dimulai ulang.');
        }
        window.setTimeout(function () {
          window.location.href = '<?= e(route_url('home')) ?>';
        }, 1800);
        return;
      }
      var m = Math.floor(remaining / 60);
      var s = remaining % 60;
      countdownEl.textContent = 'Bayar dalam ' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }, 1000);
  }
})();
</script>
<?php $extraScriptHtml = (string) ob_get_clean(); ?>
