<?php
require_once __DIR__ . '/koneksi.php';
wajibLogin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('index.php');

$conn = koneksi();
$stmt = $conn->prepare('DELETE FROM peminjaman WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
redirect('index.php?status=hapus');
