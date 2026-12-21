
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama_pelanggan = isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-';
$tanggal = isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-';
$alamat = isset($pesanan['alamat']) ? $pesanan['alamat'] : '-';
$kota = isset($pesanan['kota']) ? $pesanan['kota'] : '';
$status = isset($pembayaran['status']) ? $pembayaran['status'] : 'Menunggu Pembayaran';
$total_pesanan = isset($pesanan['total_pesanan']) ? $pesanan['total_pesanan'] : 0;
?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        Cetak Struk Pesanan
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin'); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Cetak Struk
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

                            <h4 class="text-center mb-4">
                                <strong>STRUK PESANAN</strong>
                            </h4>

                            <hr>

                            <p>
                                <strong>Nama Pelanggan:</strong>
                                <?php echo htmlspecialchars($nama_pelanggan); ?>
                            </p>

                            <p>
                                <strong>Tanggal:</strong>
                                <?php echo htmlspecialchars($tanggal); ?>
                            </p>

                            <p>
                                <strong>Alamat:</strong>
                                <?php echo htmlspecialchars($alamat . ', ' . $kota); ?>
                            </p>

                            <p>
                                <strong>Status Pembayaran:</strong>

                                <?php if ($status == 'Bayar') : ?>
                                    <span class="badge badge-success">Bayar</span>
                                <?php else : ?>
                                    <span class="badge badge-warning">
                                        Menunggu Pembayaran
                                    </span>
                                <?php endif; ?>

                            </p>

                            <hr>

                            <table class="table table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $no = 1;
                                    $hitung = 0;

                                    if (!empty($items)) :
                                        foreach ($items as $item) :

                                            $harga = isset($item['harga']) ? (int)$item['harga'] : 0;
                                            $jumlah = isset($item['jumlah']) ? (int)$item['jumlah'] : 0;
                                            $nama_produk = isset($item['nama_produk']) ? $item['nama_produk'] : '-';

                                            $sub = $harga * $jumlah;
                                            $hitung += $sub;
                                    ?>

                                    <tr>
                                        <td><?php echo $no++; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($nama_produk); ?>
                                        </td>

                                        <td>
                                            Rp. <?php echo number_format($harga, 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?php echo $jumlah; ?>
                                        </td>

                                        <td>
                                            Rp. <?php echo number_format($sub, 0, ',', '.'); ?>
                                        </td>
                                    </tr>

                                    <?php
                                        endforeach;
                                    else :
                                    ?>

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tidak ada detail produk.
                                        </td>
                                    </tr>

                                    <?php endif; ?>

                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-right">
                                            <strong>Total Pesanan</strong>
                                        </td>

                                        <td>
                                            <strong>
                                                Rp.
                                                <?php
                                                $total = ($total_pesanan > 0)
                                                    ? $total_pesanan
                                                    : $hitung;

                                                echo number_format($total, 0, ',', '.');
                                                ?>
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>

                            </table>

                            <hr>

                            <div class="text-center">
                                <p>Terima kasih telah berbelanja.</p>
                            </div>

                            <div class="mt-3">

                                <a href="<?php echo base_url('admin/pesanan'); ?>"
                                   class="btn btn-secondary">
                                    Kembali
                                </a>

                                <button onclick="window.print()"
                                        class="btn btn-success">
                                    Cetak Struk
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
