<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Form Tambah</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Pilih produk, lalu sistem akan mengambil harga satuan dari produk tersebut dan menghitung total otomatis.</p>
            </div>
            <a class="btn btn-light" href="/transaksi">← Kembali</a>
        </div>

        <div class="form-panel">
            <form method="POST" action="/transaksi/tambah">
                <div class="form-row">
                    <div class="form-group">
                        <label for="kode_transaksi">Kode Transaksi</label>
                        <input type="text" id="kode_transaksi" name="kode_transaksi" placeholder="Contoh: TRX-004" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="produk_id">Produk</label>
                    <select id="produk_id" name="produk_id" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($model['produk'] as $produk): ?>
                            <option value="<?= e($produk['id']) ?>">
                                <?= e($produk['kode_produk']) ?> - <?= e($produk['nama_produk']) ?> | Rp <?= number_format((float) $produk['harga'], 0, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" placeholder="Contoh: 2" required>
                </div>
                <div class="actions">
                    <button class="btn" type="submit">Simpan</button>
                    <a class="btn btn-secondary" href="/transaksi">Batal</a>
                </div>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
