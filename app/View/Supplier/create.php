<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <div class="section-header">
            <div>
                <span class="badge">Form Tambah</span>
                <h2><?= e($model['heading']) ?></h2>
                <p class="muted">Masukkan data supplier secara lengkap agar mudah dikelola.</p>
            </div>
            <a class="btn btn-light" href="/supplier">← Kembali</a>
        </div>

        <div class="form-panel">
            <form method="POST" action="/supplier/tambah">
                <div class="form-row">
                    <div class="form-group">
                        <label for="kode_supplier">Kode Supplier</label>
                        <input type="text" id="kode_supplier" name="kode_supplier" placeholder="Contoh: SUP-004" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_supplier">Nama Supplier</label>
                        <input type="text" id="nama_supplier" name="nama_supplier" placeholder="Contoh: PT Maju Bersama" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="telepon">Telepon</label>
                    <input type="text" id="telepon" name="telepon" placeholder="Contoh: 081234567890">
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" placeholder="Masukkan alamat supplier"></textarea>
                </div>
                <div class="actions">
                    <button class="btn" type="submit">Simpan</button>
                    <a class="btn btn-secondary" href="/supplier">Batal</a>
                </div>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
