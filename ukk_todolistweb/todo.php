<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'ukk_todolist');

// Ambil tanggal hari ini
$hari_ini = date('Y-m-d');

// Tambah Task
if (isset($_POST['add_task'])) {
    $task = $_POST['task'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    if (!empty($task) && !empty($description) && !empty($priority) && !empty($due_date)) {
        if ($due_date >= $hari_ini) {
            mysqli_query($koneksi, "INSERT INTO tasks (task, description, priority, due_date, status) 
                                    VALUES('$task', '$description', '$priority', '$due_date', '0')");
            echo "<script>alert('Data Berhasil Disimpan');</script>";
        } else {
            echo "<script>alert('Tanggal tidak boleh sebelum hari ini!');</script>";
        }
    } else {
        echo "<script>alert('Semua Kolom Harus Diisi!');</script>";
    }
}

// Menandai Task Selesai
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    mysqli_query($koneksi, "UPDATE tasks SET status=1 WHERE id=$id");
    echo "<script>alert('Tugas Telah Selesai');</script>";
    header('Location: todo.php');
    exit();
}

// Menghapus Task
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM tasks WHERE id=$id");
    echo "<script>alert('Data Berhasil Dihapus');</script>";
    header('Location: todo.php');
    exit();
}

// Ambil Semua Task
$result = mysqli_query($koneksi, "SELECT * FROM tasks ORDER BY status ASC, priority DESC, due_date ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi ToDo List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffeef5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            color: #d63384;
            font-weight: bold;
        }

        form {
            background-color: #fff0f5;
            border: 2px solid #f8bbd0;
            box-shadow: 0 0 10px rgba(255, 192, 203, 0.5);
        }

        label {
            color: #d63384;
            font-weight: 500;
        }

        .btn-primary {
            background-color: #d63384;
            border: none;
        }

        .btn-primary:hover {
            background-color: #c2185b;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #e83e8c;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c2185b;
        }

        table {
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #f8bbd0;
            color: #6d006d;
        }

        tr:nth-child(even) {
            background-color: #fff5fa;
        }

        tr:hover {
            background-color: #ffe0ec;
        }

        .container {
            max-width: 750px;
        }
    </style>
</head>
<body>
    <div class="container mt-2">
        <div class="logout">
            <a href="index.php" style="background-color: #d63384; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px;">Back</a>
        </div>
        <h2 class="text-center">To-Do List</h2>

        <form method="POST" class="border rounded bg-light p-2 mt-3">
            <label class="form-label">Nama Tugas</label>
            <input type="text" name="task" class="form-control" placeholder="Masukkan Tugas Baru" required>

            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Tulis deskripsi tugas..." required></textarea>

            <label class="form-label">Prioritas</label>
            <select name="priority" class="form-control" required>
                <option value="">-- Pilih Prioritas --</option>
                <option value="1">Rendah</option>
                <option value="2">Sedang</option>
                <option value="3">Tinggi</option>
            </select>

            <label class="form-label">Tanggal</label>
            <input type="date" name="due_date" class="form-control" 
                   min="<?php echo $hari_ini; ?>" 
                   value="<?php echo $hari_ini; ?>" 
                   required>

            <button type="submit" class="btn btn-primary w-100 mt-2" name="add_task">Tambah</button>
        </form>

        <hr>

        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tugas</th>
                    <th>Deskripsi</th>
                    <th>Prioritas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['task']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td>
                                <?php
                                if ($row['priority'] == 1) echo "Rendah";
                                else if ($row['priority'] == 2) echo "Sedang";
                                else echo "Tinggi";
                                ?>
                            </td>
                            <td><?php echo $row['due_date']; ?></td>
                            <td>
                                <?php
                                echo $row['status'] == 0 ? "<span class='badge bg-warning text-dark'>Belum Selesai</span>" 
                                                         : "<span class='badge bg-success'>Sudah Selesai</span>";
                                ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if ($row['status'] == 0) { ?>
                                        <a href="?complete=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Selesai</a>
                                    <?php } else { ?>
                                        <button class="btn btn-secondary btn-sm" disabled>Selesai</button>
                                    <?php } ?>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>Tidak Ada Data!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
