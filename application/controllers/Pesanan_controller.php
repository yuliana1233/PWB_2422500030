
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Cek login pelanggan
        if (!$this->session->userdata('id')) {
            redirect('login');
            return;
        }

        $this->load->library('form_validation');

        // Model pesanan
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pengiriman_model', 'pengiriman_model');

        // Model produk
        $this->load->model('Produk_model', 'produk_model');
        $this->load->model('Produk_gambar_model', 'produk_gambar_model');

        // Model keranjang
        $this->load->model('Keranjang_model', 'keranjang_model');
        $this->load->model('Keranjang_produk_model', 'keranjang_produk_model');
    }

    // =====================================
    // MENAMPILKAN PESANAN PELANGGAN
    // =====================================
    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');

        $pesanan = $this->pesanan_model
            ->get_by_pelanggan($pelanggan_id);

        $data['pesanan'] = array();

        if (!empty($pesanan)) {

            foreach ($pesanan as $item) {

                $id_pesanan = $item['id_pesanan'];

                $pesanan_produk = $this->pesanan_produk_model
                    ->get_by_id_pesanan($id_pesanan);

                $produk_data = array();

                if (!empty($pesanan_produk)) {

                    foreach ($pesanan_produk as $produk_item) {

                        $produk = $this->produk_model
                            ->get_by_id($produk_item['produk_id']);

                        if (empty($produk)) {
                            continue;
                        }

                        $produk_item['nama_produk'] = $produk['nama'];
                        $produk_item['harga'] = $produk['harga'];

                        // Default gambar
                        $produk_item['gambar'] = '';

                        // Ambil gambar produk
                        $gambar_produk = $this->produk_gambar_model
                            ->get_by_produk_id($produk_item['produk_id']);

                        if (
                            !empty($gambar_produk) &&
                            isset($gambar_produk[0]['nama_gambar'])
                        ) {

                            $nama_file = trim(
                                $gambar_produk[0]['nama_gambar']
                            );

                            $nama_file = basename($nama_file);

                            $lokasi_file = FCPATH .
                                'uploads/produk/' . $nama_file;

                            if (
                                $nama_file != '' &&
                                file_exists($lokasi_file)
                            ) {

                                $produk_item['gambar'] = base_url(
                                    'uploads/produk/' .
                                    rawurlencode($nama_file)
                                );
                            }
                        }

                        $produk_data[] = $produk_item;
                    }
                }

                $item['produk'] = $produk_data;

                // Status pembayaran
                $pembayaran = $this->pembayaran_model
                    ->get_by_pesanan($id_pesanan);

                if (!empty($pembayaran)) {
                    $item['status_pembayaran'] =
                        $pembayaran['status'];
                } else {
                    $item['status_pembayaran'] =
                        'Menunggu Pembayaran';
                }

                // Data pengiriman
                $item['pengiriman'] = $this->pengiriman_model
                    ->get_by_pesanan($id_pesanan);

                $data['pesanan'][] = $item;
            }
        }

        // Tampilkan halaman
        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    // =====================================
    // MEMBUAT PESANAN BARU
    // =====================================
    public function tambah_pesanan()
    {
        $pelanggan_id = $this->session->userdata('id');

        $id_keranjang = $this->input->post('keranjang_id');

        if (empty($id_keranjang)) {
            redirect('keranjang');
            return;
        }

        // Cek kepemilikan keranjang
        $keranjang = $this->keranjang_model
            ->getKeranjangByIdAndPelanggan(
                $id_keranjang,
                $pelanggan_id
            );

        if (empty($keranjang)) {

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Keranjang tidak ditemukan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Ambil produk dalam keranjang
        $keranjang_produk = $this->keranjang_produk_model
            ->get_by_keranjang($id_keranjang);

        if (empty($keranjang_produk)) {
            redirect('keranjang');
            return;
        }

        // =================================
        // VALIDASI STOK PRODUK
        // =================================

        foreach ($keranjang_produk as $item) {

            $produk = $this->produk_model
                ->get_by_id($item['produk_id']);

            if (empty($produk)) {

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Produk tidak ditemukan.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            if (
                $item['jumlah'] <= 0 ||
                $produk['stok'] < $item['jumlah']
            ) {

                $nama_produk = htmlspecialchars(
                    $produk['nama'],
                    ENT_QUOTES,
                    'UTF-8'
                );

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Stok produk ' . $nama_produk . ' tidak mencukupi.
                    </div>'
                );

                redirect('keranjang');
                return;
            }
        }

        // =================================
        // MULAI TRANSAKSI DATABASE
        // =================================

        $this->db->trans_begin();

        // Simpan data pesanan
        $data_pesanan = array(
            'pelanggan_id' => $pelanggan_id,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan' => $keranjang['total']
        );

        $id_pesanan = $this->pesanan_model
            ->tambah($data_pesanan);

        if (!$id_pesanan) {

            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Gagal membuat pesanan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // =================================
        // SIMPAN DETAIL DAN KURANGI STOK
        // =================================

        foreach ($keranjang_produk as $item) {

            $produk = $this->produk_model
                ->get_by_id($item['produk_id']);

            if (empty($produk)) {
                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Produk tidak ditemukan.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            $stok_baru = $produk['stok'] - $item['jumlah'];

            // Update stok
            $this->db->where(
                'id_produk',
                $item['produk_id']
            );

            $update_stok = $this->db->update(
                'produk',
                array('stok' => $stok_baru)
            );

            if (!$update_stok) {
                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Gagal memperbarui stok produk.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            // Simpan detail pesanan
            $data_produk = array(
                'pesanan_id' => $id_pesanan,
                'produk_id' => $item['produk_id'],
                'jumlah' => $item['jumlah']
            );

            $hasil_detail = $this->pesanan_produk_model
                ->tambah($data_produk);

            if (!$hasil_detail) {
                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Gagal menyimpan detail pesanan.
                    </div>'
                );

                redirect('keranjang');
                return;
            }
        }

        // =================================
        // HAPUS KERANJANG
        // =================================

        $this->keranjang_produk_model
            ->hapus($id_keranjang);

        $this->keranjang_model
            ->hapus($id_keranjang);

        // =================================
        // CEK TRANSAKSI
        // =================================

        if ($this->db->trans_status() === FALSE) {

            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Terjadi kesalahan saat menyimpan pesanan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Simpan transaksi
        $this->db->trans_commit();

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">
                Pesanan berhasil dibuat.
            </div>'
        );

        redirect('pesanan');
    }
}
