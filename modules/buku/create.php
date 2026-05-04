<?php
$page_title = "Tambah Buku Baru";
require_once '../../config/database.php';
require_once '../../includes/header.php';

// inisialisasi variabel
$errors = [];
$kode_buku = '';
$judul = '';
$kategori = '';
$pengarang = '';
$penerbit = '';
$tahun = '';
$isbn = '';
$harga = '';
$stok = '';
$deskripsi = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kode_buku  = sanitize($_POST['kode_buku']);
    $judul = sanitize($_POST['judul']);
    $kategori = sanitize($_POST['kategori']);
    $pengarang = sanitize($_POST['pengarang']);
    $penerbit = sanitize($_POST['penerbit']);
    $tahun = (int)$_POST['tahun'];
    $isbn = sanitize($_POST['isbn']);
    $harga = (float)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $deskripsi = sanitize($_POST['deskripsi']);

    // Validasi
    if (empty($kode_buku)) {
        $errors[] = "Kode buku wajib diisi";
    }

    if (empty($judul)) {
        $errors[] = "Judul buku wajib diisi";
    } elseif (strlen($judul) < 3) {
        $errors[] = "Judul minimal 3 karakter";
    }

    if (empty($kategori)) {
        $errors[] = "Kategori wajib dipilih";
    }

    if (empty($pengarang)) {
        $errors[] = "Pengarang wajib diisi";
    }

    if (empty($penerbit)) {
        $errors[] = "Penerbit wajib diisi";
    }

    if (empty($tahun) || $tahun < 1990 || $tahun > date('Y')) {
        $errors[] = "Tahun tidak valid";
    }

    if ($harga < 0) {
        $errors[] = "Harga tidak boleh negatif";
    }

    if ($stok < 0) {
        $errors[] = "Stok tidak boleh negatif";
    }

    // Cek duplikat
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id_buku FROM buku WHERE kode_buku = ?");
        $stmt->bind_param("s", $kode_buku);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Kode buku sudah digunakan";
        }
        $stmt->close();
    }

    // Insert data
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO buku 
        (kode_buku, judul, kategori, pengarang, penerbit, tahun_terbit, isbn, harga, stok, deskripsi) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssssissis",
            $kode_buku,
            $judul,
            $kategori,
            $pengarang,
            $penerbit,
            $tahun,
            $isbn,
            $harga,
            $stok,
            $deskripsi
        );

        if ($stmt->execute()) {
            $stmt->close();
            closeConnection();
            header("Location: index.php?success=" . urlencode("Buku '$judul' berhasil ditambahkan"));
            exit();
        } else {
            $errors[] = "Error database: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>