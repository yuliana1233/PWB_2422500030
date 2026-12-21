
<style>
@media print {
    .main-sidebar,
    .main-header,
    .main-footer,
    .breadcrumb,
    .no-print {
        display: none !important;
    }

    .content-wrapper {
        margin-left: 0 !important;
        background-color: #ffffff !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">

                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <b>Laporan Penjualan</b>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('admin/dashboard') ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item active">Laporan</li>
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

                            <form method="post" class="mb-4 no-print">
                                <div class="row align-items-end">

                                    <div class="col-md-4 mb-2 mb-md-0">
                                        <label for="tgl_mulai" class="small font-weight-bold text-muted">
                                            Tanggal Mulai
                                        </label>

                                        <input
                                            type="date"
                                            id="tgl_mulai"
                                            class="form-control"
                                            name="tgl_mulai"
                                            value="<?= htmlspecialchars(isset($tgl_mulai) ? $tgl_mulai : '') ?>">
                                    </div>

                                    <div class="col-md-4 mb-2 mb-md-0">
                                        <label for="tgl_akhir" class="small font-weight-bold text-muted">
                                            Tanggal Akhir
                                        </label>

                                        <input
                                            type="date"
                                            id="tgl_akhir"
                                            class="form-control"
                                            name="tgl_akhir"
                                            value="<?= htmlspecialchars(isset($tgl_akhir) ? $tgl_akhir : '') ?>">
                                    </div>

                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-primary mr-2">
                                            <i class="fas fa-search mr-1"></i> Tampil
                                        </button>

                                        <button onclick="window.print()" type="button" class="btn btn-success">
                                            <i class="fas fa-print mr-1"></i> Cetak
                                        </button>
                                    </div>

                                </div>
                            </form>

                            <?php if (!empty($tgl_mulai) || !empty($tgl_akhir)): ?>

                                <div class="mb-3 text-muted small">
                                    Periode:

                                    <strong>
                                        <?= !empty($tgl_mulai) ? date('d-m-Y', strtotime($tgl_mulai)) : 'Awal' ?>
                                    </strong>

                                    s/d

                                    <strong>
                                        <?= !empty($tgl_akhir) ? date('d-m-Y', strtotime($tgl_akhir)) : 'Sekarang' ?>
                                    </strong>
                                </div>

                            <?php endif; ?>

                            <div class="table-responsive">

                                <table class="table table-bordered table-hover mb-0">

                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-center" style="width: 60px;">No</th>
                                            <th style="width: 180px;">Tanggal</th>
                                            <th>Nama</th>
                                            <th class="text-right" style="width: 200px;">
                                                Total Pesanan
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php if (empty($list_laporan)): ?>

                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.
                                                </td>
                                            </tr>

                                        <?php else: ?>

                                            <?php
                                            $no = 1;
                                            $total = 0;

                                            foreach ($list_laporan as $laporan):

                                                $nominal = (int) (
                                                    isset($laporan['total_pesanan'])
                                                    ? $laporan['total_pesanan']
                                                    : 0
                                                );

                                                $total += $nominal;

                                                $tgl_formatted = !empty($laporan['tanggal_pesanan'])
                                                    ? date('d-m-Y H:i', strtotime($laporan['tanggal_pesanan']))
                                                    : '-';
                                            ?>

                                                <tr>
                                                    <td class="text-center">
                                                        <?= $no ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($tgl_formatted) ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars(
                                                            isset($laporan['nama_pelanggan'])
                                                            ? $laporan['nama_pelanggan']
                                                            : '-'
                                                        ) ?>
                                                    </td>

                                                    <td class="text-right">
                                                        Rp. <?= number_format($nominal, 0, ',', '.') ?>
                                                    </td>
                                                </tr>

                                            <?php
                                                $no++;
                                            endforeach;
                                            ?>

                                            <tr class="bg-light">
                                                <td colspan="3" class="text-right">
                                                    <strong>Grand Total</strong>
                                                </td>

                                                <td class="text-right">
                                                    <strong>
                                                        Rp. <?= number_format($total, 0, ',', '.') ?>
                                                    </strong>
                                                </td>
                                            </tr>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
