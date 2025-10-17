<?php
/**
 * LAPORAN TRANSAKSI
 * Identik dengan React LaporanTransaksi component
 */

require_once('../config/koneksi.php');

$page = 'laporan';
$pageTitle = 'Laporan Transaksi';

// Filter: tanggal dan nama pembeli
$tanggal = isset($_GET['tanggal']) ? sanitize($conn, $_GET['tanggal']) : '';
$namaPembeli = isset($_GET['nama_pembeli']) ? sanitize($conn, $_GET['nama_pembeli']) : '';

// Build query dengan filter
$query = "SELECT t.*, p.nama_pembeli, b.nama_barang 
          FROM transaksi t
          INNER JOIN pembeli p ON t.id_pembeli = p.id_pembeli
          INNER JOIN barang b ON t.id_barang = b.id_barang";

$conditions = [];
$params = [];
$types = '';

if ($tanggal) {
    $conditions[] = "DATE(t.tanggal) = ?";
    $params[] = $tanggal;
    $types .= 's';
}

if ($namaPembeli) {
    $conditions[] = "p.nama_pembeli LIKE ?";
    $params[] = "%" . $namaPembeli . "%";
    $types .= 's';
}

if (count($conditions) > 0) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY t.tanggal DESC";

$stmt = $conn->prepare($query);
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Hitung agregat (sama dengan React)
$totalPendapatan = 0;
$totalTransaksi = $result->num_rows;

$transaksiData = [];
while ($row = $result->fetch_assoc()) {
    $totalPendapatan += $row['total_harga'];
    $transaksiData[] = $row;
}

$rataRata = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;

include('../includes/header.php');
?>

<!-- Page Header (mb-8) -->
<div class="mb-8">
    <div class="flex items-center gap-3 mb-2">
        <i data-lucide="file-text" class="text-primary" style="width: 2rem; height: 2rem;"></i>
        <h1>Laporan Transaksi</h1>
    </div>
    <p class="text-muted-foreground">Laporan penjualan helm</p>
</div>

<!-- Stats Grid (grid grid-cols-1 md:grid-cols-3 gap-6 mb-8) -->
<div class="stats-grid mb-8" style="grid-template-columns: repeat(3, 1fr);">
    <div class="card">
        <p class="text-muted-foreground mb-2">Total Transaksi</p>
        <h2 class="text-primary"><?php echo $totalTransaksi; ?></h2>
    </div>
    
    <div class="card">
        <p class="text-muted-foreground mb-2">Total Pendapatan</p>
        <h2 class="text-primary"><?php echo formatRupiah($totalPendapatan); ?></h2>
    </div>
    
    <div class="card">
        <p class="text-muted-foreground mb-2">Rata-rata per Transaksi</p>
        <h2 class="text-primary">
            <?php echo $totalTransaksi > 0 ? formatRupiah($rataRata) : 'Rp 0'; ?>
        </h2>
    </div>
</div>

<!-- Filter Container (bg-card border border-border rounded-lg p-6 mb-6) -->
<div class="filter-container no-print">
    <h3 class="mb-4">Filter Laporan</h3>
    <form method="GET">
        <div class="filter-grid mb-4">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" 
                       value="<?php echo htmlspecialchars($tanggal); ?>">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Nama Pembeli</label>
                <input type="text" id="nama_pembeli" name="nama_pembeli" autocomplete="off" class="form-control" placeholder="Cari nama pembeli"
                       value="<?php echo htmlspecialchars($namaPembeli); ?>">
                <div id="suggestions" style="position: relative;">
                    <ul id="suggestions-list" style="position: absolute; z-index: 50; background: #111; color: #fff; list-style: none; padding: 0; margin: 2px 0 0 0; width: 100%; border: 1px solid #333; display: none;"></ul>
                </div>
            </div>
            
            <div style="display: flex; gap: 0.5rem; align-items: flex-end;">
                <a href="laporan.php" class="btn btn-outline" style="flex: 1;">
                    Reset Filter
                </a>
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i data-lucide="search" style="width: 1rem; height: 1rem;"></i>
                    Cari
                </button>
                <button type="button" class="btn btn-secondary" style="flex: 1;" onclick="window.print()">
                    <i data-lucide="printer" style="width: 1rem; height: 1rem;"></i>
                    Cetak
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Print Header (hanya muncul saat cetak) -->
<div style="display: none; text-align: center; margin-bottom: 2rem;" class="print-only">
    <h1 style="color: var(--primary); margin-bottom: 0.5rem;">TOKO_RAHMADANIX</h1>
    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">Laporan Transaksi Penjualan Helm</p>
    <?php if ($tanggal): ?>
        <p style="color: var(--text-muted);">
            Tanggal: <?php echo formatTanggal($tanggal); ?>
        </p>
    <?php endif; ?>
