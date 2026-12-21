
<style>
.diskon {
    position: absolute;
    top: 8px;
    right: 16px;
}
</style>

<div class="container mb-3">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">

        <?php foreach ($list_produk as $key => $value): ?>

            <div class="col">
                <div class="card shadow-sm h-100">

                    <?php
                    $gambar = $gambar_model->get_by_produk_id(
                        $value['id_produk']
                    );

                    $nama_gambar = '';

                    if (!empty($gambar) && isset($gambar[0]['nama_gambar'])) {
                        $nama_gambar = $gambar[0]['nama_gambar'];
                    }
                    ?>

                    <a href="<?= base_url('produk/') . $value['id_produk'] ?>">

                        <?php if ($nama_gambar != ''): ?>

                            <img
                                src="<?= base_url('uploads/produk/') . htmlspecialchars($nama_gambar, ENT_QUOTES, 'UTF-8') ?>"
                                class="d-block w-100"
                                alt="<?= htmlspecialchars($value['pd_nama'], ENT_QUOTES, 'UTF-8') ?>"
                            >

                        <?php else: ?>

                            <div class="text-center p-5 bg-light">
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <p class="text-muted mb-0">Gambar tidak tersedia</p>
                            </div>

                        <?php endif; ?>

                    </a>

                    <div class="card-body">

                        <a href="<?= base_url('produk/') . $value['id_produk'] ?>"
                           class="text-dark text-decoration-none">

                            <h5 class="card-title">
                                <?= htmlspecialchars($value['pd_nama'], ENT_QUOTES, 'UTF-8') ?>
                            </h5>

                        </a>

                        <div class="d-flex justify-content-between align-items-center">

                            <div class="harga d-flex align-items-center"
                                 style="color:dark">

                                <small>Rp</small>

                                <h4 class="mb-0 ml-1">
                                    <?= number_format($value['harga']) ?>
                                </h4>

                            </div>

                            <small class="text-muted">
                                Stok:
                                <?= isset($value['stok']) ? htmlspecialchars($value['stok'], ENT_QUOTES, 'UTF-8') : '0' ?>
                            </small>

                        </div>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>

<div class="container mt-4 text-center">
    <a href="<?= base_url('produk') ?>"
       class="btn btn-outline-primary">
        Lihat Semua Produk
    </a>
</div>
