<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-plus-circle"></i> Form Input Buku Baru
                    </h4>
                </div>

                <div class="card-body">

<?php
$success = '';
$errors = [];

$judul = '';
$kategori = '';
$pengarang = '';
$penerbit = '';
$tahun = '';
$harga = '';
$stok = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = trim(htmlspecialchars($_POST['judul'] ?? ''));
    $kategori = trim($_POST['kategori'] ?? '');
    $pengarang = trim(htmlspecialchars($_POST['pengarang'] ?? ''));
    $penerbit = trim(htmlspecialchars($_POST['penerbit'] ?? ''));
    $tahun = trim($_POST['tahun'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    $stok = trim($_POST['stok'] ?? '');

    // Validasi Judul
    if (empty($judul)) {
        $errors[] = "Judul buku wajib diisi";
    } elseif (strlen($judul) < 3) {
        $errors[] = "Judul minimal 3 karakter";
    }

    // Validasi Kategori
    if (empty($kategori)) {
        $errors[] = "Kategori wajib diisi";
    }

    // Validasi Pengarang
    if (empty($pengarang)) {
        $errors[] = "Pengarang wajib diisi";
    }

    // Validasi Penerbit
    if (empty($penerbit)) {
        $errors[] = "Penerbit wajib diisi";
    }

    // Validasi Tahun
    if (empty($tahun)) {
        $errors[] = "Tahun terbit wajib diisi";
    } elseif (!is_numeric($tahun)) {
        $errors[] = "Tahun harus berupa angka";
    } elseif ($tahun < 1900 || $tahun > date('Y')) {
        $errors[] = "Tahun tidak valid (1900 - " . date('Y') . ")";
    }

    // Validasi Harga
    if (empty($harga)) {
        $errors[] = "Harga wajib diisi";
    } elseif (!is_numeric($harga)) {
        $errors[] = "Harga harus berupa angka";
    } elseif ($harga < 10000) {
        $errors[] = "Harga minimal Rp 10.000";
    }

    // Validasi Stok
    if ($stok === '') {
        $errors[] = "Stok wajib diisi";
    } elseif (!is_numeric($stok)) {
        $errors[] = "Stok harus berupa angka";
    } elseif ($stok < 0) {
        $errors[] = "Stok tidak boleh negatif";
    }

    // Jika tidak ada error
    if (count($errors) == 0) {
        $success = "Data buku berhasil disimpan!";

        // reset form
        $judul = $kategori = $pengarang = $penerbit = $tahun = $harga = $stok = '';
    }
}
?>

<!-- SUCCESS -->
<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i> <?= $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ERROR -->
<?php if (count($errors) > 0): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <h6><i class="bi bi-exclamation-triangle"></i> Terdapat kesalahan:</h6>
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
            <li><?= $error; ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
    <label class="form-label">Judul Buku *</label>
    <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($judul); ?>">
</div>

<div class="mb-3">
    <label class="form-label">Kategori *</label>
    <select class="form-select" name="kategori">
        <option value="">-- Pilih Kategori --</option>
        <option <?= ($kategori=='Programming')?'selected':''; ?>>Programming</option>
        <option <?= ($kategori=='Database')?'selected':''; ?>>Database</option>
        <option <?= ($kategori=='Web Design')?'selected':''; ?>>Web Design</option>
        <option <?= ($kategori=='Networking')?'selected':''; ?>>Networking</option>
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Pengarang *</label>
        <input type="text" class="form-control" name="pengarang" value="<?= htmlspecialchars($pengarang); ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label>Penerbit *</label>
        <input type="text" class="form-control" name="penerbit" value="<?= htmlspecialchars($penerbit); ?>">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Tahun *</label>
        <input type="number" class="form-control" name="tahun" value="<?= $tahun; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label>Harga *</label>
        <input type="number" class="form-control" name="harga" value="<?= $harga; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label>Stok *</label>
        <input type="number" class="form-control" name="stok" value="<?= $stok; ?>">
    </div>
</div>

<button class="btn btn-primary w-100">
    <i class="bi bi-save"></i> Simpan
</button>

</form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>