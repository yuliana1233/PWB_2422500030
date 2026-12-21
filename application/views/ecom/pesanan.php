
<style>
.product-img {
    width: 70px;
    height: 70px;
    object-fit: contain;
    border: 1px solid #eee;
    border-radius: 6px;
    padding: 4px;
    background: #fff;
}

.product-placeholder {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f1f1;
    color: #777;
    border-radius: 6px;
    margin-right: 12px;
}
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Data Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (empty($pesanan)): ?>

        <div class="alert alert-light border text-center py-5">
            <h5>Pesanan masih kosong</h5>
            <p class="text-muted">Kamu belum memiliki pesanan apa pun.</p>
            <a href="<?= base_url() ?>" class="btn btn-primary">
                Lihat Produk
            </a>
        </div>

    <?php else: ?>

        <?php foreach ($pesanan as $order): ?>

            <div class="card mb-4">

                <div class="card-header bg-white d-flex justify-content-between">
                    <strong>
                        Pesanan #<?= htmlspecialchars($order['id_pesanan']) ?>
                    </strong>

                    <small class="text-muted">
                        Tanggal:
                        <?= !empty($order['tanggal_pesanan'])
                            ? date('d-m-Y H:i', strtotime($order['tanggal_pesanan']))
                            : '-' ?>
                    </small>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">

                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($order['produk'])): ?>

                                    <?php foreach ($order['produk'] as $item): ?>

                                        <?php
                                        $harga = isset($item['harga']) ? $item['harga'] : 0;
                                        $jumlah = isset($item['jumlah']) ? $item['jumlah'] : 0;
                                        $nama = isset($item['nama_produk']) ? $item['nama_produk'] : 'Produk';
                                        $gambar = isset($item['gambar']) ? $item['gambar'] : '';
                                        ?>

                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <?php if (!empty($gambar)): ?>

                                                        <img
                                                            src="<?= htmlspecialchars($gambar) ?>"
                                                            alt="<?= htmlspecialchars($nama) ?>"
                                                            class="product-img me-3"
                                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                                        <div class="product-placeholder me-3" style="display:none;">
                                                            Tidak ada gambar
                                                        </div>

                                                    <?php else: ?>

                                                        <div class="product-placeholder me-3">
                                                            Tidak ada gambar
                                                        </div>

                                                    <?php endif; ?>

                                                    <strong>
                                                        <?= htmlspecialchars($nama) ?>
                                                    </strong>

                                                </div>
                                            </td>

                                            <td>
                                                Rp <?= number_format($harga, 0, ',', '.') ?>
                                            </td>

                                            <td>
                                                <?= $jumlah ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($harga * $jumlah, 0, ',', '.') ?>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            Tidak ada detail produk.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>
                        </table>

                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                        <strong>Total Pesanan:</strong>
                        <strong>
                            Rp <?= number_format(
                                isset($order['total_pesanan']) ? $order['total_pesanan'] : 0,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <?php
                        $status = isset($order['status_pembayaran'])
                            ? $order['status_pembayaran']
                            : '';
                        ?>

                        <?php if ($status === 'Bayar'): ?>

                            <button class="btn btn-secondary btn-sm" disabled>
                                Sudah Bayar
                            </button>

                        <?php else: ?>

                            <a
                                href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>"
                                class="btn btn-success btn-sm">
                                Bayar Pesanan #<?= htmlspecialchars($order['id_pesanan']) ?>
                            </a>

                        <?php endif; ?>
                    </div>

                </div>

                <div class="card-footer bg-white">

                    <?php if ($status === 'Bayar'): ?>

                        <?php if (!empty($order['pengiriman'])): ?>

                            <small class="text-muted">Informasi Pengiriman:</small><br>

                            <span class="badge bg-info">
                                <?= htmlspecialchars(
                                    isset($order['pengiriman']['ekspedisi'])
                                    ? $order['pengiriman']['ekspedisi'] : '-'
                                ) ?>
                                -
                                <?= htmlspecialchars(
                                    isset($order['pengiriman']['no_resi'])
                                    ? $order['pengiriman']['no_resi'] : '-'
                                ) ?>
                            </span>

                            <small class="text-muted">
                                Tanggal kirim:
                                <?= htmlspecialchars(
                                    isset($order['pengiriman']['tanggal_kirim'])
                                    ? $order['pengiriman']['tanggal_kirim'] : '-'
                                ) ?>
                            </small>

                        <?php else: ?>

                            <small class="text-muted">
                                Sudah dibayar, menunggu pengiriman.
                            </small>

                        <?php endif; ?>

                    <?php else: ?>

                        <small class="text-muted">
                            Informasi pengiriman muncul setelah pembayaran.
                        </small>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>
</div>
