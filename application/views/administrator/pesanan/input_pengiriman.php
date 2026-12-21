
<?php
$tanggal_kirim = isset($pengiriman['tanggal_kirim'])
    ? $pengiriman['tanggal_kirim']
    : date('Y-m-d');

$ekspedisi = isset($pengiriman['ekspedisi'])
    ? $pengiriman['ekspedisi']
    : '';

$no_resi = isset($pengiriman['no_resi'])
    ? $pengiriman['no_resi']
    : '';

$judul = !empty($pengiriman)
    ? 'Ubah Pengiriman'
    : 'Input Pengiriman';
?>

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <b><?= $judul ?></b>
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
                            <?= $judul ?>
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
                                Form Data Pengiriman
                            </h3>
                        </div>

                        <form method="post"
                              action="<?= current_url() ?>">

                            <div class="card-body">

                                <?php if (validation_errors()) : ?>
                                    <div class="alert alert-danger">
                                        <?= validation_errors() ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($this->session->flashdata('error')) : ?>
                                    <div class="alert alert-danger">
                                        <?= $this->session->flashdata('error') ?>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group">
                                    <label for="tanggal_kirim">
                                        Tanggal Kirim
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        name="tanggal_kirim"
                                        id="tanggal_kirim"
                                        value="<?= htmlspecialchars($tanggal_kirim, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="ekspedisi">
                                        Ekspedisi
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="ekspedisi"
                                        id="ekspedisi"
                                        placeholder="Contoh: JNE, J&T, POS Indonesia"
                                        value="<?= htmlspecialchars($ekspedisi, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="no_resi">
                                        Nomor Resi
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="no_resi"
                                        id="no_resi"
                                        placeholder="Masukkan nomor resi pengiriman"
                                        value="<?= htmlspecialchars($no_resi, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                            </div>

                            <div class="card-footer">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Simpan
                                </button>

                                <a href="<?= base_url('admin/pesanan') ?>"
                                   class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i>
                                    Kembali
                                </a>

                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
