<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Buku - Toko Buku Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .table thead {
            background-color: #4e73df;
            color: white;
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
        }
        .header-title {
            color: #333;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="header-title">📚 Sistem Inventaris Toko Buku</h2>

    <div class="card p-4 mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="cari" class="form-control" placeholder="Masukkan nama buku yang ingin dicari..." 
                       value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Cari Buku</button>
            </div>
        </form>
    </div>

    <div class="card shadow p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID Buku</th>
                        <th>Kategori</th>
                        <th>Nama Buku</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Penerbit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
                    
                    $query = "SELECT buku.*, penerbit.nama_penerbit 
                              FROM buku 
                              JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit 
                              WHERE buku.nama_buku LIKE '%$keyword%'
                              ORDER BY buku.id_buku ASC";
                    
                    $result = mysqli_query($conn, $query);

                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td><span class='badge bg-secondary'>{$row['id_buku']}</span></td>
                                    <td>{$row['kategori']}</td>
                                    <td class='fw-bold text-dark'>{$row['nama_buku']}</td>
                                    <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                    <td><span class='badge " . ($row['stok'] < 10 ? 'bg-danger' : 'bg-success') . "'>{$row['stok']}</span></td>
                                    <td>{$row['nama_penerbit']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center text-muted'>Data buku tidak ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="text-center mt-5 text-muted pb-4">
        <p>&copy; Ansar Abdi Dwi Saputra (I.2410050) ⁠anggun rahmadani (I.2410480)
</p>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>