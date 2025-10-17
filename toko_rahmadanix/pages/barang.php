<?php
/**
 * DATA BARANG
 * Identik dengan React DataBarang component
 */

require_once('../config/koneksi.php');

$page = 'barang';
$pageTitle = 'Data Barang';

// CRUD Operations (sama seperti React handleSubmit, handleEdit, handleDelete)

// CREATE
if (isset($_POST['tambah'])) {
    $nama = strtoupper(sanitize($conn, $_POST['nama_barang']));
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);

    if (empty($nama) || $harga <= 0) {
        $_SESSION['alert'] = '<div class="alert alert-error">Semua field harus diisi dengan benar!</div>';
    } elseif ($stok <= 0) {
        $_SESSION['alert'] = '<div class="alert alert-error">Stok tidak boleh 0 atau kurang dari 0! Stok habis.</div>';
    } else {
        $query = "INSERT INTO barang (nama_barang, harga, stok) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sdi", $nama, $harga, $stok);

        if ($stmt->execute()) {
            $peringatan = '';
            if ($stok < 5) {
                $peringatan = '<div class="alert alert-warning">Stok menipis! (Stok: ' . $stok . ')</div>';
            }
            $_SESSION['alert'] = '<div class="alert alert-success">Barang berhasil ditambahkan!</div>' . $peringatan;
        } else {
            $_SESSION['alert'] = '<div class="alert alert-error">Gagal menambahkan barang!</div>';
        }
    }
    header("Location: barang.php");
    exit();
}

// UPDATE
if (isset($_POST['edit'])) {
    $id = intval($_POST['id_barang']);
    $nama = strtoupper(sanitize($conn, $_POST['nama_barang']));
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);

    if ($stok <= 0) {
        $_SESSION['alert'] = '<div class="alert alert-error">Stok tidak boleh 0 atau kurang dari 0! Stok habis.</div>';
    } else {
        $query = "UPDATE barang SET nama_barang=?, harga=?, stok=? WHERE id_barang=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sdii", $nama, $harga, $stok, $id);

        if ($stmt->execute()) {
            $peringatan = '';
            if ($stok < 5) {
                $peringatan = '<div class="alert alert-warning">Stok menipis! (Stok: ' . $stok . ')</div>';
            }
            $_SESSION['alert'] = '<div class="alert alert-success">Barang berhasil diupdate!</div>' . $peringatan;
        } else {
            $_SESSION['alert'] = '<div class="alert alert-error">Gagal mengupdate barang!</div>';
        }
    }
    header("Location: barang.php");
    exit();
}

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $query = "DELETE FROM barang WHERE id_barang=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['alert'] = '<div class="alert alert-success">Barang berhasil dihapus!</div>';
    } else {
        $_SESSION['alert'] = '<div class="alert alert-error">Gagal menghapus barang!</div>';
    }
    header("Location: barang.php");
    exit();
}

// READ (loadBarang)
$query = "SELECT * FROM barang ORDER BY id_barang DESC";
$result = $conn->query($query);

include('../includes/header.php');
?>

<!-- Alert -->
<?php 
if (isset($_SESSION['alert'])) {
    echo $_SESSION['alert'];
    unset($_SESSION['alert']);
}
?>

<!-- Page Header (flex justify-between items-center mb-8) -->
<div class="flex-between mb-8">
    <div>
        <h1>Data Barang</h1>
        <p class="text-muted-foreground mt-2">Kelola data helm yang dijual</p>
    </div>
    <button class="btn btn-primary" onclick="toggleModal('modalTambah')">
        <i data-lucide="plus" style="width: 1rem; height: 1rem;"></i>
        Tambah Barang
    </button>
</div>

<!-- Table (bg-card border border-border rounded-lg overflow-hidden) -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows == 0): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted-foreground">
                        Belum ada data barang
                    </td>
                </tr>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id_barang']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo formatRupiah($row['harga']); ?></td>
                        <td>
                            <span class="<?php echo ($row['stok'] < 5) ? 'text-primary' : ''; ?>">
                                <?php echo $row['stok']; ?>
                                <?php echo ($row['stok'] < 5) ? '(Stok Menipis!)' : ''; ?>
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-outline btn-sm" 
                                        onclick="editBarang(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                    <i data-lucide="edit" style="width: 1rem; height: 1rem;"></i>
                                </button>
                                <a href="?delete=<?php echo $row['id_barang']; ?>" 
                                   class="btn btn-destructive btn-sm"
                                   onclick="return confirmDelete('Yakin ingin menghapus barang ini?')">
                                    <i data-lucide="trash-2" style="width: 1rem; height: 1rem;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah (identik dengan Dialog di React) -->
<div id="modalTambah" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Barang Baru</h3>
            <button class="modal-close" onclick="toggleModal('modalTambah')">×</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <div class="space-y-4">
                    <div class="form-group">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" 
                               placeholder="Contoh: Helm Full Face KYT" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" 
                               placeholder="750000" required min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" 
                               placeholder="15" required min="0">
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

<!-- Modal Edit -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Barang</h3>
            <button class="modal-close" onclick="toggleModal('modalEdit')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="id_barang" id="edit_id">
            <div class="modal-body">
                <div class="space-y-4">
                    <div class="form-group">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" id="edit_harga" class="form-control" required min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" id="edit_stok" class="form-control" required min="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="edit" class="btn btn-primary flex-1">Update</button>
                <button type="button" class="btn btn-outline flex-1" onclick="toggleModal('modalEdit')">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
// Edit function (sama dengan handleEdit di React)
function editBarang(data) {
    document.getElementById('edit_id').value = data.id_barang;
    document.getElementById('edit_nama').value = data.nama_barang;
    document.getElementById('edit_harga').value = data.harga;
    document.getElementById('edit_stok').value = data.stok;
    toggleModal('modalEdit');
}
</script>

<?php include('../includes/footer.php'); ?>
