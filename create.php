<?php
include 'koneksi.php';
$nim     = htmlspecialchars($_POST['nim']);
$nama    = htmlspecialchars($_POST['nama']);
$jurusan = htmlspecialchars($_POST['jurus']);
$query = "INSERT INTO data_mahasiswa (nim, nama, jurusan) 
          VALUES ('$nim', '$nama', '$jurusan')";
$koneksiQuery = mysqli_query($koneksi, $query);

if ($koneksiQuery){
    header("Location: read.php");
    exit;
} else {
    echo "Error eksekusi query: " . mysqli_error($koneksi);
}
?>