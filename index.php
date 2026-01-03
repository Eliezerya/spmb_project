<?php
require_once 'helpers.php';
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>SPMB | Universitas Nusantara Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .hero {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 60px 20px;
            border-radius: 16px;
        }

        .hero h1 {
            font-weight: 700;
        }

        .feature-icon {
            font-size: 2rem;
            color: #2a5298;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- HERO -->
        <div class="hero mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-3">
                        Sistem Penerimaan Mahasiswa Baru
                    </h1>
                    <p class="lead mb-4">
                        Universitas Nusantara Digital<br>
                        Tahun Akademik 2025 / 2026
                    </p>
                    <p>
                        Selamat datang di portal resmi SPMB Universitas Nusantara Digital.
                        Seluruh proses pendaftaran dilakukan secara daring untuk menjamin
                        transparansi, efisiensi, dan akurasi data calon mahasiswa.
                    </p>
                    <div class="mt-4">
                        <a href="register.php" class="btn btn-light btn-lg me-2">
                            <i class="bi bi-person-plus me-1"></i>
                            Daftar Sekarang
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- INFO -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="bi bi-laptop feature-icon"></i>
                        <h5 class="mt-3">Pendaftaran Online</h5>
                        <p class="text-muted">
                            Proses pendaftaran dilakukan sepenuhnya secara daring tanpa
                            perlu datang langsung ke kampus.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="bi bi-file-earmark-check feature-icon"></i>
                        <h5 class="mt-3">Seleksi Transparan</h5>
                        <p class="text-muted">
                            Setiap tahapan seleksi dapat dipantau langsung melalui dashboard
                            peserta secara real-time.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="bi bi-shield-lock feature-icon"></i>
                        <h5 class="mt-3">Data Aman & Terkelola</h5>
                        <p class="text-muted">
                            Data pendaftar dikelola secara aman dan hanya dapat diakses oleh
                            pihak berwenang.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER INFO -->
        <div class="card">
            <div class="card-body text-center text-muted">
                © 2025 Universitas Nusantara Digital<br>
                Sistem Penerimaan Mahasiswa Baru (SPMB)
            </div>
        </div>

    </div>

</body>

</html>