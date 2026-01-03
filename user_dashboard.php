<?php
require_once 'helpers.php';
require_role('user');

$db = db_connect();
$stmt = $db->prepare('SELECT * FROM applicants WHERE user_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
$app = $res->fetch_assoc();

function status_badge($status)
{
    return match ($status) {
        'pending'  => '<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>',
        'accepted' => '<span class="badge bg-success">Diterima</span>',
        'rejected' => '<span class="badge bg-danger">Ditolak</span>',
        default    => '<span class="badge bg-secondary">Tidak diketahui</span>',
    };
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Dashboard Peserta | SPMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 24px;
            border-radius: 12px;
        }

        .info-text {
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- HEADER -->
        <div class="header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Dashboard Peserta SPMB</h4>
                    <small>Sistem Penerimaan Murid Baru Tahun Ajaran 2025/2026</small>
                </div>
                <div>
                    <span class="me-3">👤 <?= esc($_SESSION['user_name']) ?></span>
                    <a href="logout.php" class="btn btn-sm btn-light">Logout</a>
                </div>
            </div>
        </div>

        <!-- INFORMASI UMUM -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Informasi Pendaftaran
                </h5>
                <p class="info-text mb-1">
                    Selamat datang di Sistem Penerimaan Murid Baru (SPMB). Melalui sistem ini,
                    seluruh proses pendaftaran dilakukan secara daring untuk menjamin transparansi,
                    akurasi data, dan kemudahan akses bagi seluruh calon peserta didik.
                </p>
                <p class="info-text mb-0">
                    Silakan lengkapi data pendaftaran dengan benar dan pastikan dokumen yang diunggah
                    sesuai dengan ketentuan yang berlaku.
                </p>
            </div>
        </div>

        <!-- STATUS PENDAFTARAN -->
        <?php if ($app): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">
                        <i class="bi bi-file-earmark-text me-1"></i>
                        Status Pendaftaran Anda
                    </h5>

                    <div class="row mb-2">
                        <div class="col-md-4 text-muted">Nama Lengkap</div>
                        <div class="col-md-8 fw-semibold"><?= esc($app['full_name']) ?></div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4 text-muted">Program Pilihan</div>
                        <div class="col-md-8 fw-semibold"><?= esc($app['program']) ?: '-' ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Status</div>
                        <div class="col-md-8"><?= status_badge($app['status']) ?></div>
                    </div>

                    <hr>

                    <p class="info-text mb-2">
                        Dokumen yang telah Anda unggah:
                    </p>

                    <ul class="mb-0">
                        <?php if ($app['doc_ktp']): ?>
                            <li><a href="uploads/<?= esc($app['doc_ktp']) ?>" target="_blank">KTP</a></li>
                        <?php endif; ?>
                        <?php if ($app['doc_kk']): ?>
                            <li><a href="uploads/<?= esc($app['doc_kk']) ?>" target="_blank">Kartu Keluarga</a></li>
                        <?php endif; ?>
                        <?php if ($app['doc_other']): ?>
                            <li><a href="uploads/<?= esc($app['doc_other']) ?>" target="_blank">Dokumen Pendukung</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- CATATAN -->
            <div class="alert alert-secondary">
                <strong>Catatan:</strong>
                Proses verifikasi dilakukan oleh panitia SPMB. Harap menunggu pengumuman resmi
                melalui sistem ini. Keputusan panitia bersifat final dan tidak dapat diganggu gugat.
            </div>

        <?php else: ?>
            <!-- BELUM MENDAFTAR -->
            <div class="alert alert-warning">
                <h5 class="mb-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Anda belum melakukan pendaftaran
                </h5>
                <p class="mb-2">
                    Silakan lengkapi formulir pendaftaran untuk mengikuti proses seleksi SPMB.
                </p>
                <a href="apply.php" class="btn btn-primary">
                    <i class="bi bi-pencil-square me-1"></i>
                    Isi Formulir Pendaftaran
                </a>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>