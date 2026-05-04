<?php
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Koneksi Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (optional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Test Koneksi Database</h4>
            </div>

            <div class="card-body">
                <?php
                // Cek koneksi
                if ($conn) {
                    echo '<div class="alert alert-success">';
                    echo '<h5><i class="bi bi-check-circle"></i> Koneksi Database Berhasil</h5>';
                    echo '<p><strong>Server:</strong> ' . DB_SERVER . '</p>';
                    echo '<p><strong>Database:</strong> ' . DB_NAME . '</p>';
                    echo '<p><strong>Charset:</strong> ' . $conn->character_set_name() . '</p>';
                    echo '</div>';

                    // Test query
                    $result = $conn->query("SELECT COUNT(*) as total FROM buku");

                    if ($result) {
                        $row = $result->fetch_assoc();
                        echo '<div class="alert alert-info">';
                        echo '<p><strong>Total Buku di Database:</strong> ' . $row['total'] . '</p>';
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-danger">';
                        echo '<p><strong>Error Query:</strong> ' . $conn->error . '</p>';
                        echo '</div>';
                    }

                } else {
                    echo '<div class="alert alert-danger">';
                    echo '<h5>Koneksi Database Gagal</h5>';
                    echo '</div>';
                }

                // Tutup koneksi
                if (function_exists('closeConnection')) {
                    closeConnection();
                } else {
                    $conn->close();
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>