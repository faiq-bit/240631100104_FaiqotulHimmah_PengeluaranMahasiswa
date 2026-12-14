<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Catatan Pengeluaran Mahasiswa</title>
  <link href="<?= base_url('assets/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/bi/bootstrap-icons.min.css') ?>" rel="stylesheet">
  <style>
    body { min-height: 100vh; }
    .panel-info { background: #146c43; }
    .fitur i { width: 2.25rem; height: 2.25rem; }
  </style>
</head>
<body class="bg-light">

<div class="container-fluid">
  <div class="row min-vh-100">

    <!-- Kiri: perkenalan aplikasi -->
    <div class="col-lg-6 panel-info text-white d-flex align-items-center p-4 p-lg-5">
      <div class="mx-auto" style="max-width: 460px;">
        <div class="fs-4 fw-semibold mb-4"><i class="bi bi-wallet2"></i> Catatan Pengeluaran</div>
        <h1 class="display-6 fw-bold mb-3">Catat Pengeluaranmu, Kenali Kebiasaanmu.</h1>
        <p class="lead opacity-75 mb-4 d-none d-lg-block">
          Catat setiap pengeluaran dengan mudah agar kamu tahu ke mana uangmu digunakan.
        </p>
        <ul class="list-unstyled fitur d-none d-lg-block mb-0">
          <li class="d-flex align-items-center mb-3">
            <i class="bi bi-pencil-square bg-white text-success rounded-circle d-inline-flex align-items-center justify-content-center me-3"></i>
            Catat pengeluaran dalam hitungan detik
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="bi bi-pie-chart bg-white text-success rounded-circle d-inline-flex align-items-center justify-content-center me-3"></i>
            Rekap total & pengeluaran per kategori
          </li>
          <li class="d-flex align-items-center">
            <i class="bi bi-shield-lock bg-white text-success rounded-circle d-inline-flex align-items-center justify-content-center me-3"></i>
            Data pribadi terlindungi login
          </li>
        </ul>
      </div>
    </div>

    <!-- Kanan: form login -->
    <div class="col-lg-6 d-flex align-items-center p-4 p-lg-5">
      <div class="w-100 mx-auto" style="max-width: 400px;">
        <h2 class="h3 fw-bold mb-1">Masuk</h2>
        <p class="text-muted mb-4">Silakan login untuk mengelola catatan pengeluaranmu.</p>

        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger py-2">
            <i class="bi bi-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('auth/proses') ?>">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input name="username" class="form-control" required autofocus
                     value="<?= html_escape($this->session->flashdata('username')) ?>">
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" id="password" class="form-control" required>
              <button type="button" class="btn btn-outline-secondary" id="lihat" title="Lihat password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-success w-100 py-2">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
          </button>
        </form>

        <p class="text-muted small text-center mt-4 mb-0">
          <i class="bi bi-shield-check"></i> Password disimpan dalam bentuk hash, bukan teks asli.
        </p>
      </div>
    </div>

  </div>
</div>

<script>
  // Tombol mata: tampilkan / sembunyikan password
  document.getElementById('lihat').onclick = function () {
    var p = document.getElementById('password');
    p.type = (p.type === 'password') ? 'text' : 'password';
    this.innerHTML = (p.type === 'password') ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
  };
</script>
</body>
</html>
