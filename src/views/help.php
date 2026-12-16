<?php

declare(strict_types=1);

/** @var string $backRoute */
?>
<section class="card">
  <div class="row-between">
    <strong>Bantuan</strong>
    <span class="badge-outline">P13 Bantuan</span>
  </div>
  <div class="card" style="font-size:12.5px;">
    <span>
      <strong>Cara mengubah layanan tambahan:</strong> ubah pilihan Ya/Tidak di
      halaman Layanan Tambahan sebelum membayar.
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
  <a class="btn btn-primary btn-full" href="<?= e(route_url($backRoute)) ?>">Tutup</a>
</section>
