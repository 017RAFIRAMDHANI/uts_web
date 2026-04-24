<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Transaksi</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Kelola transaksi pembelian atau penjualan produk.</p>
            </div>
            <a class="btn" href="/transaksi/tambah">+ Tambah Transaksi</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value"><?= count($model['items']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Relasi</div>
                <div class="small-note">Transaksi mengambil harga dari produk yang dipilih.</div>
            </div>
        </div>
    </section>

    <section class="card table-card">
        <div class="toolbar">
            <p class="muted">Transaksi mengambil data produk melalui relasi foreign key.</p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr><td colspan="10" class="table-empty">Belum ada data transaksi.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><span class="value-pill"><?= e($item['kode_transaksi']) ?></span></td>
                            <td><?= e($item['tanggal']) ?></td>
                            <td><strong><?= e($item['nama_produk']) ?></strong></td>
                            <td><?= e($item['nama_kategori']) ?></td>
                            <td><?= e($item['nama_supplier']) ?></td>
                            <td class="text-right"><span class="value-pill warning"><?= e($item['jumlah']) ?> item</span></td>
                            <td class="text-right">Rp <?= number_format((float) $item['harga_satuan'], 0, ',', '.') ?></td>
                            <td class="text-right"><strong>Rp <?= number_format((float) $item['total_harga'], 0, ',', '.') ?></strong></td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="/transaksi/edit?id=<?= e($item['id']) ?>">Edit</a>
                                <form class="inline-form" method="POST" action="/transaksi/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus transaksi ini?')">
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
