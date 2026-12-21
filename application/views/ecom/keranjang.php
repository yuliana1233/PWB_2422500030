
<style>
.product-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.qty-btn {
    width: 30px;
    height: 30px;
    text-align: center;
    padding: 0;
}

.product-placeholder {
    width: 60px;
    height: 60px;
    border-radius: 6px;
    background: #f1f1f1;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<div class="container mb-3 mt-4">

    <h2 class="mb-4">Keranjang Belanja</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (empty($produk)): ?>

        <div class="alert alert-light border text-center py-5">
            <h5 class="mb-2">Keranjang kosong</h5>
            <p class="text-muted mb-4">
                Belum ada produk di keranjang belanja kamu.
            </p>

            <a href="<?= base_url() ?>" class="btn btn-primary">
                Mulai Belanja
            </a>
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($produk as $item): ?>

                        <?php
                        // Periksa gambar produk
                        $nama_gambar = '';

                        if (
                            isset($item['gambar']) &&
                            is_array($item['gambar']) &&
                            !empty($item['gambar']) &&
                            isset($item['gambar'][0]['nama_gambar'])
                        ) {
                            $nama_gambar = $item['gambar'][0]['nama_gambar'];
                        }

                        $jumlah = isset($item['jumlah'])
                            ? (int) $item['jumlah']
                            : 1;

                        $stok = isset($item['stok'])
                            ? (int) $item['stok']
                            : 0;

                        $harga = isset($item['harga'])
                            ? (int) $item['harga']
                            : 0;
                        ?>

                        <tr>

                            <!-- Produk -->
                            <td>
                                <div class="d-flex align-items-center">

                                    <?php if ($nama_gambar != ''): ?>

                                        <img
                                            src="<?= base_url('uploads/produk/') . htmlspecialchars($nama_gambar, ENT_QUOTES, 'UTF-8') ?>"
                                            alt="Gambar Produk"
                                            class="me-3 product-img"
                                        >

                                    <?php else: ?>

                                        <div class="me-3 product-placeholder">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>

                                    <?php endif; ?>

                                    <div>
                                        <strong>
                                            <?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>
                                        </strong>
                                    </div>

                                </div>
                            </td>

                            <!-- Harga -->
                            <td>
                                Rp <?= number_format($harga, 0, ',', '.') ?>
                            </td>

                            <!-- Jumlah -->
                            <td>

                                <div class="d-flex align-items-center gap-1">

                                    <!-- Tombol Kurang -->
                                    <form action="<?= base_url('keranjang/ubah') ?>"
                                          method="post">

                                        <input type="hidden"
                                               name="id_keranjang_produk"
                                               value="<?= $item['id_keranjang_produk'] ?>">

                                        <input type="hidden"
                                               name="id_produk"
                                               value="<?= $item['id_produk'] ?>">

                                        <input type="hidden"
                                               name="jumlah"
                                               value="<?= $jumlah - 1 ?>">

                                        <button type="submit"
                                                class="btn btn-outline-secondary btn-sm qty-btn"
                                                <?= ($jumlah <= 1) ? 'disabled' : '' ?>>
                                            -
                                        </button>

                                    </form>

                                    <span class="mx-1">
                                        <?= $jumlah ?>
                                    </span>

                                    <!-- Tombol Tambah -->
                                    <form action="<?= base_url('keranjang/ubah') ?>"
                                          method="post">

                                        <input type="hidden"
                                               name="id_keranjang_produk"
                                               value="<?= $item['id_keranjang_produk'] ?>">

                                        <input type="hidden"
                                               name="id_produk"
                                               value="<?= $item['id_produk'] ?>">

                                        <input type="hidden"
                                               name="jumlah"
                                               value="<?= $jumlah + 1 ?>">

                                        <button type="submit"
                                                class="btn btn-outline-secondary btn-sm qty-btn"
                                                <?= ($jumlah >= $stok) ? 'disabled' : '' ?>>
                                            +
                                        </button>

                                    </form>

                                </div>

                            </td>

                            <!-- Total Produk -->
                            <td>
                                Rp <?= number_format($harga * $jumlah, 0, ',', '.') ?>
                            </td>

                            <!-- Hapus -->
                            <td>

                                <form action="<?= base_url('keranjang/hapus') ?>"
                                      method="post"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?');">

                                    <input type="hidden"
                                           name="id_keranjang_produk"
                                           value="<?= $item['id_keranjang_produk'] ?>">

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <!-- Total Keseluruhan -->
                    <tr class="table-light">

                        <td colspan="3" class="text-end">
                            <strong>Total Keseluruhan:</strong>
                        </td>

                        <td>
                            <strong>
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </strong>
                        </td>

                        <td>

                            <form action="<?= base_url('pesanan/tambah') ?>"
                                  method="post"
                                  onsubmit="return confirm('Yakin ingin checkout?');">

                                <input type="hidden"
                                       name="keranjang_id"
                                       value="<?= $keranjang_id ?>">

                                <button type="submit"
                                        class="btn btn-success btn-sm">
                                    Checkout
                                </button>

                            </form>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>
