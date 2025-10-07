<?php
require 'config.php';

// Ambil parameter search dan sort dari URL
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

// Base query
$query = "SELECT * FROM tasks";

// Filter pencarian
if (!empty($search)) {
    $query .= " WHERE nama LIKE :search";
}

// Urutan (sorting)
switch ($sort) {
    case 'prioritas':
        $query .= " ORDER BY 
                    CASE 
                        WHEN prioritas = 'Tinggi' THEN 1
                        WHEN prioritas = 'Sedang' THEN 2
                        WHEN prioritas = 'Rendah' THEN 3
                    END ASC";
        break;
    case 'created_at':
        $query .= " ORDER BY created_at DESC";
        break;
    case 'deadline':
        $query .= " ORDER BY deadline ASC";
        break;
    default:
        $query .= " ORDER BY id ASC";
        break;
}

// Eksekusi query
$stmt = $pdo->prepare($query);
if (!empty($search)) {
    $stmt->bindValue(':search', "%$search%");
}
$stmt->execute();
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #fafafa;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin-top: 10px;
        }
        nav ul li {
            display: inline;
            margin-right: 15px;
        }
        nav a {
            color: red;
            text-decoration: none;
        }
        form {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        input, select, button, a.btn {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input, select {
            flex: 1;
            min-width: 150px;
        }
        button, a.btn {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        a.btn-success {
            background-color: #28a745;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        td.text-decoration-line-through {
            text-decoration: line-through;
            color: gray;
        }
        td a {
            text-decoration: none;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .btn-warning {
            background: #f0ad4e;
        }
        .btn-danger {
            background: #dc3545;
        }
        footer {
            margin-top: 20px;
            text-align: center;
            color: gray;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<header>
    <h2>Daftar Tugas</h2>
    <img src="assets/kocheng1.jpg" alt="logo">
</header>

<nav>
    <ul>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<form method="GET" action="">
    <input type="text" name="search" placeholder="Cari nama tugas" value="<?= htmlspecialchars($search) ?>">
    <select name="sort">
        <option value="">Urutkan Berdasarkan</option>
        <option value="prioritas" <?= $sort == 'prioritas' ? 'selected' : '' ?>>Prioritas</option>
        <option value="created_at" <?= $sort == 'created_at' ? 'selected' : '' ?>>Tanggal Dibuat</option>
        <option value="deadline" <?= $sort == 'deadline' ? 'selected' : '' ?>>Deadline</option>
    </select>
    <button type="submit">Terapkan</button>
    <a href="tambah.php" class="btn btn-success">+ Tambah</a>
</form>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Tugas</th>
            <th>Deskripsi</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Tanggal Dibuat</th>
            <th>Deadline</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($tasks)): ?>
        <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= $task['id'] ?></td>
                <td class="<?= $task['status'] == 1 ? 'text-decoration-line-through' : '' ?>">
                    <?= htmlspecialchars($task['nama']) ?>
                </td>
                <td><?= htmlspecialchars($task['deskripsi']) ?></td>
                <td><?= htmlspecialchars($task['prioritas']) ?></td>
                <td><?= $task['status'] == 1 ? 'Selesai' : 'Belum' ?></td>
                <td><?= htmlspecialchars($task['created_at']) ?></td>
                <td><?= htmlspecialchars($task['deadline']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $task['id'] ?>" class="btn-warning">Edit</a>
                    <a href="hapus.php?id=<?= $task['id'] ?>" class="btn-danger"
                       onclick="return confirm('Yakin ingin menghapus tugas ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="8" style="text-align:center; color:gray;">Tidak ada tugas</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<footer>
    Dibuat oleh @rneeolwy
</footer>

</body>
</html>
