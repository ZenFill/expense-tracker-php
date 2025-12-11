<?php
include 'db.php';

// --- LOGIC: MENAMBAH DATA ---
if (isset($_POST['submit'])) {
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $date = $_POST['date'];

    $query = "INSERT INTO transactions (type, category, amount, description, date) 
              VALUES ('$type', '$category', '$amount', '$description', '$date')";
    mysqli_query($conn, $query);

    // Refresh halaman agar data muncul
    header("Location: index.php");
}

// --- LOGIC: MENGHAPUS DATA ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM transactions WHERE id = $id");
    header("Location: index.php");
}

// --- LOGIC: MENGAMBIL DATA & MENGHITUNG SALDO ---
$result = mysqli_query($conn, "SELECT * FROM transactions ORDER BY date DESC");

// Hitung Pemasukan & Pengeluaran
$total_pemasukan_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM transactions WHERE type='pemasukan'");
$total_pemasukan = mysqli_fetch_assoc($total_pemasukan_query)['total'] ?? 0;

$total_pengeluaran_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM transactions WHERE type='pengeluaran'");
$total_pengeluaran = mysqli_fetch_assoc($total_pengeluaran_query)['total'] ?? 0;

$saldo = $total_pemasukan - $total_pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="text-center mb-4">💰 Dompet Saya</h2>

        <div class="row mb-4 text-center">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Pemasukan</div>
                    <div class="card-body">
                        <h4 class="card-title">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-header">Pengeluaran</div>
                    <div class="card-body">
                        <h4 class="card-title">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Saldo Saat Ini</div>
                    <div class="card-body">
                        <h4 class="card-title">Rp <?= number_format($saldo, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Tambah Transaksi Baru</div>
            <div class="card-body">
                <form action="" method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Jenis</label>
                        <select name="type" class="form-select">
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Kategori</label>
                        <input type="text" name="category" class="form-control" placeholder="Contoh: Makan, Gaji" required>
                    </div>
                    <div class="col-md-3">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="amount" class="form-control" placeholder="0" required>
                    </div>
                    <div class="col-12">
                        <label>Deskripsi (Opsional)</label>
                        <input type="text" name="description" class="form-control" placeholder="Keterangan tambahan">
                    </div>
                    <div class="col-12">
                        <button type="submit" name="submit" class="btn btn-primary w-100">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Riwayat Transaksi</div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $row['date'] ?></td>
                                <td>
                                    <span class="badge <?= $row['type'] == 'pemasukan' ? 'bg-success' : 'bg-danger' ?>">
                                        <?= ucfirst($row['type']) ?>
                                    </span>
                                </td>
                                <td><?= $row['category'] ?></td>
                                <td><?= $row['description'] ?></td>
                                <td>Rp <?= number_format($row['amount'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>