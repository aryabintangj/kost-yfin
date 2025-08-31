<?php
include "koneksi.php";

$nama = $_POST['nama'];
$tgl_masuk = $_POST['tgl_masuk'];
$tgl_keluar = $_POST['tgl_keluar'];
$status_pembayaran = $_POST['status_pembayaran'];
$dp = $_POST['dp'];
$id_kamar = $_POST['id_kamar'];

$sql = "INSERT INTO penyewa (nama, tgl_masuk, tgl_keluar, status_pembayaran, dp, id_kamar)
        VALUES ('$nama','$tgl_masuk','$tgl_keluar','$status_pembayaran','$dp','$id_kamar')";

if (mysqli_query($conn, $sql)) {
    mysqli_query($conn, "UPDATE kamar SET status='terisi' WHERE id_kamar='$id_kamar'");
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
