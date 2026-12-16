<?php

declare(strict_types=1);

/** @var string|null $dbError */
?>
<section class="card">
  <strong>Koneksi Database Belum Siap</strong>
  <p style="margin:0;font-size:12.5px;">
    Pastikan MySQL/MariaDB aktif serta berkas <code>database/schema.sql</code>
    dan <code>database/seed.sql</code> sudah diimpor.
  </p>
  <div style="font-size:12px;color:var(--text-muted);">
    Atur variabel lingkungan <code>DB_HOST</code>, <code>DB_PORT</code>,
    <code>DB_NAME</code>, <code>DB_USER</code>, <code>DB_PASS</code> atau salin
    <code>config/config.example.php</code> ke <code>config/config.php</code>.
  </div>
  <?php if (!empty($dbError) && (getenv('APP_ENV') ?: 'development') !== 'production'): ?>
    <div class="field-error"><?= e($dbError) ?></div>
  <?php endif; ?>
</section>
