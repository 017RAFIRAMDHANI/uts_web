<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Form Tambah</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Isi data kategori baru untuk kebutuhan pengelolaan produk.</p>
            </div>
            <a class="btn btn-light" href="/kategori">← Kembali</a>
        </div>

        <div class="form-panel">
            <form method="POST" action="/kategori/tambah">
                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Elektronik" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi kategori"></textarea>
                </div>
                <div class="actions">
                    <button class="btn" type="submit">Simpan</button>
                    <a class="btn btn-secondary" href="/kategori">Batal</a>
                </div>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
