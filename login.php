<?php
require_once 'helpers.php';
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $err = 'Email dan password wajib diisi';
    } else {
        $db = db_connect();
        $stmt = $db->prepare('SELECT id,name,password,role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = $row['role'];
                header('Location: dashboard.php');
                exit;
            } else {
                $err = 'Password salah';
            }
        } else {
            $err = 'Akun tidak ditemukan';
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Login | SPMB</title>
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

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
        }

        .login-card h4 {
            font-weight: 600;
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

    <div class="card login-card">
        <div class="card-body p-4">

            <h4 class="text-center mb-1">SPMB Login</h4>
            <p class="text-center text-muted mb-4">
                Sistem Pendaftaran Murid Baru
            </p>

            <?php if ($m = flash('success')): ?>
                <div class="alert alert-success">
                    <?= esc($m) ?>
                </div>
            <?php endif; ?>

            <?php if ($err): ?>
                <div class="alert alert-danger">
                    <?= esc($err) ?>
                </div>
            <?php endif; ?>

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Login
                </button>

            </form>

            <hr class="my-4">

            <p class="text-center mb-0">
                Belum punya akun?
                <a href="register.php" class="text-decoration-none fw-semibold">
                    Daftar sekarang
                </a>
            </p>

        </div>
    </div>

</body>

</html>