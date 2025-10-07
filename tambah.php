<!DOCTYPE html>
<html>
<head>
  <title>Tambah Tugas</title>
  <link rel="stylesheet" href="tambah.css?ver=<?php echo time(); ?>">
</head>
<body>
  <form action="" method="post">
    <label>Nama Tugas</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Deskripsi</label><br>
    <input type="text" name="deskripsi" required><br><br>

    <label>Prioritas</label><br>
    <select name="prioritas" required>
      <option value="Rendah">Rendah</option>
      <option value="Sedang">Sedang</option>
      <option value="Tinggi">Tinggi</option>
    </select><br><br>
 <label for="">Status</label><br>
          <select name="status" required>
            <option value="0">Belum</option>
            <option value="1"   >Selesai</option>

        </select><br><br>
    <label>Tanggal Jatuh:</label><br>
    <input type="date" name="deadline" required><br><br>

    <button type="submit" name="submit">Tambah Tugas</button>
  </form>

  <br>
  <a href="index.php">Kembali ke Halaman Tugas</a>

  <?php
  if (isset($_POST['submit'])) {
    include 'config.php';

    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $prioritas = $_POST['prioritas'];
    $status = $_POST['status'];
    $deadline = $_POST['deadline'];

    if (!empty($nama)) {
      $stmt = $pdo->prepare("INSERT INTO tasks (nama, deskripsi, prioritas,status, deadline)
                             VALUES (:nama, :deskripsi, :prioritas,:status, :deadline)");
      $stmt->execute([
        ':nama' => $nama,
        ':deskripsi' => $deskripsi,
        ':prioritas' => $prioritas,
        ':status' => $status,
        ':deadline' => $deadline
      ]);


      echo "<script>
              alert('Tugas berhasil ditambahkan!');
              window.location.href = 'index.php';
            </script>";
      exit;
    }
  }
  ?>
</body>
</html>
