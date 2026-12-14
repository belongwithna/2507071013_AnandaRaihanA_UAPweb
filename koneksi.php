<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'db_uap_simlab';
const NAMA_LAB = 'Laboratorium Komputer Ilmu Komputer';

$kategori_alat = [
    'Komputer',
    'Jaringan',
    'Multimedia',
    'Elektronika',
    'Peralatan Praktikum'
];

function koneksi(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Koneksi database gagal. Pastikan MySQL aktif dan database db_uap_simlab sudah diimpor.');
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}

function namaLaboratorium(): string
{
    global $kategori_alat;
    return NAMA_LAB . ' • ' . count($kategori_alat) . ' kategori alat';
}

function nomorUrut(): int
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function wajibLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}
