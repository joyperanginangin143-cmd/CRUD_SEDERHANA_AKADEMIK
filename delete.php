<?php
include_once 'koneksi.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM data_mahasiswa WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: read.php");
        // Adanya spasi, membuat browser tidak melakukan redirect dan hanya menampilkan layar kosong.
        exit();
    } else {
        echo "Data gagal dihapus " . mysqli_error($koneksi);
    }
} else {
    header("Location: read.php");
}
?>