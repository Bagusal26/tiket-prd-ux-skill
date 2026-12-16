<?php

declare(strict_types=1);

/** @var array{full_name?:string,phone?:string} $errors */
/** @var array{full_name?:string,phone?:string} $old */
?>
<div class="step-bar" aria-label="Tahap pemesanan">
  <div class="step-item is-active" aria-current="step">1 Data</div>
  <div class="step-item">2 Layanan</div>
  <div class="step-item">3 Bayar</div>
</div>

<form id="passenger-form" method="post" action="<?= e(route_url('passenger')) ?>" class="card" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save_passenger">

  <div style="font-size:13px;font-weight:700;">Data Penumpang Dewasa 1</div>

  <div class="field-group">
    <label class="field-label" for="passenger-name">Nama lengkap</label>
    <input
      id="passenger-name"
      name="full_name"
      type="text"
      class="field-input <?= !empty($errors['full_name']) ? 'is-error' : '' ?>"
      placeholder="Contoh: Nara Putri"
      value="<?= e((string) ($old['full_name'] ?? '')) ?>"
      aria-invalid="<?= !empty($errors['full_name']) ? 'true' : 'false' ?>"
    >
    <?php if (!empty($errors['full_name'])): ?>
      <div class="field-error" role="alert"><?= e($errors['full_name']) ?></div>
    <?php endif; ?>
  </div>

  <div class="field-group">
    <label class="field-label" for="passenger-phone">Nomor ponsel</label>
    <input
      id="passenger-phone"
      name="phone"
      type="tel"
      inputmode="numeric"
      class="field-input <?= !empty($errors['phone']) ? 'is-error' : '' ?>"
      placeholder="Contoh: 081234567890"
      value="<?= e((string) ($old['phone'] ?? '')) ?>"
      aria-invalid="<?= !empty($errors['phone']) ? 'true' : 'false' ?>"
    >
    <?php if (!empty($errors['phone'])): ?>
      <div class="field-error" role="alert"><?= e($errors['phone']) ?></div>
    <?php endif; ?>
  </div>
</form>

<div class="card-muted" style="font-size:12px;">
  Data penumpang disimpan ke database MySQL untuk sesi pemesanan ini (ilustrasi).
</div>

<?php ob_start(); ?>
<div class="phone-bottom-bar">
  <div class="bottom-bar-row">
    <div class="bottom-bar-summary">
      <span class="bottom-bar-label">Langkah 1 dari 3</span>
      <span style="font-size:12px;font-weight:700;">Isi data kontak penumpang</span>
    </div>
    <button type="submit" form="passenger-form" class="btn btn-primary">Lanjut</button>
  </div>
</div>
<?php $bottomBarHtml = (string) ob_get_clean(); ?>
