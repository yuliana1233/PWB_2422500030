<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pelanggan_model');
    }

    public function index()
    {
        if (!$this->session->has_userdata('pelanggan_login') || !$this->session->userdata('id')) {
            redirect('login');
            return;
        }

        $id_pelanggan = $this->session->userdata('id');
        $data['user'] = $this->db->get_where('pelanggan', ['id_pelanggan' => $id_pelanggan])->row_array();

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/profil', $data);
        $this->load->view('ecom/template/footer');
    }
}