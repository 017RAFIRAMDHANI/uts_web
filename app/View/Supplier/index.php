<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Master Data</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Kelola pemasok barang yang akan dipakai oleh produk.</p>
            </div>
            <a class="btn" href="/supplier/tambah">+ Tambah Supplier</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Supplier</div>
                <div class="stat-value"><?= count($model['items']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Relasi</div>
                <div class="small-note">Supplier dapat dipakai oleh banyak produk.</div>
            </div>
        </div>
    </section>

    <section class="card table-card">
        <div class="toolbar">
            <p class="muted">Data supplier tersimpan di tabel <b>supplier</b> dan berelasi dengan tabel <b>produk</b>.</p>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th class="text-right">Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr><td colspan="7" class="table-empty">Belum ada data supplier.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><span class="value-pill"><?= e($item['kode_supplier']) ?></span></td>
                            <td><strong><?= e($item['nama_supplier']) ?></strong></td>
                            <td><?= e($item['telepon']) ?></td>
                            <td><?= e($item['alamat']) ?></td>
                            <td class="text-right"><span class="value-pill"><?= e($item['jumlah_produk'] ?? 0) ?> produk</span></td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="/supplier/edit?id=<?= e($item['id']) ?>">Edit</a>
                                <form class="inline-form" method="POST" action="/supplier/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus supplier ini?')">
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
