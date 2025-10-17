<?php
/**
 * KONFIGURASI KONEKSI DATABASE
 * Toko Rahmadanix - Aplikasi Penjualan Helm
 */

// Konfigurasi Database
$host = "localhost"; // MySQL host (remove Apache port)
$user = "root";
$pass = "";
$db   = "toko_rahmadanix";

// Membuat koneksi
$port = 8111; // default MySQL port; change if your MySQL uses a different port
$conn = new mysqli($host, $user, $pass, $db, $port);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset UTF-8
$conn->set_charset("utf8mb4");

// Fungsi untuk mencegah SQL Injection
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

// Fungsi format Rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi format tanggal Indonesia
function formatTanggal($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

// Session start
session_start();
?>
