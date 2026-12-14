<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MODEL: satu-satunya bagian yang berkomunikasi dengan database.
 * Semua query ke tabel `pengeluaran` ada di sini.
 */
class Pengeluaran_model extends CI_Model {

  private $tabel = 'pengeluaran';

  // READ: ambil semua data (bisa dicari dengan kata kunci $q
  // dan difilter berdasarkan rentang tanggal $dari - $sampai)
  public function get_all($q = NULL, $dari = NULL, $sampai = NULL) {
    if ($q) {
      $this->db->group_start()
               ->like('keterangan', $q)
               ->or_like('kategori', $q)
               ->group_end();
    }
    if ($dari)   $this->db->where('tanggal >=', $dari);    // mulai tanggal
    if ($sampai) $this->db->where('tanggal <=', $sampai);  // sampai tanggal
    $this->db->order_by('tanggal', 'DESC');
    return $this->db->get($this->tabel)->result();
  }

  // READ: ambil satu data berdasarkan id (untuk form edit)
  public function get($id) {
    return $this->db->get_where($this->tabel, ['id_pengeluaran' => $id])->row();
  }

  // CREATE: tambah data baru
  public function insert($data) {
    return $this->db->insert($this->tabel, $data);
  }

  // UPDATE: ubah data berdasarkan id
  public function update($id, $data) {
    return $this->db->where('id_pengeluaran', $id)->update($this->tabel, $data);
  }

  // DELETE: hapus data berdasarkan id
  public function delete($id) {
    return $this->db->delete($this->tabel, ['id_pengeluaran' => $id]);
  }

  // Total semua pengeluaran (untuk halaman utama)
  public function total() {
    $row = $this->db->select_sum('nominal')->get($this->tabel)->row();
    return (int) $row->nominal;
  }

  // Total pengeluaran bulan ini (untuk halaman utama)
  public function total_bulan_ini() {
    $row = $this->db->select_sum('nominal')
                    ->where('tanggal >=', date('Y-m-01'))
                    ->where('tanggal <=', date('Y-m-t'))
                    ->get($this->tabel)->row();
    return (int) $row->nominal;
  }

  // Jumlah seluruh transaksi (untuk halaman utama)
  public function jumlah_transaksi() {
    return $this->db->count_all($this->tabel);
  }

  // N transaksi terbaru (untuk halaman utama)
  public function terbaru($n = 5) {
    return $this->db->order_by('tanggal', 'DESC')
                    ->order_by('id_pengeluaran', 'DESC')
                    ->limit($n)
                    ->get($this->tabel)->result();
  }

  // Total per kategori (untuk halaman utama)
  public function total_per_kategori() {
    return $this->db->select('kategori, SUM(nominal) AS total, COUNT(*) AS jumlah')
                    ->group_by('kategori')
                    ->order_by('total', 'DESC')
                    ->get($this->tabel)->result();
  }
}
