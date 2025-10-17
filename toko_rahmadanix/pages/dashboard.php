<?php
/**
 * DASHBOARD
 * Identik dengan React Dashboard component
 */

require_once('../config/koneksi.php');

$page = 'dashboard';
$pageTitle = 'Dashboard';

// Load data (sama seperti loadDashboardData() di React)
$queryPendapatan = "SELECT SUM(total_harga) as total FROM transaksi";
$resultPendapatan = $conn->query($queryPendapatan);
$totalPendapatan = $resultPendapatan->fetch_assoc()['total'] ?? 0;

$queryTransaksi = "SELECT COUNT(*) as total FROM transaksi";
$resultTransaksi = $conn->query($queryTransaksi);
$totalTransaksi = $resultTransaksi->fetch_assoc()['total'] ?? 0;

$queryBarang = "SELECT COUNT(*) as total FROM barang";
$resultBarang = $conn->query($queryBarang);
$totalBarang = $resultBarang->fetch_assoc()['total'] ?? 0;

// Barang terlaris (sama dengan logic di React)
$queryTerlaris = "SELECT b.nama_barang, SUM(t.jumlah) as total_terjual
                  FROM transaksi t
                  INNER JOIN barang b ON t.id_barang = b.id_barang
                  GROUP BY b.id_barang
                  ORDER BY total_terjual DESC
                  LIMIT 1";
$resultTerlaris = $conn->query($queryTerlaris);
$barangTerlaris = $resultTerlaris->num_rows > 0 
                  ? $resultTerlaris->fetch_assoc()['nama_barang'] 
                  : '-';

$queryPembeli = "SELECT COUNT(*) as total FROM pembeli";
$resultPembeli = $conn->query($queryPembeli);
$totalPembeli = $resultPembeli->fetch_assoc()['total'] ?? 0;

include('../includes/header.php');
?>

<!-- Page Header (mb-8) -->
<div class="page-header">
    <h1>Dashboard</h1>
    <p class="text-muted-foreground mt-2">SELAMAT DATANG SURABAYA HELMET GALLERY</p>
</div>

<!-- Stats Grid (grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6) -->
<div class="stats-grid mb-8">
    <!-- Stat Card 1: Total Pendapatan -->
    <div class="stat-card">
        <div class="flex-1">
            <p class="text-muted-foreground mb-2">Total Pendapatan</p>
            <h2 class="text-primary"><?php echo formatRupiah($totalPendapatan); ?></h2>
        </div>
        <div class="stat-icon">
            <i data-lucide="dollar-sign" style="width: 1.5rem; height: 1.5rem;"></i>
        </div>
    </div>
    
    <!-- Stat Card 2: Total Transaksi -->
    <div class="stat-card">
        <div class="flex-1">
            <p class="text-muted-foreground mb-2">Total Transaksi</p>
            <h2 class="text-primary"><?php echo $totalTransaksi; ?></h2>
        </div>
        <div class="stat-icon">
            <i data-lucide="shopping-cart" style="width: 1.5rem; height: 1.5rem;"></i>
        </div>
    </div>
    
    <!-- Stat Card 3: Total Barang -->
    <div class="stat-card">
        <div class="flex-1">
            <p class="text-muted-foreground mb-2">Total Barang</p>
            <h2 class="text-primary"><?php echo $totalBarang; ?></h2>
        </div>
        <div class="stat-icon">
            <i data-lucide="package" style="width: 1.5rem; height: 1.5rem;"></i>
        </div>
    </div>
    
    <!-- Stat Card 4: Barang Terlaris -->
    <div class="stat-card">
        <div class="flex-1">
            <p class="text-muted-foreground mb-2">Barang Terlaris</p>
            <h2 class="text-primary"><?php echo htmlspecialchars($barangTerlaris); ?></h2>
        </div>
        <div class="stat-icon">
            <i data-lucide="trending-up" style="width: 1.5rem; height: 1.5rem;"></i>
        </div>
    </div>
</div>

<!-- Info Card (mt-8 bg-card border border-border rounded-lg p-6) -->
<div class="card mt-8">
    <h3 class="mb-4">Tentang Toko</h3>
    <div class="space-y-2 text-muted-foreground" style="font-size:1.05rem;">
        <p>Surabaya Helmet Gallery merupakan toko helm ternama di Surabaya yang dikenal karena koleksi helm-nya yang lengkap dan berkualitas tinggi. Toko ini menyediakan berbagai jenis helm, mulai dari helm harian hingga helm balap profesional, dengan merek-merek populer seperti KYT, INK, AGV, dan Arai.  Pelayanannya ramah, tempatnya nyaman, serta banyak direkomendasikan oleh pecinta otomotif karena produk yang original dan harga yang kompetitif.</p>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
