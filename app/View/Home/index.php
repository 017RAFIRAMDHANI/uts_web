<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="hero-card">
    <div class="hero-content">
        <span class="hero-badge">Dashboard Inventory</span>
        <h1 class="hero-title"><?= e($model['content']) ?></h1>
        <p class="hero-description"><?= e($model['description']) ?></p>
    </div>
</section>

<section class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon">▦</div>
        <p class="stat-label">Total Modul</p>
        <p class="stat-value">4</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⇄</div>
        <p class="stat-label">Relasi Utama</p>
        <p class="stat-value">3</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon">DB</div>
        <p class="stat-label">Database</p>
        <p class="stat-value">MySQL</p>
    </div>
    <div class="stat-card">
        <div class="stat-icon">MVC</div>
        <p class="stat-label">Arsitektur</p>
        <p class="stat-value">MVC</p>
    </div>
</section>

<section class="menu-grid">
    <?php $icons = ['Kategori' => '▦', 'Produk' => '▣', 'Supplier' => '◉', 'Transaksi' => '⇄']; ?>
    <?php foreach ($model['menus'] as $menu): ?>
        <a class="menu-card" href="<?= e($menu['url']) ?>">
            <div class="menu-card-icon"><?= e($icons[$menu['title']] ?? '•') ?></div>
            <h3><?= e($menu['title']) ?></h3>
            <p><?= e($menu['description']) ?></p>
            <span class="card-link">Buka halaman →</span>
        </a>
    <?php endforeach; ?>
</section>

<section class="panel">
    <div class="panel-header">
        <div class="panel-title-group">
            <span class="badge">Skema Database</span>
            <h2>Relasi Antar Modul</h2>
            <p class="muted">Alur data dibuat sederhana agar mudah dipahami dan dikembangkan.</p>
        </div>
    </div>
    <div class="panel-body">
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon">1</div>
                <p class="stat-label">Kategori</p>
                <p class="muted">Satu kategori dapat digunakan oleh banyak produk.</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">2</div>
                <p class="stat-label">Supplier</p>
                <p class="muted">Satu supplier dapat memasok banyak produk.</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">3</div>
                <p class="stat-label">Produk</p>
                <p class="muted">Produk menjadi data utama yang dipilih saat transaksi.</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">4</div>
                <p class="stat-label">Transaksi</p>
                <p class="muted">Total dihitung dari harga produk dikalikan jumlah.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
