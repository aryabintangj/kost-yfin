<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Tambah Penyewa</div>
        <div class="card-body">
            <form method="POST" action="simpan_penyewa.php">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tgl_masuk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Keluar</label>
                    <input type="date" name="tgl_keluar" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Status Pembayaran</label>
                    <select name="status_pembayaran" class="form-select">
                        <option value="dp">DP</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Jumlah DP</label>
                    <input type="number" name="dp" class="form-control" value="0">
                </div>
                <div class="mb-3">
                    <label>Pilih Kamar</label>
                    <select name="id_kamar" class="form-select" required>
                        <?php
                        $kamar = mysqli_query($conn, "SELECT * FROM kamar WHERE status='kosong'");
                        while($row = mysqli_fetch_assoc($kamar)) {
                            echo "<option value='{$row['id_kamar']}'>
                                No {$row['no_kamar']} - " . ucfirst($row['tipe']) . " (Rp " . number_format($row['harga'],0,",",".") . ")
                            </option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
