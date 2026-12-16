<?php

declare(strict_types=1);

/** @var array{caption:string,title:string,subtitle?:string,back:?string} $screenMeta */
/** @var string $viewFile */
/** @var array<string, mixed> $viewData */
$currentRoute = (string) ($viewData['route'] ?? 'home');
$flashToast = (string) ($viewData['flashToast'] ?? '');
$bottomBarHtml = '';

ob_start();
extract($viewData, EXTR_SKIP);
require $viewFile;
$mainContentHtml = (string) ob_get_clean();

$mainJumpLinks = [
    ['route' => 'home', 'label' => 'P1 Beranda'],
    ['route' => 'search', 'label' => 'P2 Pencarian Tiket Pesawat'],
    ['route' => 'results', 'label' => 'P3 Hasil Pencarian'],
    ['route' => 'detail', 'label' => 'P4 Detail Penerbangan'],
    ['route' => 'passenger', 'label' => 'P5 Data Penumpang (Langkah 1)'],
    ['route' => 'addons', 'label' => 'P6 Layanan Tambahan (Langkah 2)'],
    ['route' => 'payment', 'label' => 'P9 Pembayaran (Langkah 3)'],
    ['route' => 'confirmation', 'label' => 'P10 Konfirmasi Pemesanan'],
];
$supportJumpLinks = [
    ['route' => 'orders', 'label' => 'Pesanan Saya'],
    ['route' => 'profile', 'label' => 'Profil'],
];
?>
<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($screenMeta['caption']) ?> — Traveloka Wireframe (Ilustrasi)</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body data-flash-toast="<?= e($flashToast) ?>">
  <div class="app-shell">
    <div class="phone-column">
      <div class="screen-caption" aria-live="polite">
        <span><?= e($screenMeta['caption']) ?></span>
        <span class="screen-caption-tag">/?route=<?= e($currentRoute) ?></span>
      </div>

      <div class="phone-frame" role="region" aria-label="<?= e($screenMeta['title']) ?>">
        <header class="phone-header">
          <?php if (!empty($screenMeta['back'])): ?>
            <a
              class="back-btn"
              href="<?= e((string) $screenMeta['back']) ?>"
              aria-label="Kembali"
              title="Kembali"
            >&larr;</a>
          <?php endif; ?>
          <div class="header-title-wrap">
            <h1 class="header-title"><?= e($screenMeta['title']) ?></h1>
            <?php if (!empty($screenMeta['subtitle'])): ?>
              <p class="header-subtitle"><?= e((string) $screenMeta['subtitle']) ?></p>
            <?php endif; ?>
          </div>
        </header>

        <main class="phone-content" id="js-phone-content">
          <?= $mainContentHtml ?>
        </main>

        <?= $bottomBarHtml ?>

        <div class="toast-container" id="js-toast-container" role="status" aria-live="polite" hidden>
          <div class="toast-box" id="js-toast-box"></div>
        </div>

        <?= $sheetsHtml ?? '' ?>

        <!-- Sheet P13 Bantuan (tersedia global) -->
        <div
          class="sheet-backdrop"
          data-sheet="help"
          role="dialog"
          aria-modal="true"
          aria-labelledby="sheet-help-title"
          hidden
        >
          <div class="sheet-panel">
            <div class="sheet-handle" aria-hidden="true"></div>
            <div class="sheet-header">
              <h2 id="sheet-help-title" class="sheet-title" tabindex="-1" data-sheet-focus>Bantuan</h2>
              <span class="badge-outline">P13 Bantuan</span>
            </div>

            <div class="card" style="font-size:12.5px;">
              <span>
                <strong>Cara mengubah layanan tambahan:</strong> ubah pilihan
                Ya/Tidak di halaman Layanan Tambahan sebelum membayar.
              </span>
            </div>

            <div class="card" style="font-size:12.5px;">
              <span>
                <strong>Asal selisih harga:</strong> buka Lihat rincian biaya.
              </span>
            </div>

            <button
              type="button"
              class="btn btn-secondary btn-full"
              data-toast-msg="Simulasi: Menghubungkan ke layanan chat bantuan."
            >
              Hubungi bantuan (chat)
            </button>

            <button type="button" class="btn btn-primary btn-full" data-close-sheet>
              Tutup
            </button>
          </div>
        </div>
      </div>

      <div class="disclaimer-note">
        Prototype Wireframe Rekayasa Interaksi (PHP + MySQL) &middot; Semua data bersifat ilustrasi
      </div>
    </div>

    <aside class="control-panel" aria-label="Panel Kontrol Prototype">
      <div>
        <h2 class="control-title">Panel Kontrol Prototype</h2>
        <p class="control-subtitle">
          Lompat ke layar atau simulasikan kondisi uji. Seluruh transaksi tersimpan di MySQL.
        </p>
      </div>

      <div>
        <div style="font-size:12px;font-weight:700;margin-bottom:6px;">Lompat ke layar (Alur Utama)</div>
        <div class="jump-grid">
          <?php foreach ($mainJumpLinks as $item): ?>
            <a
              href="<?= e(route_url($item['route'])) ?>"
              class="jump-btn <?= $currentRoute === $item['route'] ? 'is-current' : '' ?>"
            ><?= e($item['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div style="font-size:12px;font-weight:700;margin-bottom:6px;">Layar Pendukung</div>
        <div class="jump-grid">
          <?php foreach ($supportJumpLinks as $item): ?>
            <a
              href="<?= e(route_url($item['route'])) ?>"
              class="jump-btn <?= $currentRoute === $item['route'] ? 'is-current' : '' ?>"
            ><?= e($item['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <label class="control-check">
        <input type="checkbox" id="js-sim-fail-control">
        <span>Simulasikan pembayaran gagal</span>
      </label>

      <label class="control-check">
        <input type="checkbox" id="js-dark-toggle">
        <span>Mode gelap (grayscale)</span>
      </label>

      <form method="post" action="<?= e(route_url('home')) ?>" style="margin:0;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="reset_all">
        <button type="submit" class="btn btn-secondary btn-full">Mulai ulang</button>
      </form>
    </aside>
  </div>

  <script src="assets/app.js"></script>
  <?= $extraScriptHtml ?? '' ?>
</body>
</html>
