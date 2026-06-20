<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Tambah Mahasiswa</h2>

    <?php
    $error = '';
    $success = '';

    if (isset($_POST['simpan'])) {
        $nama = trim($_POST['nama']);
        $nim  = trim($_POST['nim']);
        $id_jurusan = $_POST['id_jurusan'];

        // Cek apakah NIM sudah ada
        $cek = $koneksi->query("SELECT * FROM mahasiswa WHERE nim = '$nim'");

        if ($cek->num_rows > 0) {
            $error = "NIM <strong>$nim</strong> sudah terdaftar. Gunakan NIM yang berbeda.";
        } else {
            $koneksi->query("INSERT INTO mahasiswa (nama, nim, id_jurusan) VALUES ('$nama', '$nim', '$id_jurusan')");
            header("Location: read.php");
            exit;
        }
    }
    ?>

    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" 
                   value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control <?= $error ? 'is-invalid' : '' ?>"
                   value="<?= isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : '' ?>">
            <?php if ($error): ?>
            <div class="invalid-feedback">NIM sudah digunakan.</div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="id_jurusan" class="form-select">
                <?php
                $jurusan = $koneksi->query("SELECT * FROM jurusan");
                while ($row = $jurusan->fetch_assoc()) {
                    echo "<option value='{$row['id_jurusan']}'>{$row['nama_jurusan']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            <a href="read.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>

</body>
</html>