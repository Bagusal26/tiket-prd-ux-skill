<?php

declare(strict_types=1);

/** @var array<string, mixed> $addon */
?>
<section class="card">
  <div class="row-between">
    <strong><?= e((string) $addon['name']) ?></strong>
    <span class="badge-outline">P7 Detail Layanan</span>
  </div>
  <div class="card-muted" style="font-size:12.5px;">
    <strong>Harga:</strong> <?= e(format_rp((int) $addon['price'])) ?> (<?= e((string) $addon['price_unit']) ?>)
  </div>
  <div style="font-size:12.5px;">
    <strong>Manfaat (ilustrasi):</strong>
    <p style="margin:6px 0 0;"><?= e((string) $addon['terms_summary']) ?></p>
  </div>
  <div class="card" style="font-size:12.5px;font-weight:700;background:var(--bg-muted);">
    Memilih &ldquo;Tidak&rdquo; tidak memengaruhi tiket Anda.
  </div>
  <a class="btn btn-primary btn-full" href="<?= e(route_url('addons')) ?>">Tutup</a>
</section>
