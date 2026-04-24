<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Master Data</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Produk terhubung dengan kategori dan supplier.</p>
            </div>
            <a class="btn" href="/produk/tambah">+ Tambah Produk</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value"><?= count($model['items']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Relasi</div>
                <div class="small-note">Produk memakai foreign key kategori dan supplier.</div>
            </div>
        </div>
    </section>

    <section class="card table-card">
        <div class="toolbar">
            <p class="muted">Produk menampilkan relasi dari tabel <b>kategori</b> dan <b>supplier</b>.</p>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr><td colspan="8" class="table-empty">Belum ada data produk.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><span class="value-pill"><?= e($item['kode_produk']) ?></span></td>
                            <td><strong><?= e($item['nama_produk']) ?></strong></td>
                            <td><?= e($item['nama_kategori']) ?></td>
                            <td><?= e($item['nama_supplier']) ?></td>
                            <td class="text-right">Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                            <td class="text-right"><span class="value-pill success"><?= e($item['stok']) ?> pcs</span></td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="/produk/edit?id=<?= e($item['id']) ?>">Edit</a>
                                <form class="inline-form" method="POST" action="/produk/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus produk ini?')">
                                    <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
