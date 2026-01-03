<?php
require_once 'helpers.php';
require_role('admin');

$db = db_connect();

// ambil semua pendaftar
$res = $db->query("
    SELECT a.*, u.email, u.name AS user_name
    FROM applicants a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
");

// ringkasan laporan
$summary = [
    'total'    => 0,
    'pending'  => 0,
    'accepted' => 0,
    'rejected' => 0
];

$summaryQuery = $db->query("
    SELECT status, COUNT(*) AS total
    FROM applicants
    GROUP BY status
");

while ($row = $summaryQuery->fetch_assoc()) {
    $summary[$row['status']] = $row['total'];
    $summary['total'] += $row['total'];
}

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
    <title>Dashboard Panitia | SPMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .page-header {
            background: linear-gradient(135deg, #1f4037, #2c7744);
            color: #fff;
            padding: 22px;
            border-radius: 12px;
        }

        .summary-card {
            border-left: 6px solid;
        }

        .summary-total {
            border-color: #0d6efd;
        }

        .summary-pending {
            border-color: #ffc107;
        }

        .summary-accepted {
            border-color: #198754;
        }

        .summary-rejected {
            border-color: #dc3545;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- HEADER -->
        <div class="page-header mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Dashboard Panitia SPMB</h4>
                <small>Universitas Nusantara Digital · Tahun Akademik 2025 / 2026</small>
            </div>
            <div>
                👤 <?= esc($_SESSION['user_name']) ?>
                <a href="logout.php" class="btn btn-sm btn-light ms-2">Logout</a>
            </div>
        </div>

        <!-- RINGKASAN LAPORAN -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card summary-card summary-total">
                    <div class="card-body">
                        <small class="text-muted">Total Pendaftar</small>
                        <h4><?= $summary['total'] ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card summary-card summary-pending">
                    <div class="card-body">
                        <small class="text-muted">Menunggu Verifikasi</small>
                        <h4><?= $summary['pending'] ?? 0 ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card summary-card summary-accepted">
                    <div class="card-body">
                        <small class="text-muted">Diterima</small>
                        <h4><?= $summary['accepted'] ?? 0 ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card summary-card summary-rejected">
                    <div class="card-body">
                        <small class="text-muted">Ditolak</small>
                        <h4><?= $summary['rejected'] ?? 0 ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL PENDAFTAR -->
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Peserta</th>
                            <th>Email</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th>Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= esc($row['id']) ?></td>
                                <td><?= esc($row['full_name']) ?></td>
                                <td><?= esc($row['email']) ?></td>
                                <td><?= esc($row['program']) ?: '-' ?></td>
                                <td><?= status_badge($row['status']) ?></td>
                                <td>
                                    <?php if ($row['doc_ktp']): ?><a href="uploads/<?= esc($row['doc_ktp']) ?>" target="_blank">KTP</a><?php endif; ?>
                                    <?php if ($row['doc_kk']): ?> | <a href="uploads/<?= esc($row['doc_kk']) ?>" target="_blank">KK</a><?php endif; ?>
                                    <?php if ($row['doc_other']): ?> | <a href="uploads/<?= esc($row['doc_other']) ?>" target="_blank">Lainnya</a><?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <form method="post" action="admin_action.php" class="d-flex gap-2">
                                            <input type="hidden" name="app_id" value="<?= esc($row['id']) ?>">
                                            <button name="action" value="accept" class="btn btn-sm btn-success">Terima</button>
                                            <button name="action" value="reject" class="btn btn-sm btn-danger">Tolak</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Keputusan final</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>

</html>