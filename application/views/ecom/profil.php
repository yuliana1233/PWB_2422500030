<div class="container mb-5 mt-4">
    <h2 class="mb-4">Profil Saya</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-white">
            <strong>Informasi Akun</strong>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-sm-3 text-muted">Nama Lengkap</div>
                <div class="col-sm-9"><strong><?= htmlspecialchars($user['nama_pelanggan'] ?? '-') ?></strong></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-3 text-muted">Email</div>
                <div class="col-sm-9"><?= htmlspecialchars($user['email'] ?? '-') ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-3 text-muted">No. Telepon</div>
                <div class="col-sm-9"><?= htmlspecialchars($user['telp_pelanggan'] ?? '-') ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-3 text-muted">Alamat</div>
                <div class="col-sm-9"><?= htmlspecialchars($user['alamat'] ?? '-') ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-3 text-muted">Kota / Provinsi</div>
                <div class="col-sm-9">
                    <?= htmlspecialchars($user['kota'] ?? '-') ?>,
                    <?= htmlspecialchars($user['provinsi'] ?? '-') ?>
                    (<?= htmlspecialchars($user['kode_pos'] ?? '-') ?>)
                </div>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between">
            <a href="<?= base_url('pesanan') ?>" class="btn btn-outline-primary btn-sm">Lihat Pesanan Saya</a>
            <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</div>