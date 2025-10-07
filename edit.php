<?php
require 'config.php'; // pastikan di sini ada koneksi PDO: $pdo

// Ambil data berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses update
if (isset($_POST['edit'])) {
    $id = $_GET['id'];
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $prioritas = $_POST['prioritas'];
    $status = $_POST['status'];
    $deadline = $_POST['deadline'];

    if (!empty($nama)) {
        $stmt = $pdo->prepare("
            UPDATE tasks 
            SET nama = :nama, deskripsi = :deskripsi, prioritas = :prioritas,status = :status, deadline = :deadline 
            WHERE id = :id
        ");
        $stmt->execute([
            'nama' => $nama,
            'deskripsi' => $deskripsi,
            'prioritas' => $prioritas,
            'status' => $status,
            'deadline' => $deadline,
            'id' => $id
        ]);
  echo "<script>
              alert('Tugas berhasil diedit!');
              window.location.href = 'index.php';
            </script>";


exit;   


    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="tambah.css?ver=<?php echo time(); ?>">
</head>
<body>
    <form action="" method="post">
        <label>Nama Tugas</label><br>
        <input type="text" name="nama" value="<?php echo isset($data['nama']) ? $data['nama'] : ''; ?>" required><br><br>

        <label>Deskripsi</label><br>
        <input type="text" name="deskripsi" value="<?php echo isset($data['deskripsi']) ? $data['deskripsi'] : ''; ?>" required><br><br>

        <label>Prioritas</label><br>
        <select name="prioritas" required>
            <option value="Rendah" <?php if(isset($data['prioritas']) && $data['prioritas']=='Rendah') echo 'selected'; ?>>Rendah</option>
            <option value="Sedang" <?php if(isset($data['prioritas']) && $data['prioritas']=='Sedang') echo 'selected'; ?>>Sedang</option>
            <option value="Tinggi" <?php if(isset($data['prioritas']) && $data['prioritas']=='Tinggi') echo 'selected'; ?>>Tinggi</option>
        </select><br><br>
        <label for="">Status</label><br>
          <select name="status" required>
            <option value="0" <?php if(isset($data['status']) && $data['status']=='0') echo 'selected'; ?>>Belum</option>
            <option value="1" <?php if(isset($data['status']) && $data['status']=='1') echo 'selected'; ?>>Selesai</option>

        </select><br><br>

        <label>Tanggal Jatuh:</label><br>
        <input type="date" name="deadline" value="<?php echo isset($data['deadline']) ? $data['deadline'] : ''; ?>" required><br><br>

        <button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button>
    </form>

    <br>
    <a href="index.php">Kembali ke Halaman Tugas</a>
</body>
</html>
