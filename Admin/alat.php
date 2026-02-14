<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("location:../auth/login.php");
    exit;
}

// Variabel untuk notifikasi
$status_action = "";

// Proses hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $delete = mysqli_query($conn,"DELETE FROM alat WHERE id='$id'");
    if($delete) $status_action = "deleted";
}

// Ambil data untuk edit
$a = null;
if(isset($_GET['edit'])){
    $id_edit = $_GET['edit'];
    $q_edit = mysqli_query($conn,"SELECT * FROM alat WHERE id='$id_edit'");
    $a = mysqli_fetch_assoc($q_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Alat | Labkom Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            --bg-soft: #f8fafc;
        }

        body { 
            background-color: var(--bg-soft); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
        }

        /* Card Modernization */
        .glass-card {
            background: white;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        /* Form Styling */
        .form-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            transition: all 0.2s;
        }

        .form-control:focus {
            background: white;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        }

        /* Table Styling */
        .table {
            --bs-table-hover-bg: #f1f5f9;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            padding: 1.25rem 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Action Buttons */
        .btn-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .btn-edit { background: #fef9c3; color: #a16207; border: none; }
        .btn-edit:hover { background: #fde047; transform: scale(1.1); }
        
        .btn-delete { background: #fee2e2; color: #b91c1c; border: none; }
        .btn-delete:hover { background: #fecaca; transform: scale(1.1); }

        .btn-submit {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            color: white;
        }

        /* Badge Custom */
        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .stock-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold text-slate-900 mb-1">Inventaris Alat</h2>
            <p class="text-muted mb-0">Manajemen ketersediaan perangkat laboratorium komputer.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="dashboard.php" class="btn btn-white border-0 shadow-sm rounded-pill px-4 py-2">
                <i class="fas fa-chevron-left me-2 small"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-card p-4 sticky-top" style="top: 2rem; z-index: 10;">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="fas <?= isset($_GET['edit']) ? 'fa-pen-to-square' : 'fa-plus' ?> text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-0"><?= isset($_GET['edit']) ? 'Ubah Informasi' : 'Tambah Alat' ?></h5>
                </div>

                <form action="alat_proses.php" method="post">
                    <input type="hidden" name="id" value="<?= @$a['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Perangkat</label>
                        <input type="text" name="nama_alat" class="form-control" placeholder="Misal: Router Cisco X-20" value="<?= @$a['nama_alat']; ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Kuantitas (Stok)</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" value="<?= @$a['stok']; ?>" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-submit shadow-sm">
                            <?= isset($_GET['edit']) ? 'Simpan Perubahan' : 'Daftarkan Alat' ?>
                        </button>
                        <?php if(isset($_GET['edit'])): ?>
                            <a href="alat.php" class="btn btn-link text-muted small text-decoration-none text-center">Batalkan Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-card overflow-hidden">
                <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Total Alat Terdaftar <span class="badge bg-secondary ms-2 rounded-pill"><?= mysqli_num_rows(mysqli_query($conn,"SELECT id FROM alat")) ?></span></h6>
                </div>
                
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="80" class="text-center">#</th>
                                <th>Spesifikasi Alat</th>
                                <th width="150" class="text-center">Ketersediaan</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($conn,"SELECT * FROM alat ORDER BY id DESC");
                            $no=1;
                            while($d=mysqli_fetch_assoc($q)):
                                $is_out_of_stock = ($d['stok'] <= 0);
                            ?>
                            <tr>
                                <td class="text-center text-muted small"><?= $no++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 bg-light rounded-3 me-3 text-primary">
                                            <i class="fas fa-microchip fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= $d['nama_alat']; ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Ref: ID-<?= str_pad($d['id'], 4, "0", STR_PAD_LEFT); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="badge-status d-inline-flex align-items-center <?= $is_out_of_stock ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?>">
                                        <span class="stock-indicator <?= $is_out_of_stock ? 'bg-danger' : 'bg-success' ?>"></span>
                                        <?= $d['stok']; ?> Unit
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="alat.php?edit=<?= $d['id']; ?>" class="btn-icon btn-edit" title="Ubah Data">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <button onclick="confirmDelete(<?= $d['id']; ?>)" class="btn-icon btn-delete" title="Hapus Permanen">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if(mysqli_num_rows($q) == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                    <p class="text-muted">Gudang alat masih kosong.</p>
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

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus data?',
        text: "Menghapus alat akan mempengaruhi riwayat peminjaman yang terkait!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus Data',
        cancelButtonText: 'Batal',
        border: 'none',
        borderRadius: '20px'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "alat.php?hapus=" + id;
        }
    })
}
</script>

<?php if($status_action == "deleted"): ?>
<script>
    Swal.fire({
        title: 'Dihapus!',
        text: 'Data inventaris telah diperbarui.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

</body>
</html>