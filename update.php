<?php
include 'koneksi.php';
// kita ingin mengupdate data mahasiswa dengan id = 1
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id     = $_POST['id'];
    $nim     = htmlspecialchars($_POST['nim']);
    $nama    = htmlspecialchars($_POST['nm']);
    $jurusan = htmlspecialchars($_POST['jurus']);

    $query = "UPDATE data_mahasiswa SET nim = '$nim', nama = '$nama', jurusan = '$jurusan' WHERE id = '$id'";
    $koneksiQuery = mysqli_query($koneksi, $query);

    if ($koneksiQuery){
        header("Location: read.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
    } else{
        // / Jika diakses dari tombol Update di read.php (Metode GET), tampilkan form
        if(isset($_GET['id'])){
            $id = $_GET['id'];    
            $query = "SELECT * FROM data_mahasiswa WHERE id = '$id'";
            $koneksiQuery = mysqli_query($koneksi, $query);
            $row = mysqli_fetch_assoc($koneksiQuery);
            // mengambil satu baris dari kueri database dan mengubahnya jadi array asosiatif
        }else{
            header("Location : read.php");
        }
}

// Jika diakses dari tombol Update di halaman tampil.php (metode GET)
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "SELECT * FROM data_mahasiswa WHERE id = '$id'";
    $koneksiQuery = mysqli_query($koneksi, $query);
    if($koneksiQuery){
        $row = mysqli_fetch_assoc($koneksiQuery);
    }else{
        echo "Data ridak ditemukan";
        exit();
    }
}else{
    header("Location : read.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="update.php">
        <!-- Harus ada kode program id ini karena-->
         <!-- Input hidden untuk membawa ID data yang akan diupdate -->
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        
        Nim :<br>
        <input type="text" name="nim" value="<?php echo $row['nim']; ?>"required><br><br>
        
        Nama :<br>
        <input type="text" name="nm" value="<?php echo $row['nama']; ?>" required><br><br>
        
       
        Jurusan : <br>
        <input type="text" name="jurus" value="<?php echo $row['jurusan']; ?>"required><br><br>
        <button type="submit">Simpan perubahan</button>
</form>
</body>
</html>
