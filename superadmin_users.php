<?php
require_once 'helpers.php';
require_role('superadmin');

$db = db_connect();
$res = $db->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC');

function role_badge($role)
{
    return match ($role) {
        'superadmin' => '<span class="badge bg-dark">Super Admin</span>',
        'admin'      => '<span class="badge bg-primary">Admin</span>',
        'user'       => '<span class="badge bg-secondary">User</span>',
        default      => '<span class="badge bg-light text-dark">Unknown</span>',
    };
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Manajemen Pengguna | SPMB</title>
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
            background: linear-gradient(135deg, #2c3e50, #4b6584);
            color: #fff;
            padding: 22px;
            border-radius: 12px;
        }

        .info-text {
            font-size: 0.95rem;
            color: #555;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- HEADER -->
        <div class="page-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Manajemen Pengguna Sistem</h4>
                    <small>Sistem Penerimaan Murid Baru (SPMB)</small>
                </div>
                <div>
                    <span class="me-3">👤 <?= esc($_SESSION['user_name']) ?></span>
                    <a href="logout.php" class="btn btn-sm btn-light">Logout</a>
                </div>
            </div>
        </div>

        <!-- INFO -->
        <div class="card mb-4">
            <div class="card-body">
                <p class="info-text mb-0">
                    Halaman ini digunakan untuk mengelola hak akses pengguna dalam sistem SPMB.
                    Perubahan peran pengguna akan langsung memengaruhi hak akses dan tampilan dashboard.
                    <strong>Peran Super Admin bersifat permanen dan tidak dapat diubah.</strong>
                </p>
            </div>
        </div>

        <?php if ($m = flash('success')): ?>
            <div class="alert alert-success"><?= esc($m) ?></div>
        <?php endif; ?>

        <!-- TABLE -->
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Ubah Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= esc($row['id']) ?></td>
                                <td><?= esc($row['name']) ?></td>
                                <td><?= esc($row['email']) ?></td>
                                <td><?= role_badge($row['role']) ?></td>
                                <td>
                                    <?php if ($row['role'] === 'superadmin'): ?>
                                        <span class="text-muted fst-italic">
                                            Tidak dapat diubah
                                        </span>
                                    <?php else: ?>
                                        <form method="post" action="change_role.php" class="d-flex gap-2">
                                            <input type="hidden" name="user_id" value="<?= esc($row['id']) ?>">
                                            <select name="role" class="form-select form-select-sm" required>
                                                <option value="user" <?= $row['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                                <option value="admin" <?= $row['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                            <button class="btn btn-sm btn-primary">
                                                Simpan
                                            </button>
                                        </form>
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