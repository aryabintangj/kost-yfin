<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <h2 class="text-center mb-4">📋 Dashboard Kost YFIN2</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="tambah_penyewa.php" class="btn btn-primary">+ Tambah Penyewa</a>
    </div>

    <!-- Daftar Penyewa -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">Daftar Penyewa</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th><th>Kamar</th><th>Tipe</th><th>Harga</th>
                        <th>Tgl Masuk</th><th>Tgl Keluar</th>
                        <th>Status Bayar</th><th>DP</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $penyewa = mysqli_query($conn, "SELECT p.*, k.no_kamar, k.tipe, k.harga 
                                                FROM penyewa p 
                                                JOIN kamar k ON p.id_kamar = k.id_kamar");
                while($row = mysqli_fetch_assoc($penyewa)) { ?>
                    <tr>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['no_kamar'] ?></td>
                        <td><?= ucfirst($row['tipe']) ?></td>
                        <td>Rp <?= number_format($row['harga'],0,",",".") ?></td>
                        <td><?= $row['tgl_masuk'] ?></td>
                        <td><?= $row['tgl_keluar'] ?></td>
                        <td>
                            <span class="badge <?= $row['status_pembayaran']=='lunas' ? 'bg-success' : 'bg-warning' ?>">
                                <?= ucfirst($row['status_pembayaran']) ?>
                            </span>
                        </td>
                        <td>Rp <?= number_format($row['dp'],0,",",".") ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Status Kamar -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">Status Kamar</div>
        <div class="card-body">
            <div class="row">
                <?php
                $kamar = mysqli_query($conn, "SELECT * FROM kamar");
                while($row = mysqli_fetch_assoc($kamar)) { ?>
                <div class="col-md-3 mb-3">
                    <div class="card border-<?= $row['status']=='kosong' ? 'success' : 'danger' ?>">
                        <div class="card-body">
                            <h5 class="card-title">Kamar <?= $row['no_kamar'] ?></h5>
                            <p class="card-text">
                                Tipe: <strong><?= ucfirst($row['tipe']) ?></strong><br>
                                Harga: Rp <?= number_format($row['harga'],0,",",".") ?><br>
                                Status: <span class="badge <?= $row['status']=='kosong' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
