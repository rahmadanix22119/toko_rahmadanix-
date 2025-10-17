<?php
/**
 * DATA TRANSAKSI
 * Identik dengan React DataTransaksi component
 */

require_once('../config/koneksi.php');

$page = 'transaksi';
$pageTitle = 'Transaksi';

// CREATE (sama dengan handleSubmit di React)
if (isset($_POST['tambah'])) {
    $id_pembeli = intval($_POST['id_pembeli']);
    $id_barang = intval($_POST['id_barang']);
    $jumlah = intval($_POST['jumlah']);
    $tanggal = sanitize($conn, $_POST['tanggal']);
    
    // Cek stok (validasi sama dengan React)
    $queryStok = "SELECT stok, harga FROM barang WHERE id_barang=?";
    $stmt = $conn->prepare($queryStok);
    $stmt->bind_param("i", $id_barang);
    $stmt->execute();
    $resultStok = $stmt->get_result();
    
    if ($resultStok->num_rows == 0) {
        $_SESSION['alert'] = '<div class="alert alert-error">Barang tidak ditemukan!</div>';
    } else {
        $barang = $resultStok->fetch_assoc();
        
        // Validasi stok tidak mencukupi (sama dengan React)
        if ($jumlah > $barang['stok']) {
            $_SESSION['alert'] = '<div class="alert alert-error">Stok tidak mencukupi! Stok tersedia: ' . $barang['stok'] . '</div>';
        } elseif ($jumlah <= 0) {
            $_SESSION['alert'] = '<div class="alert alert-error">Jumlah harus lebih dari 0!</div>';
        } else {
            // Auto calculate total_harga
            $total_harga = $barang['harga'] * $jumlah;
            
            // Insert transaksi
            $queryInsert = "INSERT INTO transaksi (id_pembeli, id_barang, jumlah, total_harga, tanggal) 
                           VALUES (?, ?, ?, ?, ?)";
            $stmtInsert = $conn->prepare($queryInsert);
            $stmtInsert->bind_param("iiids", $id_pembeli, $id_barang, $jumlah, $total_harga, $tanggal);
            
            if ($stmtInsert->execute()) {
                // Update stok (sama dengan React updateBarang)
                $stokBaru = $barang['stok'] - $jumlah;
                $queryUpdate = "UPDATE barang SET stok=? WHERE id_barang=?";
                $stmtUpdate = $conn->prepare($queryUpdate);
                $stmtUpdate->bind_param("ii", $stokBaru, $id_barang);
                $stmtUpdate->execute();
                
                $_SESSION['alert'] = '<div class="alert alert-success">Transaksi berhasil ditambahkan!</div>';
            } else {
                $_SESSION['alert'] = '<div class="alert alert-error">Gagal menambahkan transaksi!</div>';
            }
        }
    }
    header("Location: transaksi.php");
    exit();
}

// DELETE (dengan kembalikan stok, sama dengan React)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Ambil data transaksi
    $queryGet = "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi=?";
    $stmt = $conn->prepare($queryGet);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $transaksi = $result->fetch_assoc();
        
        // Kembalikan stok
        $queryUpdateStok = "UPDATE barang SET stok = stok + ? WHERE id_barang = ?";
        $stmtUpdateStok = $conn->prepare($queryUpdateStok);
        $stmtUpdateStok->bind_param("ii", $transaksi['jumlah'], $transaksi['id_barang']);
        $stmtUpdateStok->execute();
        
        // Hapus transaksi
        $queryDelete = "DELETE FROM transaksi WHERE id_transaksi=?";
        $stmtDelete = $conn->prepare($queryDelete);
        $stmtDelete->bind_param("i", $id);
        
        if ($stmtDelete->execute()) {
            $_SESSION['alert'] = '<div class="alert alert-success">Transaksi berhasil dihapus! Stok telah dikembalikan.</div>';
        } else {
            $_SESSION['alert'] = '<div class="alert alert-error">Gagal menghapus transaksi!</div>';
        }
    }
    header("Location: transaksi.php");
    exit();
}

