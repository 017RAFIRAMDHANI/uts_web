<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Form Edit</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Perbarui data produk, kategori, supplier, harga, dan stok.</p>
            </div>
            <a class="btn btn-light" href="/produk">← Kembali</a>
        </div>

        <div class="form-panel">
            <form method="POST" action="/produk/edit?id=<?= e($model['item']['id']) ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="kode_produk">Kode Produk</label>
                        <input type="text" id="kode_produk" name="kode_produk" value="<?= e($model['item']['kode_produk']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_produk">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" value="<?= e($model['item']['nama_produk']) ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required>
                            <?php foreach ($model['kategori'] as $kategori): ?>
                                <option value="<?= e($kategori['id']) ?>" <?= selected($kategori['id'], $model['item']['kategori_id']) ?>><?= e($kategori['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="supplier_id">Supplier</label>
                        <select id="supplier_id" name="supplier_id" required>
                            <?php foreach ($model['supplier'] as $supplier): ?>
                                <option value="<?= e($supplier['id']) ?>" <?= selected($supplier['id'], $model['item']['supplier_id']) ?>><?= e($supplier['nama_supplier']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" name="harga" min="0" value="<?= e((int) $model['item']['harga']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" min="0" value="<?= e($model['item']['stok']) ?>" required>
                    </div>
                </div>
                <div class="actions">
                    <button class="btn" type="submit">Update</button>
                    <a class="btn btn-secondary" href="/produk">Batal</a>
                </div>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
