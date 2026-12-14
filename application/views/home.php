<?php
// Nama bulan dalam Bahasa Indonesia untuk label "bulan ini"
$nama_bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
               'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$bulan_sekarang = $nama_bulan[(int) date('n')] . ' ' . date('Y');
?>

<!-- Sambutan -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <h1 class="h2 fw-bold text-success mb-1">Catatan Pengeluaran Mahasiswa</h1>
    <p class="text-muted mb-0">Catat pengeluaran harianmu supaya tahu uang habis ke mana.</p>
  </div>
  <a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-success">
    <i class="bi bi-plus-circle"></i> Tambah Pengeluaran
  </a>
</div>

<!-- Ringkasan angka -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm h-100 text-bg-success">
      <div class="card-body">
        <div class="small opacity-75"><i class="bi bi-wallet2"></i> Total Pengeluaran</div>
        <div class="fs-3 fw-bold">Rp <?= number_format($total, 0, ',', '.') ?></div>
        <div class="small opacity-75">dari semua catatan</div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="small text-muted"><i class="bi bi-calendar-month"></i> Bulan Ini</div>
        <div class="fs-3 fw-bold">Rp <?= number_format($bulan_ini, 0, ',', '.') ?></div>
        <div class="small text-muted"><?= $bulan_sekarang ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="small text-muted"><i class="bi bi-receipt"></i> Jumlah Transaksi</div>
        <div class="fs-3 fw-bold"><?= $jumlah ?></div>
        <div class="small text-muted">catatan tersimpan</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Per kategori -->
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h5 class="card-title mb-3">Pengeluaran per Kategori</h5>
        <?php if (empty($per_kategori)): ?>
          <p class="text-muted mb-0">Belum ada data.</p>
        <?php endif; ?>
        <?php foreach ($per_kategori as $k): ?>
          <?php $persen = $total ? round($k->total / $total * 100) : 0; ?>
          <div class="d-flex justify-content-between small mt-2">
            <span><?= html_escape($k->kategori) ?> (<?= $k->jumlah ?>x)</span>
            <span>Rp <?= number_format($k->total, 0, ',', '.') ?> &middot; <?= $persen ?>%</span>
          </div>
          <div class="progress" style="height: 8px;">
            <div class="progress-bar bg-success" style="width: <?= $persen ?>%"></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Transaksi terakhir -->
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="card-title mb-0">Transaksi Terakhir</h5>
          <a href="<?= site_url('pengeluaran') ?>" class="small text-success">Lihat semua &rarr;</a>
        </div>
        <?php if (empty($terbaru)): ?>
          <p class="text-muted mb-0">Belum ada data.</p>
        <?php endif; ?>
        <ul class="list-group list-group-flush">
          <?php foreach ($terbaru as $t): ?>
            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <div>
                <div><?= html_escape($t->keterangan) ?></div>
                <div class="small text-muted">
                  <?= date('d-m-Y', strtotime($t->tanggal)) ?> &middot; <?= html_escape($t->kategori) ?>
                </div>
              </div>
              <span class="fw-semibold text-danger text-nowrap">- Rp <?= number_format($t->nominal, 0, ',', '.') ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