// READ (loadData)
$query = "SELECT t.*, p.nama_pembeli, b.nama_barang 
          FROM transaksi t
          INNER JOIN pembeli p ON t.id_pembeli = p.id_pembeli
          INNER JOIN barang b ON t.id_barang = b.id_barang
          ORDER BY t.id_transaksi DESC";
$result = $conn->query($query);

// Get data for dropdown
$queryPembeli = "SELECT * FROM pembeli ORDER BY nama_pembeli";
$resultPembeli = $conn->query($queryPembeli);

$queryBarang = "SELECT * FROM barang ORDER BY nama_barang";
$resultBarang = $conn->query($queryBarang);

include('../includes/header.php');
?>

<!-- Alert -->
<?php 
if (isset($_SESSION['alert'])) {
    echo $_SESSION['alert'];
    unset($_SESSION['alert']);
}
?>

<!-- Page Header -->
<div class="flex-between mb-8">
    <div>
        <h1>Data Transaksi</h1>
        <p class="text-muted-foreground mt-2">Kelola transaksi penjualan helm</p>
    </div>
    <button class="btn btn-primary" onclick="toggleModal('modalTambah')">
        <i data-lucide="plus" style="width: 1rem; height: 1rem;"></i>
        Tambah Transaksi
    </button>
</div>

<!-- Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Pembeli</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows == 0): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted-foreground">
                        Belum ada data transaksi
                    </td>
                </tr>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id_transaksi']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pembeli']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td><?php echo formatRupiah($row['total_harga']); ?></td>
                        <td><?php echo formatTanggal($row['tanggal']); ?></td>
                        <td class="text-right">
                            <a href="?delete=<?php echo $row['id_transaksi']; ?>" 
                               class="btn btn-destructive btn-sm"
                               onclick="return confirmDelete('Yakin ingin menghapus transaksi ini? Stok barang akan dikembalikan.')">
                                <i data-lucide="trash-2" style="width: 1rem; height: 1rem;"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Transaksi Baru</h3>
            <button class="modal-close" onclick="toggleModal('modalTambah')">×</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <div class="space-y-4">
                    <div class="form-group">
                        <label class="form-label">Pembeli</label>
                        <select name="id_pembeli" class="form-control" required>
                            <option value="">Pilih pembeli</option>
                            <?php 
                            $resultPembeli->data_seek(0);
                            while ($p = $resultPembeli->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $p['id_pembeli']; ?>">
                                    <?php echo htmlspecialchars($p['nama_pembeli']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Barang</label>
                        <select name="id_barang" id="id_barang" class="form-control" required onchange="showStok()">
                            <option value="">Pilih barang</option>
                            <?php 
                            $resultBarang->data_seek(0);
                            while ($b = $resultBarang->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $b['id_barang']; ?>" data-stok="<?php echo $b['stok']; ?>">
                                    <?php echo htmlspecialchars($b['nama_barang']); ?> (Stok: <?php echo $b['stok']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div id="stokInfo" style="display: none; background: rgba(220,38,38,0.1); padding: 0.75rem; border-radius: var(--radius); border: 1px solid rgba(220,38,38,0.3);">
                        <span style="color: var(--primary);">Stok tersedia: <strong id="stokValue">0</strong></span>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" 
                               placeholder="1" required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="tambah" class="btn btn-primary flex-1">Simpan</button>
                <button type="button" class="btn btn-outline flex-1" onclick="toggleModal('modalTambah')">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
// Show stok info (sama dengan React)
function showStok() {
    const select = document.getElementById('id_barang');
    const selectedOption = select.options[select.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok');
    
    if (stok) {
        document.getElementById('stokInfo').style.display = 'block';
        document.getElementById('stokValue').textContent = stok;
    } else {
        document.getElementById('stokInfo').style.display = 'none';
    }
}
</script>

<?php include('../includes/footer.php'); ?>
