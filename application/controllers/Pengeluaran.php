<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER: pengatur alur CRUD pengeluaran.
 * Menerima permintaan dari browser -> minta data ke Model -> kirim ke View.
 */
class Pengeluaran extends CI_Controller {

  // Daftar kategori untuk dropdown di form
  private $kategori = ['Makan', 'Kos', 'Transportasi', 'Internet & Pulsa', 'Kuliah', 'Pengembangan Diri', 'Kebutuhan Pribadi', 'Hiburan', 'Lainnya'];

  public function __construct() {
    parent::__construct();
    // Proteksi: belum login -> lempar ke halaman login
    if ( ! $this->session->userdata('admin_id')) {
      redirect('auth/login');
    }
    $this->load->model('Pengeluaran_model');
  }

  // READ: tampilkan daftar pengeluaran (+ pencarian & filter rentang tanggal)
  public function index() {
    $q      = $this->input->get('q', TRUE);
    $dari   = $this->input->get('dari', TRUE);
    $sampai = $this->input->get('sampai', TRUE);

    // Kalau tanggal terbalik (dari > sampai), tukar supaya tetap benar
    if ($dari && $sampai && $dari > $sampai) {
      list($dari, $sampai) = [$sampai, $dari];
    }

    $data['judul']       = 'Data Pengeluaran';
    $data['q']           = $q;
    $data['dari']        = $dari;
    $data['sampai']      = $sampai;
    $data['pengeluaran'] = $this->Pengeluaran_model->get_all($q, $dari, $sampai);

    $this->load->view('templates/header', $data);
    $this->load->view('pengeluaran/index', $data);
    $this->load->view('templates/footer');
  }

  // Tampilkan form tambah (form kosong)
  public function tambah() {
    $this->tampil_form();
  }

  // Tampilkan form edit (form terisi data lama)
  public function edit($id) {
    $p = $this->Pengeluaran_model->get($id);
    if ( ! $p) show_404();
    $this->tampil_form($p);
  }

  // CREATE & UPDATE: proses simpan dari form
  public function simpan() {
    $id = $this->input->post('id_pengeluaran');

    // Validasi: kolom wajib tidak boleh kosong
    $this->form_validation->set_rules('tanggal', 'Tanggal', 'required|callback_cek_tanggal');
    $this->form_validation->set_rules('kategori', 'Kategori', 'required');
    $this->form_validation->set_rules('keterangan', 'Keterangan', 'required|trim');
    $this->form_validation->set_rules('nominal', 'Nominal', 'required|integer|greater_than[0]|less_than_equal_to[100000000]');
    $this->form_validation->set_message('required', '{field} wajib diisi.');
    $this->form_validation->set_message('integer', '{field} harus berupa angka.');
    $this->form_validation->set_message('greater_than', '{field} harus lebih dari 0.');
    $this->form_validation->set_message('less_than_equal_to', '{field} maksimal Rp 100.000.000.');

    if ($this->form_validation->run() === FALSE) {
      // Gagal validasi -> tampilkan form lagi dengan pesan error & isian sebelumnya
      $this->tampil_form($id ? (object) ['id_pengeluaran' => $id] : NULL);
      return;
    }

    $d = [
      'tanggal'    => $this->input->post('tanggal', TRUE),
      'kategori'   => $this->input->post('kategori', TRUE),
      'keterangan' => $this->input->post('keterangan', TRUE),
      'nominal'    => $this->input->post('nominal', TRUE),
    ];

    if ($id) {
      $this->Pengeluaran_model->update($id, $d);
      $this->session->set_flashdata('pesan', 'Data pengeluaran berhasil diubah.');
    } else {
      $this->Pengeluaran_model->insert($d);
      $this->session->set_flashdata('pesan', 'Data pengeluaran berhasil ditambahkan.');
    }
    redirect('pengeluaran');
  }

  // Validasi tambahan: tanggal tidak boleh melebihi hari ini
  public function cek_tanggal($tgl) {
    if ($tgl > date('Y-m-d')) {
      $this->form_validation->set_message('cek_tanggal', '{field} tidak boleh melebihi hari ini.');
      return FALSE;
    }
    return TRUE;
  }

  // DELETE: hapus data
  public function hapus($id) {
    $this->Pengeluaran_model->delete($id);
    $this->session->set_flashdata('pesan', 'Data pengeluaran berhasil dihapus.');
    redirect('pengeluaran');
  }

  // Fungsi bantu: memuat form (dipakai untuk tambah, edit, dan saat validasi gagal)
  private function tampil_form($p = NULL) {
    $data['judul']    = ($p ? 'Edit' : 'Tambah') . ' Pengeluaran';
    $data['p']        = $p;
    $data['kategori'] = $this->kategori;

    $this->load->view('templates/header', $data);
    $this->load->view('pengeluaran/form', $data);
    $this->load->view('templates/footer');
  }
}
