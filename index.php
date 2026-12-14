<?php
require_once __DIR__ . '/koneksi.php';
wajibLogin();
$conn = koneksi();

$cari = trim($_GET['cari'] ?? '');
$kategoriFilter = trim($_GET['kategori'] ?? '');
$kondisiFilter = trim($_GET['kondisi'] ?? '');

$sql = 'SELECT * FROM peminjaman WHERE 1=1';
$types = '';
$params = [];
if ($cari !== '') {
    $sql .= ' AND (kode_alat LIKE ? OR nama_alat LIKE ? OR perlengkapan LIKE ?)';
    $like = '%' . $cari . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
if ($kategoriFilter !== '') {
    $sql .= ' AND kategori = ?';
    $types .= 's';
    $params[] = $kategoriFilter;
}
if ($kondisiFilter !== '') {
    $sql .= ' AND kondisi = ?';
    $types .= 's';
    $params[] = $kondisiFilter;
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$activePage = 'data';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman SIM-LAB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="app-page">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="container page-wrap">
        <section class="page-heading">
            <div><span class="eyebrow">INVENTARIS LAB</span>
                <h1>Data peminjaman</h1>
                <p>Kelola seluruh catatan peminjaman alat laboratorium.</p>
            </div>
            <a class="btn primary" href="tambah.php">＋ Tambah peminjaman</a>
        </section>
        <section class="card">
            <form class="filter-form" method="GET" action="index.php">
                <div class="search-field"><label for="cari">Cari data</label><input id="cari" type="search" name="cari"
                        value="<?= e($cari) ?>" placeholder="Cari kode, nama alat, kelengkapan..."></div>
                <div><label for="kategori">Kategori</label><select id="kategori" name="kategori">
                        <option value="">Semua kategori</option><?php foreach ($kategori_alat as $kat): ?>
                            <option value="<?= e($kat) ?>" <?= $kategoriFilter === $kat ? 'selected' : '' ?>><?= e($kat) ?>
                            </option><?php endforeach; ?>
                    </select></div>
                <div><label for="kondisi">Kondisi</label><select id="kondisi" name="kondisi">
                        <option value="">Semua kondisi</option>
                        <option value="Baik" <?= $kondisiFilter === 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Perlu Kalibrasi" <?= $kondisiFilter === 'Perlu Kalibrasi' ? 'selected' : '' ?>>Perlu
                            Kalibrasi</option>
                    </select></div>
                <button class="btn primary" type="submit">Terapkan</button>
                <a class="btn btn-outline" href="index.php">Reset</a>
            </form>
            <div class="table-heading">
                <h2>Daftar inventaris dipinjam</h2><span class="muted"><?= $result->num_rows ?> data ditemukan</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode alat</th>
                            <th>Nama alat</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Kelengkapan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= nomorUrut() ?></td>
                                    <td><strong><?= e($row['kode_alat']) ?></strong></td>
                                    <td><?= e($row['nama_alat']) ?></td>
                                    <td><?= e($row['kategori']) ?></td>
                                    <td><?= (int) $row['jumlah'] ?></td>
                                    <td><span
                                            class="condition <?= $row['kondisi'] === 'Baik' ? 'good' : 'warning' ?>"><?= e($row['kondisi']) ?></span>
                                    </td>
                                    <td><?= e($row['perlengkapan']) ?></td>
                                    <td><?= e($row['tanggal_pinjam']) ?></td>
                                    <td><?= e(substr($row['jam_pinjam'], 0, 5)) ?></td>
                                    <td class="actions"><a class="action-link"
                                            href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a><a
                                            class="action-link danger-text" href="hapus.php?id=<?= (int) $row['id'] ?>"
                                            data-confirm="Yakin ingin menghapus data peminjaman ini?">Hapus</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="empty-state">Belum ada data yang cocok. Silakan tambah data atau
                                    ubah filter.</td>
                            </tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> SIM-LAB</p>
    </footer>
    <script src="assets/app.js" defer></script>
</body>

</html>
