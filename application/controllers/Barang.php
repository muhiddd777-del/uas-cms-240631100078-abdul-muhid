<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Controller: menerima request, memanggil model, menampilkan view
class Barang extends CI_Controller {
    private $status = array('Hilang', 'Ditemukan', 'Dikembalikan');

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    public function index()
    {
        $data['jumlah'] = array();
        foreach ($this->status as $s) {
            $data['jumlah'][$s] = $this->Barang_model->jumlah($s);
        }
        $this->tampil('home', $data);
    }

    public function daftar()
    {
        $data['cari']   = trim((string) $this->input->get('cari'));
        $data['status'] = (string) $this->input->get('status');
        $data['pilihan'] = $this->status;
        $data['barang'] = $this->Barang_model->semua($data['cari'], $data['status']);
        $this->tampil('barang/daftar', $data);
    }

    public function tambah()
    {
        if ($this->input->method() === 'post' && $this->valid()) {
            $this->Barang_model->tambah($this->input_data());
            $this->selesai('Data berhasil ditambahkan.');
        }
        $this->form('Tambah data barang', 'barang/tambah', NULL);
    }

    public function edit($id = 0)
    {
        $barang = $this->Barang_model->cari_id((int) $id);
        if ( ! $barang) show_404();

        if ($this->input->method() === 'post' && $this->valid()) {
            $this->Barang_model->ubah($barang->id, $this->input_data());
            $this->selesai('Data berhasil diubah.');
        }
        $this->form('Ubah data barang', 'barang/edit/'.$barang->id, $barang);
    }

    // Hapus hanya lewat POST agar tidak terhapus karena membuka link
    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post' || ! $this->Barang_model->cari_id((int) $id)) show_404();
        $this->Barang_model->hapus((int) $id);
        $this->selesai('Data berhasil dihapus.');
    }

    private function valid()
    {
        $v = $this->form_validation;
        $v->set_rules('nama_barang', 'Nama barang', 'trim|required|max_length[100]');
        $v->set_rules('lokasi', 'Lokasi', 'trim|required|max_length[100]');
        $v->set_rules('tanggal', 'Tanggal', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $v->set_rules('deskripsi', 'Deskripsi', 'trim|required');
        $v->set_rules('status', 'Status', 'required|in_list['.implode(',', $this->status).']');
        $v->set_message('required', '{field} wajib diisi.');
        $v->set_message('max_length', '{field} maksimal {param} karakter.');
        $v->set_message('regex_match', 'Format {field} tidak valid.');
        $v->set_message('in_list', '{field} tidak valid.');
        return $v->run();
    }

    private function input_data()
    {
        $data = array();
        foreach (array('nama_barang', 'lokasi', 'tanggal', 'deskripsi', 'status') as $f) {
            $data[$f] = $this->input->post($f);
        }
        return $data;
    }

    private function form($judul, $aksi, $barang)
    {
        $this->tampil('barang/form', array('judul' => $judul, 'aksi' => $aksi, 'barang' => $barang, 'pilihan' => $this->status));
    }

    private function selesai($pesan)
    {
        $this->session->set_flashdata('pesan', $pesan);
        redirect('barang/daftar');
    }

    private function tampil($view, $data)
    {
        $this->load->view('templates/header', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }
}
