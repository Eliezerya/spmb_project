<?php
require_once 'helpers.php';

$err = [];
$old = [
    'name'  => '',
    'email' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $old['name']  = $name;
    $old['email'] = $email;

    // --- VALIDASI ---
    if ($name === '') {
        $err[] = 'Nama wajib diisi';
    }

    if ($email === '') {
        $err[] = 'Email wajib diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err[] = 'Format email tidak valid';
    }

    if ($password === '') {
        $err[] = 'Password wajib diisi';
    } elseif (strlen($password) < 8) {
        $err[] = 'Password minimal 8 karakter';
    }

    if ($password !== $confirm) {
        $err[] = 'Konfirmasi password tidak cocok';
    }

    // --- CEK EMAIL UNIK ---
    if (empty($err)) {
        $db = db_connect();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $err[] = 'Email sudah terdaftar';
        }
    }

    // --- SIMPAN USER ---
    if (empty($err)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $db->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $ins->bind_param('sss', $name, $email, $hash);

        if ($ins->execute()) {
            flash('success', 'Registrasi berhasil. Silakan login.');
            header('Location: login.php');
            exit;
        } else {
            $err[] = 'Registrasi gagal. Coba lagi.';
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Register | SPMB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            width: 100%;
            max-width: 460px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #2a5298;
        }

        .input-group-text {
            background: #f1f3f5;
        }
    </style>
</head>

<body>

    <div class="card register-card">
        <div class="card-body p-4">

            <h4 class="text-center mb-1">Buat Akun SPMB</h4>
            <p class="text-center text-muted mb-4">
                Lengkapi data untuk mendaftar
            </p>

            <?php if (!empty($err)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($err as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text"
                            name="name"
                            class="form-control"
                            value="<?= esc($old['name']) ?>"
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email"
                            name="email"
                            class="form-control"
                            value="<?= esc($old['email']) ?>"
                            placeholder="nama@email.com"
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-shield-lock"></i>
                        </span>
                        <input type="password"
                            name="confirm_password"
                            class="form-control"
                            required>
                    </div>
                </div>

                <button class="btn btn-primary w-100 py-2">
                    <i class="bi bi-person-plus me-1"></i>
                    Daftar
                </button>

            </form>

            <hr class="my-4">

            <p class="text-center mb-0">
                Sudah punya akun?
                <a href="login.php" class="fw-semibold text-decoration-none">
                    Login
                </a>
            </p>

        </div>
    </div>

</body>

</html>