
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$tanggal_pesanan = isset($pesanan['tanggal_pesanan'])
    ? $pesanan['tanggal_pesanan'] : '-';

$nama_pelanggan = isset($pesanan['nama_pelanggan'])
    ? $pesanan['nama_pelanggan'] : '-';

$alamat = isset($pesanan['alamat'])
    ? $pesanan['alamat'] : '-';

$kota = isset($pesanan['kota'])
    ? $pesanan['kota'] : '';

$tanggal_kirim = isset($pengiriman['tanggal_kirim'])
    ? $pengiriman['tanggal_kirim'] : '-';

$ekspedisi = isset($pengiriman['ekspedisi'])
    ? $pengiriman['ekspedisi'] : '-';

$no_resi = isset($pengiriman['no_resi'])
    ? $pengiriman['no_resi'] : '-';
?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <b>Surat Jalan</b>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin/pesanan'); ?>">
                                Pesanan
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Cetak Kirim
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">

                            <h3 class="text-center mb-4">
                                <strong>SURAT JALAN</strong>
                            </h3>

                            <hr>

                            <h5><strong>INFORMASI PENERIMA</strong></h5>

                            <p>
                                <strong>Nama Pelanggan:</strong>
                                <?php echo htmlspecialchars($nama_pelanggan); ?>
                            </p>

                            <p>
                                <strong>Alamat:</strong>
                                <?php echo htmlspecialchars($alamat . ', ' . $kota); ?>
                            </p>

                            <hr>

                            <h5><strong>INFORMASI PENGIRIMAN</strong></h5>

                            <p>
                                <strong>Tanggal Pesanan:</strong>
                                <?php echo htmlspecialchars($tanggal_pesanan); ?>
                            </p>

                            <p>
                                <strong>Tanggal Kirim:</strong>
                                <?php echo htmlspecialchars($tanggal_kirim); ?>
                            </p>

                            <p>
                                <strong>Ekspedisi:</strong>
                                <?php echo htmlspecialchars($ekspedisi); ?>
                            </p>

                            <p>
                                <strong>Nomor Resi:</strong>
                                <?php echo htmlspecialchars($no_resi); ?>
                            </p>

                            <hr>

                            <h5><strong>DAFTAR BARANG</strong></h5>

                            <table class="table table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Nama Produk</th>
                                        <th style="width: 150px;">Jumlah</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $no = 1;

                                    if (!empty($items)) :
                                        foreach ($items as $item) :

                                            $nama_produk = isset($item['nama_produk'])
                                                ? $item['nama_produk'] : '-';

                                            $jumlah = isset($item['jumlah'])
                                                ? (int)$item['jumlah'] : 0;
                                    ?>

                                    <tr>
                                        <td><?php echo $no++; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($nama_produk); ?>
                                        </td>

                                        <td>
                                            <?php echo $jumlah; ?>
                                        </td>
                                    </tr>

                                    <?php
                                        endforeach;
                                    else :
                                    ?>

                                    <tr>
                                        <td colspan="3" class="text-center">
                                            Tidak ada barang dalam pesanan.
                                        </td>
                                    </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                            <hr>

                            <div class="row mt-5">

                                <div class="col-6 text-center">
                                    <p><strong>Penerima</strong></p>
                                    <br><br><br>
                                    <p>(........................)</p>
                                </div>

                                <div class="col-6 text-center">
                                    <p><strong>Pengirim</strong></p>
                                    <br><br><br>
                                    <p>(........................)</p>
                                </div>

                            </div>

                            <div class="mt-4">

                                <a href="<?php echo base_url('admin/pesanan'); ?>"
                                   class="btn btn-secondary">
                                    Kembali
                                </a>

                                <button onclick="window.print()"
                                        type="button"
                                        class="btn btn-success">
                                    Cetak Surat Jalan
                                </button>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<style>
@media print {

    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header,
    .btn,
    .breadcrumb {
        display: none !important;
    }

    .content-wrapper {
        margin-left: 0 !important;
        min-height: 0 !important;
        background: white !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    body {
        background: white !important;
    }
}
</style>
