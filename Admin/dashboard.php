<?php
session_start();
// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Statistik
$query_alat = mysqli_query($conn, "SELECT COUNT(*) as total FROM alat");
$data_alat = mysqli_fetch_assoc($query_alat);

$query_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Menunggu'");
$data_pinjam = mysqli_fetch_assoc($query_pinjam);

$query_total_pinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman");
$total_all = mysqli_fetch_assoc($query_total_pinjam);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Labkom Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --accent-color: #38bdf8;
            --main-bg: #f1f5f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: #1e293b;
        }

        /* Sidebar Sidebar */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: var(--sidebar-bg);
            color: #94a3b8;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 2rem 1.5rem;
            color: white;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
        }

        .nav-custom {
            padding: 0 1rem;
        }

        .nav-custom .nav-link {
            color: #94a3b8;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }

        .nav-custom .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.05);
        }

        .nav-custom .nav-link.active {
            background: var(--accent-color);
            color: #0f172a;
        }

        .nav-custom .nav-link i {
            width: 25px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: 280px;
            padding: 2rem;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        /* Card Stats */
        .admin-card {
            background: white;
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 20px;
            padding: 1.5rem;
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        .admin-card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        /* Badge Custom */
        .badge-verif {
            background: #fef2f2;
            color: #ef4444;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .quick-action-btn {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 1rem;
            border-radius: 15px;
            text-decoration: none;
            color: #475569;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }

        .quick-action-btn:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        @media (max-width: 992px) {
            .sidebar { margin-left: -280px; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

<aside class="sidebar shadow">
    <div class="sidebar-brand">
        <div class="bg-info rounded-3 p-2 me-3 d-flex shadow-sm">
            <i class="fas fa-terminal fa-sm text-dark"></i>
        </div>
        LABKOM<span class="text-info">.</span>
    </div>

    <nav class="nav-custom flex-column">
        <a href="dashboard.php" class="nav-link active">
            <i class="fas fa-grid-2 me-2"></i> Dashboard
        </a>
        <a href="alat.php" class="nav-link">
            <i class="fas fa-box-open me-2"></i> Inventaris Alat
        </a>
        <a href="peminjaman.php" class="nav-link">
            <i class="fas fa-exchange-alt me-2"></i> Log Peminjaman
        
        <div class="mt-4 mb-2 ps-3 small text-uppercase fw-bold opacity-50" style="letter-spacing: 1px; font-size: 0.7rem;">Sistem</div>
        <a href="../auth/logout.php" class="nav-link text-danger">
            <i class="fas fa-power-off me-2"></i> Keluar
        </a>
    </nav>
</aside>

<main class="main-wrapper">
    <div class="top-bar">
        <div>
            <h4 class="fw-bold mb-0">Ringkasan Sistem</h4>
            <p class="text-muted small">Halo Admin, ini laporan lab hari ini.</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <div class="fw-bold"><?= $_SESSION['nama']; ?></div>
                <div class="small text-success"><i class="fas fa-circle fa-2xs"></i> Sistem Online</div>
            </div>
            <img src="https://ui-avatars.com/api/?name=Admin&background=0ea5e9&color=fff" class="rounded-circle shadow-sm" width="45">
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-4 col-md-6">
            <div class="admin-card">
                <div class="card-icon bg-info-subtle text-info">
                    <i class="fas fa-microchip fa-lg"></i>
                </div>
                <div class="text-muted small fw-medium">Total Inventaris</div>
                <div class="d-flex align-items-baseline gap-2">
                    <h2 class="fw-bold mb-0"><?= $data_alat['total']; ?></h2>
                    <span class="text-muted small">Unit</span>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="admin-card">
                <div class="card-icon bg-warning-subtle text-warning">
                    <i class="fas fa-hourglass-half fa-lg"></i>
                </div>
                <div class="text-muted small fw-medium">Menunggu Persetujuan</div>
                <div class="d-flex align-items-center justify-content-between">
                    <h2 class="fw-bold mb-0"><?= $data_pinjam['total']; ?></h2>
                    <?php if($data_pinjam['total'] > 0): ?>
                        <span class="badge-verif">Perlu Tindakan</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="admin-card border-start border-info border-4">
                <div class="card-icon bg-success-subtle text-success">
                    <i class="fas fa-chart-line fa-lg"></i>
                </div>
                <div class="text-muted small fw-medium">Total Transaksi</div>
                <h2 class="fw-bold mb-0"><?= $total_all['total']; ?></h2>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-7">
            <div class="bg-white p-4 rounded-4 shadow-sm h-100">
                <h5 class="fw-bold mb-4">Aksi Cepat</h5>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <a href="alat.php" class="quick-action-btn">
                            <div class="bg-primary-subtle p-2 rounded-3 text-primary"><i class="fas fa-plus"></i></div>
                            Input Alat Baru
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="peminjaman.php" class="quick-action-btn">
                            <div class="bg-success-subtle p-2 rounded-3 text-success"><i class="fas fa-check"></i></div>
                            Verifikasi Pinjaman
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="#" class="quick-action-btn">
                            <div class="bg-info-subtle p-2 rounded-3 text-info"><i class="fas fa-print"></i></div>
                            Cetak Laporan
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="#" class="quick-action-btn">
                            <div class="bg-secondary-subtle p-2 rounded-3 text-secondary"><i class="fas fa-cog"></i></div>
                            Pengaturan Lab
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bg-dark text-white p-4 rounded-4 shadow-sm h-100 position-relative overflow-hidden">
                <div class="position-relative z-1">
                    <h5 class="fw-bold mb-3">Status Infrastruktur</h5>
                    <div class="d-flex justify-content-between mb-2 small opacity-75">
                        <span>Database Server</span>
                        <span class="text-success fw-bold">Online</span>
                    </div>
                    <div class="progress mb-4" style="height: 6px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <p class="small opacity-50">Sistem berjalan dengan stabil. Tidak ada kendala teknis yang dilaporkan dalam 24 jam terakhir.</p>
                </div>
                <i class="fas fa-server position-absolute bottom-0 end-0 m-3 fa-5x opacity-10"></i>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>