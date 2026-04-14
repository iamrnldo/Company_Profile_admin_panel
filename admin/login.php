<?php
// admin/login.php
session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/admin/index.php');
    exit;
}

$error  = '';
$reason = $_GET['reason'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi!';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $conn->close();

        if (!$user) {
            $error = 'Email tidak ditemukan!';
        } elseif ($user['status'] === 'tidak') {
            $error = 'Akun Anda tidak aktif! Hubungi administrator.';
        } elseif (!password_verify($password, $user['password'])) {
            $error = 'Password salah!';
        } else {
            // Login berhasil
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: ' . BASE_URL . '/admin/index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Company Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .login-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    .login-header {
        background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
        padding: 2.5rem 2rem;
        text-align: center;
        color: white;
    }

    .login-body {
        padding: 2rem;
    }

    .btn-login {
        background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
        border: none;
        color: white;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-login:hover {
        opacity: 0.9;
        color: white;
    }

    .form-control:focus {
        border-color: #2d6a9f;
        box-shadow: 0 0 0 0.2rem rgba(45, 106, 159, 0.25);
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-10">
                <div class="card login-card">
                    <div class="login-header">
                        <i class="fas fa-shield-alt fa-3x mb-3"></i>
                        <h4 class="mb-1 fw-bold">Admin Panel</h4>
                        <small class="opacity-75">Company Profile Management</small>
                    </div>
                    <div class="login-body">


                        <?php if ($reason === 'inactive'): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-ban me-2"></i>
                            Sesi Anda berakhir karena akun dinonaktifkan.
                        </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="admin@company.com" required
                                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" name="password" id="passwordInput" class="form-control"
                                        placeholder="••••••••" required>
                                    <button type="button" class="btn btn-light border" onclick="togglePass()">
                                        <i class="fas fa-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-login w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function togglePass() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('eyeIcon');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
    }
    </script>
</body>

</html>