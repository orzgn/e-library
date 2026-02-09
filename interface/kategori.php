<?php
include __DIR__ . '/config.php';
include __DIR__ . '/auth_check.php';

/* ======================
   PROSES TAMBAH
====================== */
if (isset($_POST['tambah'])) {
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    mysqli_query($conn, "INSERT INTO kategori (kategori) VALUES ('$kategori')");
    header("Location: kategori.php");
    exit;
}

/* ======================
   PROSES HAPUS
====================== */
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id");
    header("Location: kategori.php");
    exit;
}

/* ======================
   DATA KATEGORI
====================== */
$dataKategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>E-LIBRARY - Kategori</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <!-- SIDEBAR -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="sidebar-brand-text mx-3">E-LIBRARY</div>
        </a>

        <hr class="sidebar-divider">

        <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item active">
            <a class="nav-link" href="kategori.php">
                <i class="fas fa-fw fa-list"></i>
                <span>Kategori</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="buku.php">
                <i class="fas fa-fw fa-book"></i>
                <span>Buku</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="peminjaman.php">
                <i class="fas fa-fw fa-exchange-alt"></i>
                <span>Peminjaman</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="ulasan.php">
                <i class="fas fa-fw fa-star"></i>
                <span>Ulasan</span>
            </a>
        </li>
    </ul>
    <!-- END SIDEBAR -->

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- TOPBAR -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <?= htmlspecialchars($_SESSION['user']['nama']) ?>
                            </span>
                            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow">
                            <a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- CONTENT -->
            <div class="container-fluid">

                <h1 class="h3 mb-4 text-gray-800">Kategori Buku</h1>

                <!-- FORM TAMBAH -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <div class="form-group">
                                <label>Nama Kategori</label>
                                <input type="text" name="kategori" class="form-control" required>
                            </div>
                            <button name="tambah" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </form>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; while($row=mysqli_fetch_assoc($dataKategori)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                                    <td>
                                        <a href="?hapus=<?= $row['id_kategori'] ?>"
                                           onclick="return confirm('Hapus kategori ini?')"
                                           class="btn btn-danger btn-sm">
                                           <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto text-center">
                <span>&copy; E-LIBRARY 2026</span>
            </div>
        </footer>
    </div>
</div>

<!-- JS -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

</body>
</html>
