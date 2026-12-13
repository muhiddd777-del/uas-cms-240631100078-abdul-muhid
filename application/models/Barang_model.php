<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Model: semua query ke tabel barang
class Barang_model extends CI_Model {
    private $table = 'barang';

    public function semua($cari = '', $status = '')
    {
        if ($cari !== '') {
            $this->db->group_start()->like('nama_barang', $cari)->or_like('lokasi', $cari)->group_end();
        }
        if ($status !== '') {
            $this->db->where('status', $status);
        }
        return $this->db->order_by('tanggal', 'DESC')->order_by('id', 'DESC')->get($this->table)->result();
    }
    public function cari_id($id)   { return $this->db->get_where($this->table, array('id' => $id))->row(); }
    public function jumlah($s)     { return $this->db->where('status', $s)->count_all_results($this->table); }
    public function tambah($data)  { return $this->db->insert($this->table, $data); }
    public function ubah($id, $d)  { return $this->db->where('id', $id)->update($this->table, $d); }
    public function hapus($id)     { return $this->db->delete($this->table, array('id' => $id)); }
}
