<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->library('form_validation');
        $this->load->model('Produk_kategori_model', 'produk_kategori_model');
    }

    public function index()
    {
        $data['title'] = 'Data Kategori';
        $data['list_kategori'] = $this->produk_kategori_model->get_all();

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar', $data);
        $this->load->view('administrator/kategori/index', $data);
        $this->load->view('administrator/templates/footer', $data);
    }

    public function tambah_kategori()
    {
        $data['title'] = 'Tambah Kategori';
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim');

        if ($this->form_validation->run() !== FALSE) {
            $this->_simpan_kategori();
            return;
        }

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar', $data);
        $this->load->view('administrator/kategori/tambah_kategori', $data);
        $this->load->view('administrator/templates/footer', $data);
    }

    private function _simpan_kategori()
    {
        $deskripsi = $this->input->post('deskripsi_kategori', TRUE);

        $data = [
            'nama' => (string) $this->input->post('nama_kategori', TRUE),
            'deskripsi' => $deskripsi !== null ? (string) $deskripsi : '',
        ];

        $simpan = $this->produk_kategori_model->tambah($data);

        if ($simpan) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert"><div>Berhasil Tambah Kategori!</div></div>'
            );
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert"><div>Gagal Tambah Kategori!</div></div>'
            );
        }

        redirect('admin/kategori');
    }

    public function ubah_kategori($id = null)
    {
        if (empty($id) || !ctype_digit((string) $id)) {
            show_404();
            return;
        }

        $kategori = $this->produk_kategori_model->get_by_id((int) $id);
        if (!$kategori) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert"><div>Kategori Tidak Ditemukan!</div></div>'
            );
            redirect('admin/kategori');
            return;
        }

        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim');

        if ($this->form_validation->run() !== FALSE) {
            $this->_ubah_kategori((int) $id);
            return;
        }

        $data['title'] = 'Ubah Kategori';
        $data['kategori'] = $kategori;

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar', $data);
        $this->load->view('administrator/kategori/ubah_kategori', $data);
        $this->load->view('administrator/templates/footer', $data);
    }

    private function _ubah_kategori($id)
    {
        $deskripsi = $this->input->post('deskripsi_kategori', TRUE);

        $data = [
            'nama' => (string) $this->input->post('nama_kategori', TRUE),
            'deskripsi' => $deskripsi !== null ? (string) $deskripsi : '',
        ];

        $ubah = $this->produk_kategori_model->ubah((int) $id, $data);

        if ($ubah) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">Berhasil Ubah Kategori!</div>'
            );
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">Gagal Ubah Kategori!</div>'
            );
        }

        redirect('admin/kategori');
    }

    public function hapus_kategori($id = null)
    {
        if (empty($id) || !ctype_digit((string) $id)) {
            show_404();
            return;
        }

        $kategori = $this->produk_kategori_model->get_by_id((int) $id);
        if (!$kategori) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert"><div>Kategori Tidak Ditemukan!</div></div>'
            );
            redirect('admin/kategori');
            return;
        }

        $hapus = $this->produk_kategori_model->hapus((int) $id);

        if ($hapus) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert"><div>Berhasil Hapus Kategori!</div></div>'
            );
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert"><div>Gagal Hapus Kategori!</div></div>'
            );
        }

        redirect('admin/kategori');
    }
}