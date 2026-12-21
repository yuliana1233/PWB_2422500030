
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Produk_model');
        $this->load->model('Produk_kategori_model');
        $this->load->model('Produk_gambar_model');
    }

    public function detail($id = 0)
    {
        if ($id == 0) {
            redirect('/');
            return;
        }

        $produk = $this->Produk_model->get_by_id($id);

        if (!$produk) {
            redirect('/');
            return;
        }

        $data['produk'] = $produk;

        // Mengambil gambar produk
        $data['list_gambar'] =
            $this->Produk_gambar_model->get_by_produk_id($id);

        // Mengambil kategori berdasarkan kategori_id
        $data['kategori'] =
            $this->Produk_kategori_model->get_by_id($produk['kategori_id']);

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/produk_detail', $data);
        $this->load->view('ecom/template/footer');
    }
}
