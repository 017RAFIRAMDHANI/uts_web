<?php
if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('selected')) {
    function selected($value, $expected): string
    {
        return (string) $value === (string) $expected ? 'selected' : '';
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    }
}

if (!function_exists('is_active')) {
    function is_active(string $path): string
    {
        $current = current_path();

        if ($path === '/') {
            return $current === '/' ? 'active' : '';
        }

        return strpos($current, $path) === 0 ? 'active' : '';
    }
}

if (!function_exists('rupiah')) {
    function rupiah($value): string
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}

$pageTitle = $model['heading'] ?? $model['title'] ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($model['title'] ?? 'Aplikasi MVC Database') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">MVC</div>
            <div>
                <h1 class="brand-title">Inventory App</h1>
                <p class="brand-subtitle">PHP MVC + MySQL</p>
            </div>
        </div>

        <div class="sidebar-section-title">Menu Utama</div>
        <nav class="sidebar-menu">
            <a class="sidebar-link <?= is_active('/') ?>" href="/">
                <span class="sidebar-icon">⌂</span>
                <span>Dashboard</span>
            </a>
            <a class="sidebar-link <?= is_active('/kategori') ?>" href="/kategori">
                <span class="sidebar-icon">▦</span>
                <span>Kategori</span>
            </a>
            <a class="sidebar-link <?= is_active('/produk') ?>" href="/produk">
                <span class="sidebar-icon">▣</span>
                <span>Produk</span>
            </a>
            <a class="sidebar-link <?= is_active('/supplier') ?>" href="/supplier">
                <span class="sidebar-icon">◉</span>
                <span>Supplier</span>
            </a>
            <a class="sidebar-link <?= is_active('/transaksi') ?>" href="/transaksi">
                <span class="sidebar-icon">⇄</span>
                <span>Transaksi</span>
            </a>
        </nav>

        <div class="sidebar-note">
            <strong>Relasi Database</strong>
            <p>Kategori dan supplier terhubung ke produk. Produk digunakan pada transaksi untuk menghitung total.</p>
        </div>
    </aside>

    <div class="sidebar-backdrop" data-sidebar-backdrop></div>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" type="button" aria-label="Buka menu" data-sidebar-toggle>☰</button>
                <div>
                    <p class="page-kicker">Admin Panel</p>
                    <h2 class="page-title"><?= e($pageTitle) ?></h2>
                </div>
            </div>
            <div class="topbar-pill">Backend tetap sama • Frontend baru</div>
        </header>

        <main class="content">
            <?php if (!empty($_SESSION['flash_success']) || !empty($_SESSION['flash_error'])): ?>
                <div class="page-alerts">
                    <?php if (!empty($_SESSION['flash_success'])): ?>
                        <div class="alert alert-success">✓ <?= e($_SESSION['flash_success']) ?></div>
                        <?php unset($_SESSION['flash_success']); ?>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-error">! <?= e($_SESSION['flash_error']) ?></div>
                        <?php unset($_SESSION['flash_error']); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
