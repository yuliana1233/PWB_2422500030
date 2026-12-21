
<?php
$pesanan_id = isset($pesanan['id_pesanan'])
    ? $pesanan['id_pesanan']
    : '';

$tanggal_pesanan = isset($pesanan['tanggal_pesanan'])
    ? $pesanan['tanggal_pesanan']
    : '-';

$nama_pelanggan = isset($pesanan['nama_pelanggan'])
    ? $pesanan['nama_pelanggan']
    : '-';

$alamat = isset($pesanan['alamat'])
    ? $pesanan['alamat']
    : '-';

$kota = isset($pesanan['kota'])
    ? $pesanan['kota']
    : '';

$tanggal_kirim = isset($pengiriman['tanggal_kirim'])
    ? $pengiriman['tanggal_kirim']
    : '-';

$ekspedisi = isset($pengiriman['ekspedisi'])
    ? $pengiriman['ekspedisi']
    : '-';

$no_resi = isset($pengiriman['no_resi'])
    ? $pengiriman['no_resi']
    : '-';
?>

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <b>Data Kirim</b>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('admin/pesanan') ?>">
                                Pesanan
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Data Kirim
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">

                    <div class="card card-primary card-outline">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-shipping-fast"></i>
                                Informasi Pengiriman
                            </h3>
                        </div>

                        <div class="card-body">

                            <!-- Informasi Pesanan -->
                            <h5 class="mb-3">
                                <b>Informasi Pesanan</b>
                            </h5>

                            <table class="table table-bordered">
                                <tr>
                                    <th width="25%">Tanggal Pesanan</th>
                                    <td>
                                        <?= htmlspecialchars($tanggal_pesanan, ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Nama Pelanggan</th>
                                    <td>
                                        <?= htmlspecialchars($nama_pelanggan, ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>
                                        <?= htmlspecialchars($alamat . ', ' . $kota, ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                </tr>
                            </table>

                            <hr>

                            <!-- Informasi Pengiriman -->
                            <h5 class="mb-3">
                                <b>Informasi Data Kirim</b>
                            </h5>

                            <?php if (!empty($pengiriman)) : ?>

                                <table class="table table-bordered">
                                    <tr>
                                        <th width="25%">Tanggal Kirim</th>
                                        <td>
                                            <?= htmlspecialchars($tanggal_kirim, ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Ekspedisi</th>
                                        <td>
                                            <?= htmlspecialchars($ekspedisi, ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Nomor Resi</th>
                                        <td>
                                            <?= htmlspecialchars($no_resi, ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                    </tr>
                                </table>

                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i>
                                    Data pengiriman sudah tersedia.
                                </div>

                            <?php else : ?>

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    Belum ada data pengiriman untuk pesanan ini.
                                </div>

                            <?php endif; ?>

                        </div>

                        <!-- Footer -->
                        <div class="card-footer">

                            <a href="<?= base_url('admin/pesanan') ?>"
                               class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Kembali
                            </a>

                            <?php if ($pesanan_id != '') : ?>

                                <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan_id) ?>"
                                   class="btn btn-primary">
                                    <i class="fas fa-edit"></i>
                                    <?= !empty($pengiriman) ? 'Ubah Pengiriman' : 'Input Pengiriman' ?>
                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
