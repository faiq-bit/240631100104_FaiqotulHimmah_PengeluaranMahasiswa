<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape($judul) ?> - Catatan Pengeluaran Mahasiswa</title>
  <link href="<?= base_url('assets/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/bi/bootstrap-icons.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?= site_url() ?>">
      <i class="bi bi-wallet2"></i> Catatan Pengeluaran
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url() ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('pengeluaran') ?>">Data Pengeluaran</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('pengeluaran/tambah') ?>">Tambah</a></li>
      </ul>
      <div class="d-flex align-items-center ms-md-4 mt-2 mt-md-0 text-white">
        <span class="me-3"><i class="bi bi-person-circle"></i>
          Halo, <?= html_escape($this->session->userdata('admin_nama')) ?></span>
        <a href="<?= site_url('auth/logout') ?>" class="btn btn-sm btn-outline-light"
           onclick="return confirm('Yakin ingin logout?')">
          <i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </div>
</nav>

<main class="container py-4">

<?php if ($this->session->flashdata('pesan')): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i> <?= $this->session->flashdata('pesan') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
