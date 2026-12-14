<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MODEL login: mencari akun di tabel admin.
 */
class Auth_model extends CI_Model {

  // Cari admin berdasarkan username.
  // Hasil: 1 objek admin, atau NULL jika tidak ketemu.
  public function cari($username) {
    return $this->db
      ->get_where('admin', ['username' => $username])
      ->row();
  }
}
