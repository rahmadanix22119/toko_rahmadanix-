<?php
/**
 * DATA PEMBELI
 * Identik dengan React DataPembeli component
 */

require_once('../config/koneksi.php');

$page = 'pembeli';
$pageTitle = 'Data Pembeli';

// CRUD Operations

// CREATE
if (isset($_POST['tambah'])) {
    $nama = sanitize($conn, $_POST['nama_pembeli']);
    $alamat = sanitize($conn, $_POST['alamat']);
    
    if (empty($nama) || empty($alamat)) {
        $_SESSION['alert'] = '<div class="alert alert-error">Semua field harus diisi!</div>';
    } else {
        $query = "INSERT INTO pembeli (nama_pembeli, alamat) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $nama, $alamat);
        
        if ($stmt->execute()) {
            $_SESSION['alert'] = '<div class="alert alert-success">Pembeli berhasil ditambahkan!</div>';
        } else {
            $_SESSION['alert'] = '<div class="alert alert-error">Gagal menambahkan pembeli!</div>';
        }
    }
    header("Location: pembeli.php");
    exit();
}

// UPDATE
if (isset($_POST['edit'])) {
    $id = intval($_POST['id_pembeli']);
    $nama = sanitize($conn, $_POST['nama_pembeli']);
    $alamat = sanitize($conn, $_POST['alamat']);
    
    if (empty($nama) || empty($alamat)) {
        $_SESSION['alert'] = '<div class="alert alert-error">Semua field harus diisi!</div>';
    } else {
        $query = "UPDATE pembeli SET nama_pembeli=?, alamat=? WHERE id_pembeli=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $nama, $alamat, $id);
        
        if ($stmt->execute()) {
            $_SESSION['alert'] = '<div class="alert alert-success">Pembeli berhasil diupdate!</div>';
        } else {
            $_SESSION['alert'] = '<div class="alert alert-error">Gagal mengupdate pembeli!</div>';
        }
    }
    header("Location: pembeli.php");
    exit();
}

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $query = "DELETE FROM pembeli WHERE id_pembeli=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['alert'] = '<div class="alert alert-success">Pembeli berhasil dihapus!</div>';
    } else {
        $_SESSION['alert'] = '<div class="alert alert-error">Gagal menghapus pembeli!</div>';
    }
    header("Location: pembeli.php");
    exit();
}

// READ dengan Search (filterPembeli)
$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';

if ($search) {
    $query = "SELECT * FROM pembeli WHERE nama_pembeli LIKE ? ORDER BY id_pembeli DESC";
    $stmt = $conn->prepare($query);
    $searchTerm = "%$search%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $query = "SELECT * FROM pembeli ORDER BY id_pembeli DESC";
    $result = $conn->query($query);
}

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
        <h1>Data Pembeli</h1>
        <p class="text-muted-foreground mt-2">Kelola data pembeli helm</p>
    </div>
    <button class="btn btn-primary" onclick="toggleModal('modalTambah')">
        <i data-lucide="plus" style="width: 1rem; height: 1rem;"></i>
        Tambah Pembeli
    </button>
</div>

<!-- Search Box -->
<div class="search-box">
    <form method="GET">
        <i data-lucide="search" class="search-icon" style="width: 1.25rem; height: 1.25rem;"></i>
        <input type="text" name="search" class="form-control" 
               placeholder="Cari pembeli berdasarkan nama..."
               value="<?php echo htmlspecialchars($search); ?>">
    </form>
</div>

<!-- Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pembeli</th>
                <th>Alamat</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows == 0): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted-foreground">
                        <?php echo $search ? 'Tidak ada pembeli yang cocok' : 'Belum ada data pembeli'; ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id_pembeli']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pembeli']); ?></td>
                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-outline btn-sm" 
                                        onclick="editPembeli(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                    <i data-lucide="edit" style="width: 1rem; height: 1rem;"></i>
                                </button>
                                <a href="?delete=<?php echo $row['id_pembeli']; ?>" 
                                   class="btn btn-destructive btn-sm"
                                   onclick="return confirmDelete('Yakin ingin menghapus pembeli ini?')">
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

<!-- Modal Tambah -->
<div id="modalTambah" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Pembeli Baru</h3>
            <button class="modal-close" onclick="toggleModal('modalTambah')">×</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <div class="space-y-4">
                    <div class="form-group">
                        <label class="form-label">Nama Pembeli</label>
               <input type="text" name="nama_pembeli" class="form-control" 
                   placeholder="masukkan nama" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" 
                                  placeholder="Jl. Merdeka No. 12, Jakarta" required></textarea>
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
            <h3 class="modal-title">Edit Pembeli</h3>
            <button class="modal-close" onclick="toggleModal('modalEdit')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="id_pembeli" id="edit_id">
            <div class="modal-body">
                <div class="space-y-4">
                    <div class="form-group">
                        <label class="form-label">Nama Pembeli</label>
                        <input type="text" name="nama_pembeli" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" id="edit_alamat" class="form-control" required></textarea>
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
function editPembeli(data) {
    document.getElementById('edit_id').value = data.id_pembeli;
    document.getElementById('edit_nama').value = data.nama_pembeli;
    document.getElementById('edit_alamat').value = data.alamat;
    toggleModal('modalEdit');
}
</script>

<?php include('../includes/footer.php'); ?>
