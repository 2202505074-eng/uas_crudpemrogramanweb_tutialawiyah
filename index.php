<?php
include_once("config.php");
$result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sim Rs - Data Alat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        header { background-color: orange; color: white; padding: 15px; }
        table { width: 80%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: orange; color: white; }
        /* Style tambahan untuk tombol tambah */
        .btn-tambah {
            display: inline-block;
            margin-bottom: 10px;
            padding: 8px 12px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <header>
        <h2>Data Alat Elektromedis</h2>
    </header>
    <br>

    <!-- TOMBOL TAMBAH DATA YANG KITA TAMBAHKAN -->
    <a href="add.php" class="btn-tambah">+ Tambah Alat Baru</a>

    <table>
        <tr class="header">
            <th>Nama Alat</th>
            <th>Tahun</th>
            <th>Merek</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
        <?php
        while($user_data = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$user_data['nama_alat']."</td>";
            echo "<td>".$user_data['tahun']."</td>";
            echo "<td>".$user_data['merek']."</td>";
            echo "<td>".$user_data['lokasi']."</td>";
            echo "<td>
                    <a href='edit.php?id=".$user_data['id']."'>Edit</a> | 
                    <a href='delete.php?id=".$user_data['id']."' onclick='return confirm(\"Yakin ingin menghapus?\")'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

</body>
</html>