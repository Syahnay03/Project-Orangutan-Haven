<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/koneksi.php';
/** @var mysqli $conn */

$pesan = '';

if (isset($_POST['simpan_materi'])) {
    $halaman = mysqli_real_escape_string($conn, $_POST['halaman']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $gambar = '';
    if ($_FILES['gambar']['name'] != '') {
        $gambar = time() . '_' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $gambar);
    }

    $sql = "INSERT INTO materi (halaman, judul, deskripsi, isi, gambar) VALUES ('$halaman', '$judul', '$deskripsi', '$isi', '$gambar')";
    if (mysqli_query($conn, $sql)) {
        $pesan = "Materi berhasil disimpan.";
    } else {
        $pesan = "Gagal menyimpan materi: " . mysqli_error($conn);
    }
}

$data_materi = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Materi - Orangutan Haven</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-2 mb-4 border-bottom">
                <h2 class="h3 fw-bold">Manajemen Data Materi</h2>
            </div>

            <?php if ($pesan != '') : ?>
                <div class="alert alert-success shadow-sm"><?= $pesan; ?></div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 fw-bold">Input Materi Konten</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Halaman Penempatan</label>
                            <select name="halaman" class="form-select" required>
                                <option value="">-- Pilih Halaman --</option>
                                <option value="index">Beranda</option>
                                <option value="lingkungan">Lingkungan</option>
                                <option value="kesehatan">Kesehatan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Konten</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Isi Materi Lengkap</label>
                            <textarea name="isi" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Upload Gambar Pendukung</label>
                            <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png">
                        </div>
                        <button type="submit" name="simpan_materi" class="btn btn-success fw-bold px-4">Simpan Materi</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 fw-bold">Data Tabel Materi</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="ps-3">No</th>
                                    <th width="15%">Gambar</th>
                                    <th width="15%">Halaman</th>
                                    <th width="25%">Judul</th>
                                    <th width="40%">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($data_materi)) : ?>
                                <tr>
                                    <td class="ps-3"><?= $no++; ?></td>
                                    <td>
                                        <?php if ($row['gambar'] != '') : ?>
                                            <img src="uploads/<?= $row['gambar']; ?>" width="90" class="img-thumbnail shadow-sm">
                                        <?php else : ?>
                                            <span class="badge bg-secondary">No Image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-opacity-75 bg-success text-dark fw-bold"><?= $row['halaman']; ?></span></td>
                                    <td><strong><?= htmlspecialchars($row['judul']); ?></strong></td>
                                    <td class="text-truncate" style="max-width: 250px;"><?= htmlspecialchars($row['deskripsi']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>