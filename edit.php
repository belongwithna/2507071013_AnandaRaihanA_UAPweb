<?php
require_once __DIR__ . '/koneksi.php';
wajibLogin();
$conn = koneksi();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id)
    redirect('index.php');

$stmt = $conn->prepare('SELECT * FROM peminjaman WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$data)
    redirect('index.php');

$perlengkapanTerpilih = array_filter(array_map('trim', explode(',', $data['perlengkapan'] ?? '')));
$errors = [];
$activePage = 'data';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['kode_alat', 'nama_alat', 'kategori', 'jumlah', 'kondisi', 'tanggal_pinjam', 'jam_pinjam'] as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }
    $perlengkapanTerpilih = $_POST['perlengkapan'] ?? [];
    if (in_array('', $data, true) || (int) $data['jumlah'] < 1)
        $errors[] = 'Pastikan seluruh data wajib diisi dan jumlah minimal 1.';
    if (!in_array($data['kategori'], $kategori_alat, true))
        $errors[] = 'Kategori tidak valid.';
    if (!in_array($data['kondisi'], ['Baik', 'Perlu Kalibrasi'], true))
        $errors[] = 'Kondisi alat tidak valid.';
    if (!$errors) {
        $perlengkapan = implode(', ', array_map('trim', $perlengkapanTerpilih));
        $jumlah = (int) $data['jumlah'];
        $update = $conn->prepare('UPDATE peminjaman SET kode_alat=?, nama_alat=?, kategori=?, jumlah=?, kondisi=?, perlengkapan=?, tanggal_pinjam=?, jam_pinjam=? WHERE id=?');
        $update->bind_param('sssissssi', $data['kode_alat'], $data['nama_alat'], $data['kategori'], $jumlah, $data['kondisi'], $perlengkapan, $data['tanggal_pinjam'], $data['jam_pinjam'], $id);
        if ($update->execute())
            redirect('index.php?status=edit');
        $errors[] = 'Perubahan gagal disimpan.';
        $update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="app-page">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="container page-wrap narrow">
        <section class="page-heading">
            <div><span class="eyebrow">PERBARUI DATA</span>
                <h1>Edit peminjaman</h1>
                <p>Perbarui informasi alat dengan teliti.</p>
            </div>
        </section>
        <section class="card form-card">
            <?php foreach ($errors as $error): ?>
                <div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
            <form method="POST" action="edit.php?id=<?= $id ?>">
                <fieldset>
                    <legend>Informasi alat yang dipinjam</legend>
                    <label for="kode_alat">Kode alat</label>
                    <input id="kode_alat" type="text" name="kode_alat" list="kode-list" maxlength="20"
                        value="<?= e($data['kode_alat']) ?>" placeholder="Contoh: LAB-PRJ-01" required>
                    <datalist id="kode-list">
                        <option value="LAB-PRJ-01">
                        <option value="LAB-RTR-02">
                        <option value="LAB-LAN-03">
                        <option value="LAB-MUL-04">
                    </datalist>

                    <label for="nama_alat">Nama alat</label>
                    <input id="nama_alat" type="text" name="nama_alat" maxlength="100"
                        value="<?= e($data['nama_alat']) ?>" placeholder="Nama perangkat" required>

                    <label for="kategori">Kategori perangkat</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">Pilih kategori</option>
                        <?php foreach ($kategori_alat as $kat): ?>
                            <option value="<?= e($kat) ?>" <?= $data['kategori'] === $kat ? 'selected' : '' ?>><?= e($kat) ?>
                            </option><?php endforeach; ?>
                    </select>

                    <label for="jumlah">Jumlah unit</label>
                    <input id="jumlah" type="number" name="jumlah" min="1" max="999"
                        value="<?= e((string) $data['jumlah']) ?>" required>

                    <span class="form-label">Kondisi alat</span>
                    <div class="choice-row">
                        <label class="choice"><input type="radio" name="kondisi" value="Baik"
                                <?= $data['kondisi'] === 'Baik' ? 'checked' : '' ?> required> Baik</label>
                        <label class="choice"><input type="radio" name="kondisi" value="Perlu Kalibrasi"
                                <?= $data['kondisi'] === 'Perlu Kalibrasi' ? 'checked' : '' ?>> Perlu Kalibrasi</label>
                    </div>

                    <span class="form-label">Kelengkapan tambahan</span>
                    <div class="choice-row wrap">
                        <?php foreach (['Kabel Power', 'Tas/Case', 'Manual Book'] as $item): ?>
                            <label class="choice"><input type="checkbox" name="perlengkapan[]" value="<?= e($item) ?>"
                                    <?= in_array($item, $perlengkapanTerpilih, true) ? 'checked' : '' ?>>
                                <?= e($item) ?></label>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-grid">
                        <div><label for="tanggal_pinjam">Tanggal pinjam</label><input id="tanggal_pinjam" type="date"
                                name="tanggal_pinjam" value="<?= e($data['tanggal_pinjam']) ?>" required></div>
                        <div><label for="jam_pinjam">Jam pinjam</label><input id="jam_pinjam" type="time"
                                name="jam_pinjam" value="<?= e($data['jam_pinjam']) ?>" required></div>
                    </div>
                    <input type="hidden" name="petugas" value="<?= e($_SESSION['nama']) ?>">
                </fieldset>
                <div class="form-actions"><a class="btn btn-outline" href="index.php">Batal</a><button
                        class="btn primary" type="submit">Simpan perubahan</button></div>
            </form>
        </section>
    </main>
    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> SIM-LAB</p>
    </footer>
    <script src="assets/app.js" defer></script>
</body>

</html>
