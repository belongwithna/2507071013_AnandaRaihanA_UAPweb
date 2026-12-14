<?php
$activePage = $activePage ?? '';
?>
<button class="sidebar-overlay" type="button" aria-label="Tutup navigasi" tabindex="-1"></button>
<aside class="app-sidebar" id="app-sidebar" aria-label="Navigasi utama">
    <a class="brand" href="dashboard.php"><img src="assets/logo-lab.svg" alt="" width="42" height="42"><span>SIM-LAB</span></a>
    <span class="sidebar-caption">MENU UTAMA</span>
    <nav class="sidebar-nav">
        <a class="sidebar-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>><span class="menu-icon" aria-hidden="true">&#8962;</span>Dashboard</a>
        <a class="sidebar-link <?= $activePage === 'data' ? 'active' : '' ?>" href="index.php" <?= $activePage === 'data' ? 'aria-current="page"' : '' ?>><span class="menu-icon" aria-hidden="true">&#9638;</span>Data Peminjaman</a>
        <a class="sidebar-link <?= $activePage === 'tambah' ? 'active' : '' ?>" href="tambah.php" <?= $activePage === 'tambah' ? 'aria-current="page"' : '' ?>><span class="menu-icon" aria-hidden="true">&#43;</span>Tambah Data</a>
    </nav>
    <div class="sidebar-account"><span class="account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($_SESSION['nama'], 0, 1))) ?></span><span class="account-name"><?= e($_SESSION['nama']) ?></span></div>
    <a class="sidebar-link sidebar-logout" href="logout.php"><span class="menu-icon" aria-hidden="true">&#10162;</span>Keluar</a>
</aside>
<div class="mobile-bar"><a class="brand" href="dashboard.php"><img src="assets/logo-lab.svg" alt="" width="36" height="36"><span>SIM-LAB</span></a><button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="app-sidebar"><span></span><span></span><span></span></button></div>
