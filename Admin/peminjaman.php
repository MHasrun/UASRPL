<?php
session_start();
include '../config/koneksi.php';

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Peminjaman | Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-body: #f1f5f9;
            --accent: #0ea5e9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #334155;
        }

        .main-container {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        /* Card Customization */
        .card-table {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
            background: white;
            overflow: hidden;
        }

        /* Header Style */
        .page-header {
            margin-bottom: 2rem;
        }

        .btn-back {
            background: white;
            border: 1px solid #e2e8f0;
            color: #64748b;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* Table Aesthetics */
        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1.25rem 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Status Badges */
        .badge-status {
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .bg-pending { background: #fef9c3; color: #a16207; }
        .bg-approved { background: #dcfce7; color: #15803d; }
        .bg-rejected { background: #fee2e2; color: #b91c1c; }
        .bg-returned { background: #f1f5f9; color: #475569; }

        /* Action Buttons */
        .btn-approve {
            background-color: #22c55e;
            color: white;
            border-radius: 10px;
            border: none;
            padding: 6px 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-approve:hover {
            background-color: #16a34a;
            transform: translateY(-2px);
        }

        .btn-reject {
            background-color: #ef4444;
            color: white;
            border-radius: 10px;
            border: none;
            padding: 6px 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-reject:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container main-container">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Peminjaman</h2>
            <p class="text-muted mb-0">Pantau dan verifikasi permintaan peminjaman alat mahasiswa.</p>
        </div>
        <a href="dashboard.php" class="btn btn-back px-4 py-2 shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Dashboard
        </a>
    </div>

    <div class="card card-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="70" class="text-center">No</th>
                        <th>Mahasiswa</th>
                        <th>Perangkat Lab</th>
                        <th class="text-center">Tanggal Pinjam</th>
                        <th class="text-center">Status & Konfirmasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($conn, "
                        SELECT p.id, u.nama AS mahasiswa, a.nama_alat, p.tanggal, p.status
                        FROM peminjaman p
                        JOIN users u ON p.user_id = u.id
                        JOIN alat a ON p.alat_id = a.id
                        ORDER BY 
                            CASE WHEN p.status = 'Menunggu' THEN 1 ELSE 2 END,
                            p.id DESC
                    ");

                    if (mysqli_num_rows($q) > 0) :
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($q)) :
                            $initial = strtoupper(substr($data['mahasiswa'], 0, 1));
                    ?>
                        <tr>
                            <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-3 shadow-sm">
                                        <?= $initial; ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($data['mahasiswa']); ?></div>
                                        <div class="small text-muted">Mahasiswa Aktif</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold"><i class="fa-solid fa-microchip text-primary me-2"></i><?= htmlspecialchars($data['nama_alat']); ?></div>
                                <div class="small text-muted">ID Transaksi: #TRX-<?= str_pad($data['id'], 4, '0', STR_PAD_LEFT); ?></div>
                            </td>
                            <td class="text-center">
                                <div class="fw-bold text-dark"><?= date('d M Y', strtotime($data['tanggal'])); ?></div>
                                <div class="small text-muted">08:00 WIB</div>
                            </td>
                            <td class="text-center">

                                <?php if ($data['status'] == 'Menunggu') : ?>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="peminjaman_proses.php?id=<?= $data['id']; ?>&action=approve"
                                           class="btn btn-approve btn-sm"
                                           onclick="return confirm('Apakah Anda yakin ingin menyetujui peminjaman ini?')">
                                            <i class="fa-solid fa-check me-1"></i> Setujui
                                        </a>
                                        <a href="peminjaman_proses.php?id=<?= $data['id']; ?>&action=reject"
                                           class="btn btn-reject btn-sm"
                                           onclick="return confirm('Tolak pengajuan peminjaman ini?')">
                                            <i class="fa-solid fa-xmark me-1"></i> Tolak
                                        </a>
                                    </div>

                                <?php elseif ($data['status'] == 'Disetujui') : ?>
                                    <span class="badge-status bg-approved">
                                        <i class="fa-solid fa-circle-check"></i> Aktif Dipinjam
                                    </span>

                                <?php elseif ($data['status'] == 'Selesai') : ?>
                                    <span class="badge-status bg-returned">
                                        <i class="fa-solid fa-box-archive"></i> Telah Kembali
                                    </span>

                                <?php elseif ($data['status'] == 'Ditolak') : ?>
                                    <span class="badge-status bg-rejected">
                                        <i class="fa-solid fa-circle-xmark"></i> Ditolak
                                    </span>
                                <?php endif; ?>

                            </td>
                        </tr>
                    <?php 
                        endwhile; 
                    else : 
                    ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="opacity-25 mb-3">
                                    <i class="fa-solid fa-folder-open fa-4x"></i>
                                </div>
                                <h5 class="text-muted">Belum ada data peminjaman</h5>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>