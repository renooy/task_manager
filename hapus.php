<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data berdasarkan ID
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute([':id' => $id]);


    echo "<script>
            alert('Tugas berhasil dihapus!');
            window.location.href = 'index.php';
          </script>";
    exit;
}
?>
