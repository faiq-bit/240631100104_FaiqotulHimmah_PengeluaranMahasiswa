<?php
// $p berisi data lama saat edit, NULL saat tambah
$id = $p->id_pengeluaran ?? '';
?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <h2 class="h4 mb-4"><?= $id ? 'Edit' : 'Tambah' ?> Pengeluaran</h2>

        <form method="post" action="<?= site_url('pengeluaran/simpan') ?>" novalidate>
          <input type="hidden" name="id_pengeluaran" value="<?= html_escape($id) ?>">

          <div class="mb-3">
            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
            <input type="date" name="tanggal" max="<?= date('Y-m-d') ?>"
                   class="form-control <?= form_error('tanggal') ? 'is-invalid' : '' ?>"
                   value="<?= set_value('tanggal', $p->tanggal ?? date('Y-m-d')) ?>">
            <?= form_error('tanggal', '<div class="invalid-feedback">', '</div>') ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori <span class="text-danger">*</span></label>
            <select name="kategori"
                    class="form-select <?= form_error('kategori') ? 'is-invalid' : '' ?>">
              <option value="">-- Pilih kategori --</option>
              <?php foreach ($kategori as $k): ?>
                <option value="<?= $k ?>" <?= set_select('kategori', $k, ($p->kategori ?? '') === $k) ?>>
                  <?= $k ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= form_error('kategori', '<div class="invalid-feedback">', '</div>') ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Keterangan <span class="text-danger">*</span></label>
            <input name="keterangan" placeholder="contoh: Nasi pecel di kantin"
                   class="form-control <?= form_error('keterangan') ? 'is-invalid' : '' ?>"
                   value="<?= set_value('keterangan', $p->keterangan ?? '') ?>">
            <?= form_error('keterangan', '<div class="invalid-feedback">', '</div>') ?>
          </div>

          <div class="mb-4">
            <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="nominal" min="1" max="100000000" placeholder="contoh: 15000"
                   class="form-control <?= form_error('nominal') ? 'is-invalid' : '' ?>"
                   value="<?= set_value('nominal', $p->nominal ?? '') ?>">
            <?= form_error('nominal', '<div class="invalid-feedback">', '</div>') ?>
          </div>

          <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
          <a href="<?= site_url('pengeluaran') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>