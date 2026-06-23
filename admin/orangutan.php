<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/koneksi.php';
/** @var mysqli $conn */

$pesan_orangutan = '';

if (isset($_POST['simpan_orangutan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal_penyelamatan = mysqli_real_escape_string($conn, $_POST['tanggal_penyelamatan']);
    $tahun_lahir = mysqli_real_escape_string($conn, $_POST['tahun_lahir']);
    $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $habitat = mysqli_real_escape_string($conn, $_POST['habitat']);
    $makanan = mysqli_real_escape_string($conn, $_POST['makanan']);
    $umur = mysqli_real_escape_string($conn, $_POST['umur']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $sumber = mysqli_real_escape_string($conn, $_POST['sumber']);

    $gambar_orangutan = '';
    if ($_FILES['gambar_orangutan']['name'] != '') {
        $gambar_orangutan = time() . '_' . $_FILES['gambar_orangutan']['name'];
        move_uploaded_file($_FILES['gambar_orangutan']['tmp_name'], 'uploads/' . $gambar_orangutan);
    }

    $sql_orangutan = "INSERT INTO orangutan (nama, jenis_kelamin, tanggal_penyelamatan, tahun_lahir, kondisi, habitat, makanan, umur, deskripsi, gambar, sumber) 
                      VALUES ('$nama', '$jenis_kelamin', '$tanggal_penyelamatan', '$tahun_lahir', '$kondisi', '$habitat', '$makanan', '$umur', '$deskripsi', '$gambar_orangutan', '$sumber')";

    if (mysqli_query($conn, $sql_orangutan)) {
        $pesan_orangutan = "Data Orangutan berhasil disimpan.";
    } else {
        $pesan_orangutan = "Gagal menyimpan data orangutan: " . mysqli_error($conn);
    }
}

$data_orangutan = mysqli_query($conn, "SELECT * FROM orangutan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Orangutan - Orangutan Haven</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-2 mb-4 border-bottom">
                <h2 class="h3 fw-bold">Manajemen Profil Orangutan</h2>
            </div>

            <?php if ($pesan_orangutan != '') : ?>
                <div class="alert alert-info shadow-sm"><?= $pesan_orangutan; ?></div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold">Input Registrasi Profil Orangutan</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nama Orangutan</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="Jantan">Jantan</option>
                                    <option value="Betina">Betina</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Tanggal Penyelamatan</label>
                                <input type="text" name="tanggal_penyelamatan" class="form-control" placeholder="30 Mei 2016" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Tahun Lahir</label>
                                <input type="text" name="tahun_lahir" class="form-control" placeholder="1996" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Estimasi Umur</label>
                                <input type="text" name="umur" class="form-control" placeholder="±27 tahun" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kondisi Fisik / Penyakit / Trauma</label>
                            <input type="text" name="kondisi" class="form-control" placeholder="Trauma berat / Buta total" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Asal Wilayah / Habitat</label>
                                <input type="text" name="habitat" class="form-control" placeholder="Hutan Sumatera" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Konsumsi Makanan</label>
                                <input type="text" name="makanan" class="form-control" placeholder="Buah, daun, serangga" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kisah & Deskripsi Penyelamatan</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Link Sumber URL</label>
                                <input type="url" name="sumber" class="form-control" placeholder="https://orangutanhaven.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Foto Dokumen</label>
                                <input type="file" name="gambar_orangutan" class="form-control" accept=".jpg,.jpeg,.png">
                            </div>
                        </div>

                        <button type="submit" name="simpan_orangutan" class="btn btn-dark fw-bold px-4">Simpan Profil Orangutan</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold">Data Registrasi Orangutan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="ps-3">No</th>
                                    <th width="12%">Foto</th>
                                    <th width="18%">Nama Satwa</th>
                                    <th width="25%">Kondisi Masuk</th>
                                    <th width="20%">Umur & Kelamin</th>
                                    <th width="20%">Habitat Asal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no_o = 1; while ($row_o = mysqli_fetch_assoc($data_orangutan)) : ?>
                                <tr>
                                    <td class="ps-3"><?= $no_o++; ?></td>
                                    <td>
                                        <?php if ($row_o['gambar'] != '') : ?>
                                            <img src="uploads/<?= $row_o['gambar']; ?>" width="80" class="img-thumbnail shadow-sm">
                                        <?php else : ?>
                                            <span class="badge bg-secondary">No Photo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= htmlspecialchars($row_o['nama']); ?></strong></td>
                                    <td><span class="text-danger fw-semibold"><?= htmlspecialchars($row_o['kondisi']); ?></span></td>
                                    <td><?= htmlspecialchars($row_o['umur']); ?> (<span class="text-muted"><?= $row_o['jenis_kelamin']; ?></span>)</td>
                                    <td><?= htmlspecialchars($row_o['habitat']); ?></td>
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