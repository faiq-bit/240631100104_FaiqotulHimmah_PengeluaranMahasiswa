<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h2 class="mb-0">Data Pengeluaran</h2>
  <a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-success">
    <i class="bi bi-plus-circle"></i> Tambah Pengeluaran
  </a>
</div>

<?php
// Tanggal untuk tombol cepat
$hari_ini     = date('Y-m-d');
$awal_minggu  = date('Y-m-d', strtotime('monday this week'));
$awal_bulan   = date('Y-m-01');
?>

<!-- Pencarian & filter rentang tanggal -->
<form method="get" class="row g-2 mb-2">
  <div class="col-md-4">
    <input name="q" class="form-control" placeholder="Cari keterangan / kategori"
           value="<?= html_escape($q) ?>">
  </div>
  <div class="col-6 col-md-2">
    <input type="date" name="dari" class="form-control" title="Dari tanggal"
           value="<?= html_escape($dari) ?>">
  </div>
  <div class="col-6 col-md-2">
    <input type="date" name="sampai" class="form-control" title="Sampai tanggal"
           value="<?= html_escape($sampai) ?>">
  </div>
  <div class="col-md-4 d-flex gap-2">
    <button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    <a href="<?= site_url('pengeluaran') ?>" class="btn btn-outline-secondary">Reset</a>
  </div>
</form>

<!-- Tombol cepat: hari ini / minggu ini / bulan ini -->
<div class="d-flex flex-wrap gap-2 mb-3 small">
  <span class="text-muted align-self-center">Cepat:</span>
  <a class="btn btn-sm btn-outline-success"
     href="<?= site_url('pengeluaran?dari=' . $hari_ini . '&sampai=' . $hari_ini) ?>">Hari ini</a>
  <a class="btn btn-sm btn-outline-success"
     href="<?= site_url('pengeluaran?dari=' . $awal_minggu . '&sampai=' . $hari_ini) ?>">Minggu ini</a>
  <a class="btn btn-sm btn-outline-success"
     href="<?= site_url('pengeluaran?dari=' . $awal_bulan . '&sampai=' . $hari_ini) ?>">Bulan ini</a>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-success">
        <tr>
          <th>No</th><th>Tanggal</th><th>Kategori</th><th>Keterangan</th>
          <th class="text-end">Nominal</th><th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php $total = 0; ?>
      <?php foreach ($pengeluaran as $i => $p): ?>
        <?php $total += $p->nominal; ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= date('d-m-Y', strtotime($p->tanggal)) ?></td>
          <td><span class="badge text-bg-secondary"><?= html_escape($p->kategori) ?></span></td>
          <td><?= html_escape($p->keterangan) ?></td>
          <td class="text-end">Rp <?= number_format($p->nominal, 0, ',', '.') ?></td>
          <td class="text-center text-nowrap">
            <a href="<?= site_url('pengeluaran/edit/' . $p->id_pengeluaran) ?>"
               class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
            <a href="<?= site_url('pengeluaran/hapus/' . $p->id_pengeluaran) ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
               <i class="bi bi-trash"></i> Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>

      <?php if (empty($pengeluaran)): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="4" class="text-end">Total</th>
          <th class="text-end">Rp <?= number_format($total, 0, ',', '.') ?></th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>