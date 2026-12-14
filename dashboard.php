<?php
require_once __DIR__ . '/koneksi.php';
wajibLogin();
$conn = koneksi();

$total = (int) $conn->query('SELECT COUNT(*) AS total FROM peminjaman')->fetch_assoc()['total'];
$hariIni = (int) $conn->query('SELECT COUNT(*) AS total FROM peminjaman WHERE tanggal_pinjam = CURDATE()')->fetch_assoc()['total'];
$kategori = (int) $conn->query('SELECT COUNT(DISTINCT kategori) AS total FROM peminjaman')->fetch_assoc()['total'];
$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIM-LAB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="app-page dashboard-page">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <main class="container page-wrap">
        <section class="page-heading">
            <div>
                <span class="eyebrow">OVERVIEW LABORATORIUM</span>
                <h1>Dashboard</h1>
                <p><?= e(namaLaboratorium()) ?>. Halo, <?= e($_SESSION['nama']) ?>!</p>
            </div>
            <a class="btn primary" href="tambah.php">＋ Catat peminjaman</a>
        </section>

        <section class="stats-grid" aria-label="Ringkasan data">
            <article class="card stat-card"><span class="stat-label">Total
                    peminjaman</span><strong><?= $total ?></strong><span class="status-badge">Semua data</span>
            </article>
            <article class="card stat-card"><span class="stat-label">Peminjaman hari
                    ini</span><strong><?= $hariIni ?></strong><span class="status-badge">Hari ini</span></article>
            <article class="card stat-card"><span class="stat-label">Kategori
                    tercatat</span><strong><?= $kategori ?></strong><span class="status-badge">Inventaris</span>
            </article>
        </section>

        <section class="content-grid">
            <article class="card schedule-card">
                <div class="section-title">
                    <div><span class="eyebrow">JADWAL OPERASIONAL</span>
                        <h2>Jadwal piket asisten</h2>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="schedule-table">
                        <thead>
                            <tr>
                                <th rowspan="2">Hari</th>
                                <th colspan="2">Sesi</th>
                                <th rowspan="2">Penanggung Jawab</th>
                            </tr>
                            <tr>
                                <th>Pagi</th>
                                <th>Siang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Senin – Rabu</td>
                                <td>08:00 – 11:30 WIB</td>
                                <td>13:00 – 16:00 WIB</td>
                                <td>Asisten Divisi Jaringan</td>
                            </tr>
                            <tr>
                                <td>Kamis – Jumat</td>
                                <td>08:00 – 11:00 WIB</td>
                                <td>13:30 – 16:00 WIB</td>
                                <td>Asisten Divisi Pemrograman</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4">Catatan: Peminjaman di luar jam operasional wajib mendapat izin Kepala
                                    Lab.</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </article>
            <aside class="card info-card" id="tata-tertib">
                <span class="eyebrow">PANDUAN SINGKAT</span>
                <h2>Tata tertib peminjaman</h2>
                <ol>
                    <li>Pastikan alat tersedia sebelum mengajukan peminjaman.</li>
                    <li>Isi kode alat dan jumlah sesuai kebutuhan.</li>
                    <li>Periksa kondisi serta kelengkapan alat.</li>
                    <li>Kembalikan alat sesuai waktu yang disepakati.</li>
                </ol>
                <div class="category-list">
                    <strong>Kategori alat</strong>
                    <ul><?php foreach ($kategori_alat as $item): ?>
                            <li><?= e($item) ?></li><?php endforeach; ?>
                    </ul>
                </div>
                <a href="#tata-tertib">Lihat tata tertib</a> · <a href="https://www.unila.ac.id" target="_blank"
                    rel="noopener">Situs Unila</a>
            </aside>
        </section>
        <section class="card note-card">
            <h2>Mulai dari pencatatan yang rapi</h2>
            <p>Gunakan menu Data Peminjaman untuk melihat dan mencari data, atau Tambah Data untuk mencatat inventaris
                yang dipinjam.</p>
            <a class="btn secondary" href="index.php">Buka data peminjaman</a>
        </section>
    </main>
    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> SIM-LAB • Sistem Peminjaman Inventaris Lab</p>
    </footer>
    <script src="assets/app.js" defer></script>
</body>

</html>
