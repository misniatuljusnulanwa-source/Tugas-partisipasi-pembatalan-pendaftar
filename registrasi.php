<?php 
//set session
session_start();
require_once __DIR__ . "/../fungsi.php";

$errorMessage = '';
$username = $_SESSION['username'] ?? '';
$editMode = isset($_GET['edit']) && $_GET['edit'] == '1';
$deleteMode = isset($_GET['hapus']) && $_GET['hapus'] == '1';
$hasRegistration = function_exists('cekRegistrasi') && cekRegistrasi($username) > 0;
$editData = null;

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
    exit;
}else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    exit;
}

if($deleteMode){
    if(hapusPendaftaran($username) > 0){
        echo "<script>
                alert('Data registrasi berhasil dihapus.');
                document.location.href = 'registrasi.php';
              </script>";
        exit;
    }
    $errorMessage = 'Gagal menghapus data registrasi. Silakan coba lagi.';
}

if($hasRegistration){
    $dataPendaftar = tampilPendaftar($username);
    if(!empty($dataPendaftar[0])){
        $editData = $dataPendaftar[0];
    }
}

if(isset($_POST['tbl_registrasi'])){
    $formData = $_POST;
    $formData['username'] = $username;

    if(!empty($formData['idRegis'])){
        if(updateRegistrasi($formData) > 0){
            echo "<script>
                    alert('Data registrasi berhasil diperbarui.');
                    document.location.href = 'registrasi.php';
                  </script>";
            exit;
        }
        $errorMessage = 'Gagal memperbarui data registrasi. Silakan coba lagi.';
    } else {
        if(registrasi($formData) > 0){
            echo "<script>
                    alert('Data registrasi berhasil disimpan.');
                    document.location.href = 'index.php';
                  </script>";
            exit;
        }
        $errorMessage = 'Gagal menyimpan data registrasi. Silakan coba lagi.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRASI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 45%, #c084fc 100%);
            min-height: 100vh;
            color: #fdf4ff;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #2e1065 0%, #4c1d95 100%) !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            min-height: 72px;
        }

        .navbar-custom .navbar-brand {
            padding-top: 0.35rem;
            padding-bottom: 0.35rem;
        }

        .navbar-custom .nav-link {
            color: #fdf4ff !important;
            transition: color 0.3s ease;
            padding: 0.8rem 1rem;
        }

        .navbar-custom .nav-link:hover {
            color: #ede9fe !important;
        }

        .container {
            max-width: 980px;
            margin: 24px auto;
            padding: 24px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            font-size: 32px;
        }

        .page-header p {
            margin: 0;
            color: #eef2ff;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.18);
            backdrop-filter: blur(8px);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-grid-full {
            grid-column: 1 / -1;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field-group label {
            font-weight: 600;
            color: #f8fafc;
        }

        input[type="text"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 10px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: #111827;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .radio-group {
            display: flex;
            gap: 18px;
            align-items: center;
        }

        .submit-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        input[type="submit"] {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            background: #4f46e5;
            color: #ffffff;
            font-size: 15px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #4338ca;
        }

        .note {
            margin-bottom: 20px;
            color: #eef2ff;
        }

        .alert {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #fee2e2;
            color: #b91c1c;
        }

        .data-card {
            background: rgba(255, 255, 255, 0.95);
            color: #111827;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
        }

        .data-card h2 {
            margin-bottom: 18px;
            font-size: 24px;
            color: #4c1d95;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 20px;
        }

        .data-item {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .data-item strong {
            display: block;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .data-section {
            margin-top: 18px;
        }

        .data-section h3 {
            font-size: 18px;
            margin-bottom: 12px;
            color: #312e81;
        }

        @media (max-width: 700px) {
            .data-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="./index.php">ASPMB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="./index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./registrasi.php">Registrasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./dokumen.php">Dokumen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./kelulusan.php">Kelulusan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
    <div class="container">
        <header class="page-header">
            <h1>ayo REGISTRASI</h1>
            <p>Selamat Datang <strong><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        </header>

        <section class="form-card">
            <p class="note">Silahkan isi biodata anda dengan lengkap.</p>
            <?php if(!empty($errorMessage)): ?>
                <div class="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if(!$hasRegistration || $editMode): ?>

            <form action="" method="POST">
                <input type="hidden" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="idRegis" value="<?= htmlspecialchars($editData['idRegis'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-grid">
                    <div class="field-group">
                        <label for="namaDepan">Nama Depan</label>
                        <input type="text" name="namaDepan" id="namaDepan" value="<?= htmlspecialchars($editData['namaDepan'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field-group">
                        <label for="namaBelakang">Nama Belakang</label>
                        <input type="text" name="namaBelakang" id="namaBelakang" value="<?= htmlspecialchars($editData['namaBelakang'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field-group">
                        <label for="tempatLahir">Tempat Lahir</label>
                        <input type="text" name="tempatLahir" id="tempatLahir" value="<?= htmlspecialchars($editData['tempatLahir'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field-group">
                        <label for="tglLahir">Tanggal Lahir</label>
                        <input type="date" name="tglLahir" id="tglLahir" value="<?= htmlspecialchars($editData['tglLahir'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field-group form-grid-full">
                        <label>Jenis Kelamin</label>
                        <div class="radio-group">
                            <label><input type="radio" name="jenisKelamin" value="Laki-laki" <?= (($editData['jenisKelamin'] ?? '') === 'Laki-laki') ? 'checked' : '' ?> required> Laki-laki</label>
                            <label><input type="radio" name="jenisKelamin" value="Perempuan" <?= (($editData['jenisKelamin'] ?? '') === 'Perempuan') ? 'checked' : '' ?> required> Perempuan</label>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="nisn">NISN</label>
                        <input type="text" name="nisn" id="nisn" maxlength="10" value="<?= htmlspecialchars($editData['nisn'] ?? $editData['NISN'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field-group">
                        <label for="agama">Agama</label>
                        <select name="agama" id="agama" required>
                            <option value="">Pilih salah satu</option>
                            <option value="Islam" <?= (($editData['agama'] ?? '') === 'Islam') ? 'selected' : '' ?>>Islam</option>
                            <option value="Hindu" <?= (($editData['agama'] ?? '') === 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                            <option value="Protestan" <?= (($editData['agama'] ?? '') === 'Protestan') ? 'selected' : '' ?>>Protestan</option>
                            <option value="Katholik" <?= (($editData['agama'] ?? '') === 'Katholik') ? 'selected' : '' ?>>Katholik</option>
                            <option value="Budha" <?= (($editData['agama'] ?? '') === 'Budha') ? 'selected' : '' ?>>Budha</option>
                        </select>
                    </div>

                    <div class="field-group form-grid-full">
                        <label for="sekolahAsal">Asal Sekolah</label>
                        <input type="text" name="sekolahAsal" id="sekolahAsal" value="<?= htmlspecialchars($editData['sekolahAsal'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="field-group form-grid-full">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" required><?= htmlspecialchars($editData['alamat'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="field-group form-grid-full">
                        <label for="telpon">Telpon/WA</label>
                        <input type="text" name="telpon" id="telpon" value="<?= htmlspecialchars($editData['telpon'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                     
                    <!-- DATA ORANG TUA -->
<div class="form-grid-full">
    <hr>
    <h2>Data Orang Tua</h2>
</div>

<div class="field-group">
    <label for="namaAyah">Nama Ayah</label>
    <input type="text" name="namaAyah" id="namaAyah" value="<?= htmlspecialchars($editData['namaAyah'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
</div>

<div class="field-group">
    <label for="pekerjaanAyah">Pekerjaan Ayah</label>
    <input type="text" name="pekerjaanAyah" id="pekerjaanAyah" value="<?= htmlspecialchars($editData['pekerjaanAyah'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
</div>

<div class="field-group">
    <label for="penghasilanAyah">Penghasilan Ayah</label>
    <input type="text" name="penghasilanAyah" id="penghasilanAyah" value="<?= htmlspecialchars($editData['penghasilanAyah'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
</div>

<div class="field-group">
    <label for="namaIbu">Nama Ibu</label>
    <input type="text" name="namaIbu" id="namaIbu" value="<?= htmlspecialchars($editData['namaIbu'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
</div>

<div class="field-group">
    <label for="pekerjaanIbu">Pekerjaan Ibu</label>
    <input type="text" name="pekerjaanIbu" id="pekerjaanIbu" value="<?= htmlspecialchars($editData['pekerjaanIbu'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
</div>

<div class="field-group">
    <label for="penghasilanIbu">Penghasilan Ibu</label>
    <input type="text" name="penghasilanIbu" id="penghasilanIbu" value="<?= htmlspecialchars($editData['penghasilanIbu'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
</div>
                    <div class="submit-row form-grid-full">
                        <input type="submit" name="tbl_registrasi" value="<?= $editMode ? 'Simpan Perubahan' : 'Registrasi' ?>">
                    </div>
                </div>
            </form>

            <?php else:
                $dataPendaftar = tampilPendaftar($username);
            ?>
                <div class="data-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:8px; flex-wrap:wrap;">
                        <h2 style="margin:0;">Data Registrasi Anda</h2>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <a href="registrasi.php?edit=1" class="btn btn-outline-primary btn-sm">Edit Data</a>
                            <a href="registrasi.php?hapus=1" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data pendaftaran ini?');">Hapus Data</a>
                        </div>
                    </div>
                    <?php if(!empty($dataPendaftar)): ?>
                        <?php foreach($dataPendaftar as $pendaftar): ?>
                            <div class="data-section">
                                <h3>Data Pribadi</h3>
                                <div class="data-grid">
                                    <div class="data-item"><strong>Nama Depan</strong><?= htmlspecialchars($pendaftar['namaDepan'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Nama Belakang</strong><?= htmlspecialchars($pendaftar['namaBelakang'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Tempat Lahir</strong><?= htmlspecialchars($pendaftar['tempatLahir'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Tanggal Lahir</strong><?= htmlspecialchars($pendaftar['tglLahir'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Jenis Kelamin</strong><?= htmlspecialchars($pendaftar['jenisKelamin'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>NISN</strong><?= htmlspecialchars($pendaftar['nisn'] ?? $pendaftar['NISN'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Agama</strong><?= htmlspecialchars($pendaftar['agama'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Asal Sekolah</strong><?= htmlspecialchars($pendaftar['sekolahAsal'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item" style="grid-column: 1 / -1;"><strong>Alamat</strong><?= nl2br(htmlspecialchars($pendaftar['alamat'] ?? '', ENT_QUOTES, 'UTF-8')) ?></div>
                                    <div class="data-item" style="grid-column: 1 / -1;"><strong>Telpon/WA</strong><?= htmlspecialchars($pendaftar['telpon'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>

                            <div class="data-section">
                                <h3>Data Orang Tua</h3>
                                <div class="data-grid">
                                    <div class="data-item"><strong>Nama Ayah</strong><?= htmlspecialchars($pendaftar['namaAyah'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Pekerjaan Ayah</strong><?= htmlspecialchars($pendaftar['pekerjaanAyah'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Penghasilan Ayah</strong><?= htmlspecialchars($pendaftar['penghasilanAyah'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Nama Ibu</strong><?= htmlspecialchars($pendaftar['namaIbu'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Pekerjaan Ibu</strong><?= htmlspecialchars($pendaftar['pekerjaanIbu'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="data-item"><strong>Penghasilan Ibu</strong><?= htmlspecialchars($pendaftar['penghasilanIbu'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Anda sudah mengisi formulir.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>

</html>