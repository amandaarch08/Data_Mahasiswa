<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <!--<link rel="stylesheet" type="text/css" href="assets/dist/css/bootstrap.min.css">-->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-3">Data Mahasiswa</h2>
    <a href="create.php" class="btn btn-primary mb-3">Tambah Mahasiswa</a>
	<a href="logout.php" class="btn btn-primary mb-3">Logout</a>
    <table class="table table-bordered">
        <thead>
            <tr><th>No</th><th>Nama</th><th>NIM</th><th>Jurusan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $result = $koneksi->query("SELECT m.*, j.nama_jurusan FROM mahasiswa m JOIN jurusan j ON m.id_jurusan = j.id_jurusan");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>$no</td>
                <td>{$row['nama']}</td>
                <td>{$row['nim']}</td>
                <td>{$row['nama_jurusan']}</td>
                <td>
                    <a href='update_test.php?id={$row['id_mahasiswa']}' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='delete.php?id={$row['id_mahasiswa']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                </td>
            </tr>";
            $no++;
        }
        ?>
        </tbody>
    </table>
</body>
</html>
