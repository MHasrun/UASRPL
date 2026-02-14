<?php
session_start();
include '../config/koneksi.php';

/* ================= CEK LOGIN ================= */
if (!isset($_SESSION['role']) || $_SESSION['role'] != "mahasiswa") {
    header("location:../auth/login.php");
    exit;
}

$status_pinjam = false;
$status_hapus  = false;

/* ================= PROSES PINJAM ================= */
if (isset($_POST['pinjam'])) {
    $alat_id = $_POST['alat'];
    $user_id = $_SESSION['id'];
    $tanggal = date('Y-m-d');

    $cek = mysqli_query($conn, "SELECT stok FROM alat WHERE id='$alat_id'");
    $alat = mysqli_fetch_assoc($cek);

    if ($alat && $alat['stok'] > 0) {
        mysqli_query($conn, "INSERT INTO peminjaman (user_id, alat_id, tanggal, status)
                             VALUES ('$user_id','$alat_id','$tanggal','Menunggu')");
        $status_pinjam = true;
    }
}

/* ================= PROSES HAPUS RIWAYAT ================= */
if (isset($_GET['hapus_id'])) {
    $id_hapus = $_GET['hapus_id'];
    $user_id  = $_SESSION['id'];

    $delete = mysqli_query($conn, "DELETE FROM peminjaman
                                   WHERE id='$id_hapus'
                                   AND user_id='$user_id'
                                   AND (status='Selesai' OR status='Ditolak')");
    if ($delete) {
        $status_hapus = true;
    }
}

/* ================= DATA ALAT ================= */
$data_alat = mysqli_query($conn, "SELECT * FROM alat");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Alat | Labkom Modern</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #a855f7;
            --bg-body: #f8fafc;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #1e293b;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.05) 0px, transparent 50%);
        }

        .glass-card {
            background: white;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .section-title {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        /* Form Styling */
        .form-select-modern {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 12px 15px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .form-select-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-modern {
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
        }

        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        }

        /* Table Styling */
        .table thead th {
            background-color: #f1f5f9;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            font-weight: 700;
            border: none;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .badge-modern {
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .status-waiting { background: #fff7ed; color: #c2410c; }
        .status-approved { background: #f0fdf4; color: #15803d; }
        .status-done { background: #f8fafc; color: #64748b; }
        .status-rejected { background: #fef2f2; color: #b91c1c; }

        .back-btn {
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-btn:hover { color: var(--primary-color); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Peminjaman Alat</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="back-btn">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pinjam Alat</li>
                </ol>
            </nav>
        </div>
        <a href="dashboard.php" class="btn btn-light rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="section-title"><i class="fa-solid fa-circle-plus"></i>Form Pinjam</h5>
                <p class="text-muted small mb-4">Pilih alat laboratorium yang tersedia untuk dipinjam hari ini.</p>
                
                <form method="post">
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Pilih Alat Laboratorium</label>
                        <select name="alat" class="form-select form-select-modern" required>
                            <option value="">-- Cari Alat --</option>
                            <?php while ($a = mysqli_fetch_assoc($data_alat)) : ?>
                                <option value="<?= $a['id']; ?>" <?= $a['stok'] == 0 ? 'disabled' : '' ?>>
                                    <?= $a['nama_alat']; ?> (Sisa: <?= $a['stok']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <?php if(mysqli_num_rows($data_alat) == 0): ?>
                            <div class="alert alert-warning mt-2 small">Alat tidak tersedia.</div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" name="pinjam" class="btn btn-modern btn-primary-modern w-100">
                        <i class="fa-solid fa-paper-plane me-2"></i>Kirim Permohonan
                    </button>
                    
                    <div class="mt-4 p-3 bg-light rounded-3">
                        <h6 class="fw-bold small mb-2"><i class="fa-solid fa-info-circle me-1 text-primary"></i> Aturan Pinjam:</h6>
                        <ul class="text-muted small mb-0 ps-3">
                            <li>Pengajuan akan ditinjau admin.</li>
                            <li>Wajib menjaga kondisi alat.</li>
                        </ul>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-card h-100">
                <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <h5 class="section-title mb-0"><i class="fa-solid fa-clock-rotate-left"></i>Riwayat Pinjaman Anda</h5>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="50">No</th>
                                <th>Informasi Alat</th>
                                <th>Tanggal Pinjam</th>
                                <th class="text-end">Status & Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        $user_id = $_SESSION['id'];
                        $q = mysqli_query($conn, "SELECT p.id, a.nama_alat, p.tanggal, p.status
                                                 FROM peminjaman p
                                                 JOIN alat a ON p.alat_id = a.id
                                                 WHERE p.user_id = '$user_id'
                                                 ORDER BY p.id DESC");
                        if(mysqli_num_rows($q) > 0):
                            while ($d = mysqli_fetch_assoc($q)) :
                        ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no++; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $d['nama_alat']; ?></div>
                                    <span class="text-muted small">ID Transaksi: #<?= $d['id']; ?></span>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y', strtotime($d['tanggal'])); ?></div>
                                </td>
                                <td class="text-end">
                                    <?php if ($d['status'] == 'Menunggu'): ?>
                                        <span class="badge-modern status-waiting">
                                            <i class="fa-solid fa-spinner fa-spin me-1"></i> Menunggu
                                        </span>

                                    <?php elseif ($d['status'] == 'Disetujui'): ?>
                                        <div class="d-flex gap-2 justify-content-end align-items-center">
                                            <span class="badge-modern status-approved">
                                                <i class="fa-solid fa-check-circle me-1"></i> Disetujui
                                            </span>
                                            <a href="kembalikan.php?id=<?= $d['id']; ?>"
                                               class="btn btn-success btn-sm rounded-pill px-3"
                                               onclick="return confirm('Kembalikan alat ini?')">
                                                Kembalikan
                                            </a>
                                        </div>

                                    <?php elseif ($d['status'] == 'Selesai'): ?>
                                        <div class="d-flex gap-2 justify-content-end align-items-center">
                                            <span class="badge-modern status-done">
                                                <i class="fa-solid fa-circle-check me-1"></i> Selesai
                                            </span>
                                            <a href="?hapus_id=<?= $d['id']; ?>"
                                               class="btn btn-outline-danger btn-sm border-0"
                                               onclick="return confirm('Hapus riwayat ini?')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </div>

                                    <?php elseif ($d['status'] == 'Ditolak'): ?>
                                        <div class="d-flex gap-2 justify-content-end align-items-center">
                                            <span class="badge-modern status-rejected">
                                                <i class="fa-solid fa-circle-xmark me-1"></i> Ditolak
                                            </span>
                                            <a href="?hapus_id=<?= $d['id']; ?>"
                                               class="btn btn-outline-danger btn-sm border-0"
                                               onclick="return confirm('Hapus riwayat ini?')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Belum ada riwayat peminjaman.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($status_pinjam): ?>
<script>
Swal.fire({ title: 'Berhasil!', text: 'Pengajuan pinjaman sedang diproses.', icon: 'success', confirmButtonColor: '#6366f1' })
.then(() => location.href='pinjam.php');
</script>
<?php endif; ?>

<?php if ($status_hapus): ?>
<script>
Swal.fire({ title: 'Dihapus!', text: 'Data riwayat telah dibersihkan.', icon: 'success', timer: 1500, showConfirmButton: false })
.then(() => location.href='pinjam.php');
</script>
<?php endif; ?>

<?php if (isset($_SESSION['status_kembali']) && $_SESSION['status_kembali'] == 'sukses'): ?>
<script>
Swal.fire({ title: 'Berhasil!', text: 'Alat sudah dikembalikan ke Lab.', icon: 'success', confirmButtonColor: '#6366f1' })
.then(() => { <?php unset($_SESSION['status_kembali']); ?> location.href='pinjam.php'; });
</script>
<?php endif; ?>

</body>
</html>