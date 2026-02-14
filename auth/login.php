<?php
session_start();
include '../config/koneksi.php';

$pesan = '';

if(isset($_POST['login'])){
    // Pengamanan input sederhana (opsional tapi disarankan)
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($q) > 0){
        $data = mysqli_fetch_assoc($q);
        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'mahasiswa'){
            header("location:../mahasiswa/dashboard.php");
        } else {
            header("location:../admin/dashboard.php");
        }
        exit;
    } else {
        $pesan = "Akses ditolak! Username atau password tidak cocok.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Labkom Intelligence System</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #0f172a;
            --accent: #38bdf8;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            height: 100vh; 
            display: flex; 
            align-items: center; 
            color: #f8fafc;
        }

        .login-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            background: var(--accent);
            color: var(--primary);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #94a3b8;
            margin-left: 5px;
        }

        .form-control {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 12px 16px;
            color: white;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
            color: white;
        }

        .btn-login {
            background: var(--accent);
            color: var(--primary);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #7dd3fc;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(56, 189, 248, 0.3);
        }

        .input-group-text {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-right: none;
            color: #64748b;
            border-radius: 14px 0 0 14px;
        }

        .form-control {
            border-left: none;
            border-radius: 0 14px 14px 0;
        }

        .alert {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-radius: 12px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="login-card shadow-lg text-center">
                <div class="brand-logo">
                    <i class="fas fa-terminal"></i>
                </div>
                <h3 class="fw-bold mb-1">login</h3>
                <p class="text-muted small mb-4">Akses Sistem Informasi Laboratorium</p>

                <?php if($pesan != ''): ?>
                    <div class="alert alert-dismissible fade show text-start" role="alert">
                        <i class="fas fa-circle-exclamation me-2"></i><?= $pesan; ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="post" class="text-start">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-at"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="admin / mhs01" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-login w-100">
                        Sign In <i class="fas fa-arrow-right ms-2 small"></i>
                    </button>
                </form>
            </div>
            <div class="text-center mt-4">
                <p class="small text-muted">Butuh bantuan akses? <a href="#" class="text-info text-decoration-none">Hubungi IT Support</a></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>