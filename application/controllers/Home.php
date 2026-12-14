<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER halaman utama (http://localhost/pengeluaran/)
 */
class Home extends CI_Controller {

  public function __construct() {
    parent::__construct();
    // Proteksi: belum login -> lempar ke halaman login
    if ( ! $this->session->userdata('admin_id')) {
      redirect('auth/login');
    }
    $this->load->model('Pengeluaran_model');
  }

  public function index() {
    $data['judul']       = 'Beranda';
    $data['total']       = $this->Pengeluaran_model->total();
    $data['bulan_ini']    = $this->Pengeluaran_model->total_bulan_ini();
    $data['jumlah']       = $this->Pengeluaran_model->jumlah_transaksi();
    $data['terbaru']      = $this->Pengeluaran_model->terbaru(5);
    $data['per_kategori'] = $this->Pengeluaran_model->total_per_kategori();

    $this->load->view('templates/header', $data);
    $this->load->view('home', $data);
    $this->load->view('templates/footer');
  }
}
