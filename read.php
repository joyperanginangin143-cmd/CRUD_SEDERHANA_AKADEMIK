<?php
include 'koneksi.php';

$query = "SELECT * FROM data_mahasiswa ORDER BY id DESC";
$koneksiQuery = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <a href="form.php">Isi data baru + </a>  
    <br><br>
    <table border="2" cellpadding="20" cellspacing="2">
        <tr>
            <th>No</th>
            <th>Nim</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>


        <?php
        if (mysqli_num_rows($koneksiQuery) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($koneksiQuery)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                 echo "<td>" . $row["nim"] . "</td>";
                echo "<td>" . $row["nama"] . "</td>";
                echo "<td>" . $row["jurusan"] . "</td>";
                echo "<td>
                <a href='update.php?id=" . $row['id'] . "'> Update </a> ||
                <a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Yakin menghapus data ini?\")'> Delete </a>
                    </td>";
                echo "</tr>";
            }
        } else {
            echo "Data masih kosong";
        }
        ?>
    </table>
    
</body>

</html>