<?php
require_once 'helpers.php';
require_role('user');

$db = db_connect();

// cek apakah sudah mendaftar
$stmt = $db->prepare('SELECT id, status FROM applicants WHERE user_id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
$existing = $res->fetch_assoc();
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Formulir Pendaftaran | SPMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .page-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 22px;
            border-radius: 12px;
        }

        .section-title {
            font-weight: 600;
            margin-bottom: 12px;
        }

        .form-hint {
            font-size: 0.9rem;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- HEADER -->
        <div class="page-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Formulir Pendaftaran SPMB</h4>
                    <small>Universitas Nusantara Digital · Tahun Akademik 2025 / 2026</small>
                </div>
                <div>
                    <a href="dashboard.php" class="btn btn-sm btn-light">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>

        <?php if ($existing): ?>
            <!-- SUDAH MENDAFTAR -->
            <div class="alert alert-info">
                <h5 class="mb-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Anda sudah mengirimkan pendaftaran
                </h5>
                <p class="mb-1">
                    Status pendaftaran Anda saat ini:
                    <strong><?= esc($existing['status']) ?></strong>
                </p>
                <p class="mb-0">
                    Silakan menunggu proses verifikasi oleh panitia SPMB.
                </p>
            </div>

        <?php else: ?>
            <!-- FORM -->
            <div class="card">
                <div class="card-body">

                    <p class="form-hint mb-4">
                        Lengkapi formulir berikut dengan data yang benar dan dapat dipertanggungjawabkan.
                        Kesalahan pengisian data dapat memengaruhi hasil seleksi.
                    </p>

                    <form method="post" action="submit_application.php" enctype="multipart/form-data">

                        <!-- DATA PRIBADI -->
                        <h6 class="section-title">
                            <i class="bi bi-person-lines-fill me-1"></i>
                            Data Pribadi
                        </h6>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birthdate" class="form-control">
                        </div>

                        <!-- PROGRAM -->
                        <h6 class="section-title">
                            <i class="bi bi-mortarboard me-1"></i>
                            Program Studi
                        </h6>

                        <div class="mb-4">
                            <label class="form-label">Program Pilihan</label>
                            <input type="text"
                                name="program"
                                class="form-control"
                                placeholder="Contoh: Teknik Informatika">
                        </div>

                        <!-- DOKUMEN -->
                        <h6 class="section-title">
                            <i class="bi bi-folder2-open me-1"></i>
                            Dokumen Persyaratan
                        </h6>

                        <div class="mb-3">
                            <label class="form-label">Scan KTP <span class="text-danger">*</span></label>
                            <input type="file" name="doc_ktp" class="form-control" required>
                            <div class="form-hint">Format: JPG / PNG / PDF</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Scan Kartu Keluarga (Opsional)</label>
                            <input type="file" name="doc_kk" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Dokumen Pendukung Lainnya (Opsional)</label>
                            <input type="file" name="doc_other" class="form-control">
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button class="btn btn-primary px-4">
                                <i class="bi bi-send me-1"></i>
                                Kirim Pendaftaran
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>