<?php
require_once('../config/koneksi.php');

header('Content-Type: application/json; charset=utf-8');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

if ($q !== '') {
    $stmt = $conn->prepare("SELECT nama_pembeli FROM pembeli WHERE nama_pembeli LIKE ? ORDER BY nama_pembeli LIMIT 10");
    $like = $q . '%';
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $results[] = $row['nama_pembeli'];
    }
}

echo json_encode($results);
exit;

?>
