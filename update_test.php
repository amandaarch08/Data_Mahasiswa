<?php include 'koneksi.php';
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Mahasiswa</h2>
    <form method="post">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" value="<?= $data['nim'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jurusan</label>
            <select name="id_jurusan" class="form-select">
                <?php
                $jurusan = $koneksi->query("SELECT * FROM jurusan");
                while ($j = $jurusan->fetch_assoc()) {
                    $selected = ($j['id_jurusan'] == $data['id_jurusan']) ? 'selected' : '';
                    echo "<option value='{$j['id_jurusan']}' $selected>{$j['nama_jurusan']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="read.php" class="btn btn-secondary">Kembali</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nama       = $_POST['nama'];
        $nim        = $_POST['nim'];
        $id_jurusan = $_POST['id_jurusan'];

        $cek = $koneksi->query("SELECT * FROM mahasiswa WHERE nim = '$nim' AND id_mahasiswa != $id");
        if ($cek->num_rows > 0) {
            echo "<div class='alert alert-danger mt-3'>NIM sudah digunakan mahasiswa lain.</div>";
        } else {
            $koneksi->query("UPDATE mahasiswa SET nama='$nama', nim='$nim', id_jurusan='$id_jurusan' WHERE id_mahasiswa=$id");
            echo "<script>location='read.php';</script>";
        }
    }
    ?>
</body>
</html>