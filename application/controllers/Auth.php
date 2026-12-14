<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER login & logout (mengikuti materi Langkah 13-16).
 */
class Auth extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Auth_model');
  }

  // Tampilkan form login (kalau sudah login, langsung ke beranda)
  public function login() {
    if ($this->session->userdata('admin_id')) redirect('home');
    $this->load->view('auth/login');
  }

  // Proses login: cek username, lalu cocokkan password dengan hash
  public function proses() {
    $u = $this->input->post('username', TRUE);
    $p = $this->input->post('password');
    $a = $this->Auth_model->cari($u);

    if ($a && password_verify($p, $a->password)) {
      $this->session->sess_regenerate(TRUE); // ganti ID session agar lebih aman
      $this->session->set_userdata('admin_id', $a->id);
      $this->session->set_userdata('admin_nama', $a->nama);
      $this->session->set_flashdata('pesan', 'Selamat datang, ' . $a->nama . '!');
      redirect('home');
    }

    $this->session->set_flashdata('error', 'Username atau password salah.');
    $this->session->set_flashdata('username', $u); // agar username tidak perlu diketik ulang
    redirect('auth/login');
  }

  // Logout: hapus semua data session
  public function logout() {
    $this->session->sess_destroy();
    redirect('auth/login');
  }
}
