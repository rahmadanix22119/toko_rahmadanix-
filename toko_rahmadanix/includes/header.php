<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>TOKO_RAHMADANIX</title>
    <link rel="stylesheet" href="../css/style.css">
    <!-- Lucide Icons (SVG icons like React) -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container">
        <!-- SIDEBAR (identik dengan React Sidebar component) -->
        <aside class="sidebar">
            <!-- Sidebar Header (p-6 border-b border-border) -->
            <div class="sidebar-header">
                <h1 style="font-size:1.1rem; font-weight:900; letter-spacing:1px; color:#dc2626;">TOKO_RAHMADANIX</h1>
                <p>Penjualan Helm</p>
            </div>
            
            <!-- Sidebar Nav (flex-1 p-4) -->
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item <?php echo ($page == 'dashboard') ? 'active' : ''; ?>">
                    <i data-lucide="layout-dashboard" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Dashboard</span>
                </a>
                <a href="barang.php" class="nav-item <?php echo ($page == 'barang') ? 'active' : ''; ?>">
                    <i data-lucide="package" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Data Barang</span>
                </a>
                <a href="pembeli.php" class="nav-item <?php echo ($page == 'pembeli') ? 'active' : ''; ?>">
                    <i data-lucide="users" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Data Pembeli</span>
                </a>
                <a href="transaksi.php" class="nav-item <?php echo ($page == 'transaksi') ? 'active' : ''; ?>">
                    <i data-lucide="shopping-cart" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Transaksi</span>
                </a>
                <a href="laporan.php" class="nav-item <?php echo ($page == 'laporan') ? 'active' : ''; ?>">
                    <i data-lucide="file-text" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Laporan</span>
                </a>
            </nav>
            
            <!-- Sidebar Footer (p-4 border-t border-border) -->
            <div class="sidebar-footer">
                <p>© 2025 Toko Rahmadanix</p>
            </div>
        </aside>
        
        <!-- MAIN CONTENT (flex-1 overflow-auto) -->
        <main class="main-content">
            <div class="page-content">
