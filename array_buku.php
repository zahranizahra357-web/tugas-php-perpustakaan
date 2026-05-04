<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Data Buku</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (FIXED) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
<div class="container mt-5">

    <h1 class="mb-4">
        <i class="bi bi-book"></i> Array Data Buku Perpustakaan
    </h1>

    <?php
    $judul_buku = [
        "Pemrograman untuk pemula",
        "Mastering MySQL Database",
        "Laravel Framework Advanced",
        "JavaScript Fundamentals",
        "Web Design Principles"
    ];
    ?>

    <!-- ARRAY INDEXED -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5>1. Array Indexed</h5>
        </div>
        <div class="card-body">

            <p>Total Buku: <?php echo count($judul_buku); ?></p>

            <ol>
                <?php foreach ($judul_buku as $judul): ?>
                    <li><?php echo $judul; ?></li>
                <?php endforeach; ?>
            </ol>

            <ul>
                <li>Buku pertama: <?php echo $judul_buku[0]; ?></li>
                <li>Buku ketiga: <?php echo $judul_buku[2]; ?></li>
                <li>Buku terakhir: <?php echo $judul_buku[count($judul_buku)-1]; ?></li>
            </ul>

        </div>
    </div>

    <?php
    $buku1 = [
        "kode" => "BK-001",
        "judul" => "Pemrograman PHP untuk Pemula",
        "kategori" => "Programming",
        "pengarang" => "Budi Raharjo",
        "penerbit" => "Informatika",
        "tahun" => "2023",
        "isbn" => "978-602-1234-56-7",
        "harga" => 75000,
        "stok" => 10,
        "bahasa" => "Indonesia"
    ];
    ?>

    <!-- ARRAY ASSOCIATIVE -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5>2. Array Associative</h5>
        </div>

        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th>Kode</th>
                    <td><?php echo $buku1["kode"]; ?></td>
                </tr>
                <tr>
                    <th>Judul</th>
                    <td><?php echo $buku1["judul"]; ?></td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td><?php echo $buku1["kategori"]; ?></td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp <?php echo number_format($buku1["harga"],0,',','.'); ?></td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td><?php echo $buku1["stok"]; ?></td>
                </tr>
            </table>
        </div>
    </div>

    <?php
    $buku_list = [
        ["kode"=>"BK-001","judul"=>"PHP Pemula","kategori"=>"Programming","pengarang"=>"Budi","tahun"=>2023,"harga"=>75000,"stok"=>10],
        ["kode"=>"BK-002","judul"=>"MySQL","kategori"=>"Database","pengarang"=>"Andi","tahun"=>2022,"harga"=>95000,"stok"=>5]
    ];
    ?>

    <!-- MULTI ARRAY -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5>3. Multidimensional Array</h5>
        </div>

        <div class="card-body">
            <table class="table table-striped">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Harga</th>
                </tr>

                <?php $no=1; ?>
                <?php foreach ($buku_list as $buku): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $buku["judul"]; ?></td>
                    <td><?php echo $buku["harga"]; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

</div>
</body>
</html>