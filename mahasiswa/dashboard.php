<?php
session_start();
// Proteksi Role
if(!isset($_SESSION['role']) || $_SESSION['role'] != "mahasiswa"){
    header("location:../auth/login.php");
    exit;
}
include '../config/koneksi.php'; 

$user_id = $_SESSION['id'];
$count_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE user_id='$user_id'");
$data_pinjam = mysqli_fetch_assoc($count_pinjam);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Labkom Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --glass-bg: rgba(255, 255, 255, 0.8);
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #1e293b;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.1) 0px, transparent 50%);
            min-height: 100vh;
        }

        /* Modern Navbar */
        .navbar {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }

        /* Bento Card Styles */
        .bento-card {
            background: white;
            border-radius: 24px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .bento-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        .hero-card {
            background: var(--primary-gradient);
            color: white;
            position: relative;
        }

        .hero-card .floating-icon {
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 10rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        /* Custom Buttons */
        .btn-modern {
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
        }

        .btn-glass:hover {
            background: white;
            color: #6366f1;
        }

        /* Stat Icon */
        .icon-shape {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
        }

        .welcome-text {
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 700;
            opacity: 0.8;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-indigo" href="#" style="color: #6366f1;">
            <i class="fas fa-layer-group me-2"></i>LAB<span class="text-dark">KOM</span>
        </a>
        <div class="d-flex align-items-center">
            <div class="dropdown">
                <button class="btn border-0 d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama']; ?>&background=6366f1&color=fff" class="rounded-circle me-2" width="35">
                    <span class="fw-semibold d-none d-md-inline small"><?= $_SESSION['nama']; ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="../auth/logout.php text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bento-card hero-card p-5 h-100 shadow-sm">
                <i class="fas fa-laptop-code floating-icon"></i>
                <div class="position-relative">
                    <span class="welcome-text">Dashboard Mahasiswa</span>
                    <h1 class="display-5 fw-bold mt-2 mb-3">Halo, <?= explode(' ', $_SESSION['nama'])[0]; ?>! 👋</h1>
                    <p class="lead mb-4 opacity-75" style="max-width: 80%;">
                        Siap untuk bereksperimen hari ini? Pinjam peralatan lab dengan satu klik dan pantau status pengembalianmu.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="pinjam.php" class="btn btn-modern btn-glass">
                            <i class="fas fa-plus me-2"></i>Buat Peminjaman
                        </a>
                        <a href="riwayat.php" class="btn btn-modern bg-white text-primary">
                            Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="bento-card p-4 shadow-sm h-100">
                        <div class="icon-shape bg-primary-subtle text-primary mb-3">
                            <i class="fas fa-box-archive fa-lg"></i>
                        </div>
                        <h6 class="text-muted fw-semibold">Total Peminjaman</h6>
                        <h2 class="fw-bold display-6 mb-0"><?= $data_pinjam['total']; ?></h2>
                        <p class="text-muted small mt-2">Alat yang pernah dipinjam</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="bento-card p-4 shadow-sm h-100 border-start border-4 border-warning">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-warning fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold small">Peringatan</h6>
                                <p class="mb-0 text-muted small">Kembalikan alat <span class="text-dark fw-bold">sebelum jam 16:00</span> setiap harinya.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="bento-card p-4 bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="p-2 bg-light rounded-circle me-3">
                        <i class="fas fa-calendar-alt text-primary px-2"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block small">Hari ini</span>
                        <span class="fw-bold"><?= date('d F Y'); ?></span>
                    </div>
                </div>
                <a href="#" class="btn btn-light btn-sm rounded-pill px-3">Lihat Jadwal Lab <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>