</div>

<!-- Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($transaksiData) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted-foreground">
                        <?php 
                        if ($tanggal) {
                            echo 'Tidak ada transaksi pada tanggal ' . formatTanggal($tanggal);
                        } else {
                            echo 'Belum ada data transaksi';
                        }
                        ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($transaksiData as $row): ?>
                    <tr>
                        <td><?php echo $row['id_transaksi']; ?></td>
                        <td><?php echo formatTanggal($row['tanggal']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pembeli']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td class="text-right"><?php echo formatRupiah($row['total_harga']); ?></td>
                    </tr>
                <?php endforeach; ?>
                
                <!-- Total Row -->
                <tr style="border-top: 2px solid var(--primary); background-color: rgba(220, 38, 38, 0.1);">
                    <td colspan="5" class="text-right"><strong>TOTAL PENDAPATAN:</strong></td>
                    <td class="text-right">
                        <strong style="color: var(--primary);">
                            <?php echo formatRupiah($totalPendapatan); ?>
                        </strong>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
@media print {
    .print-only {
        display: block !important;
    }
    .stats-grid, .mb-8:not(.print-only) {
        display: none !important;
    }
    .filter-container, .btn, .btn-primary, .btn-outline, .btn-secondary {
        display: none !important;
    }
    body, html {
        background: #fff !important;
        color: #000 !important;
    }
}
</style>

<script>
// Autocomplete for nama_pembeli
;(function(){
    const input = document.getElementById('nama_pembeli');
    const list = document.getElementById('suggestions-list');
    let timeout = null;
    let items = [];
    let selected = -1;

    function clearList() {
        list.innerHTML = '';
        list.style.display = 'none';
        items = [];
        selected = -1;
    }

    function render(itemsArr) {
        list.innerHTML = '';
        if (!itemsArr.length) { clearList(); return; }
        itemsArr.forEach((it, idx) => {
            const li = document.createElement('li');
            li.textContent = it;
            li.style.padding = '8px';
            li.style.cursor = 'pointer';
            li.style.background = '#111';
            li.style.color = '#fff';
            li.addEventListener('mousedown', function(e){
                // use mousedown so value sets before blur
                input.value = it;
                clearList();
            });
            list.appendChild(li);
        });
        list.style.display = 'block';
    }

    function fetchSuggestions(q){
        if (!q) { clearList(); return; }
        fetch('ajax_pembeli.php?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then data => {
                items = data || [];
                render(items);
            }).catch(err => {
                // silent
                clearList();
            });
    }

    input.addEventListener('input', function(){
        const v = this.value.trim();
        if (timeout) clearTimeout(timeout);
        timeout = setTimeout(() => fetchSuggestions(v), 250);
    });

    input.addEventListener('keydown', function(e){
        const visible = list.style.display === 'block';
        if (!visible) return;
        const kids = Array.from(list.children);
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            selected = Math.min(selected + 1, kids.length - 1);
            kids.forEach((k,i)=> k.style.background = i === selected ? '#222' : '#111');
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selected = Math.max(selected - 1, 0);
            kids.forEach((k,i)=> k.style.background = i === selected ? '#222' : '#111');
        } else if (e.key === 'Enter') {
            if (selected >= 0 && kids[selected]) {
                e.preventDefault();
                input.value = kids[selected].textContent;
                clearList();
            }
        } else if (e.key === 'Escape') {
            clearList();
        }
    });

    document.addEventListener('click', function(e){
        if (!input.contains(e.target) && !list.contains(e.target)) {
            clearList();
        }
    });
})();
</script>

<?php include('../includes/footer.php'); ?>
