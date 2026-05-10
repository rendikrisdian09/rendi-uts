<?php
session_start();
include "koneksi.php"; 
if(!isset($_SESSION['username'])) { 
    header("location: login.php"); 
    exit(); 
}

$total_siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa"));
$avg_query = mysqli_fetch_array(mysqli_query($koneksi, "SELECT AVG(nilai) as rata FROM siswa"));
$rata_rata = round($avg_query['rata'], 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik | Sistem Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fe; }
        
        .main-navbar { background: #ffffff; border-bottom: 1px solid #e3e6f0; }
        
        .card-stats { border: none; border-radius: 15px; transition: transform 0.3s; }
        .card-stats:hover { transform: translateY(-5px); }
        .icon-circle { height: 50px; width: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        
        .table-card { border: none; border-radius: 20px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
        .table thead th { background-color: #f8f9fc; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: #4e73df; border: none; }
        .table tbody td { vertical-align: middle; color: #5a5c69; border-bottom: 1px solid #f1f1f1; }
        
        .badge-score { padding: 8px 12px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; }
        
        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; transition: 0.2s; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg main-navbar py-3 mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#"><i class="fas fa-university me-2"></i>AKADEMIK<span>PRO</span></a>
        <div class="ms-auto d-flex align-items-center">
            <div class="text-end me-3 d-none d-md-block">
                <p class="mb-0 small text-muted">Selamat Datang,</p>
                <p class="mb-0 fw-bold text-dark"><?php echo $_SESSION['username']; ?></p>
            </div>
            <div class="dropdown">
                <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=4e73df&color=fff" alt="mdo" 
                    width="40" height="40" class="rounded-circle shadow-sm">
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li><a class="dropdown-item py-2" href="javascript:void(0);" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt me-2 text-danger"></i> Keluar
                        </a>
                </ul>
            </div>
        </div>
    </div>
</nav>
<div class="container pb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark">Ringkasan Data</h4>
            <p class="text-muted">Kelola data nilai siswa secara efisien.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card card-stats shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary text-white shadow-sm"><i class="fas fa-users"></i></div>
                    <div class="ms-3">
                        <p class="text-muted small mb-0">Total Siswa</p>
                        <h4 class="fw-bold mb-0"><?php echo $total_siswa; ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-stats shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-success text-white shadow-sm"><i class="fas fa-chart-line"></i></div>
                    <div class="ms-3">
                        <p class="text-muted small mb-0">Rata-rata Nilai</p>
                        <h4 class="fw-bold mb-0"><?php echo $rata_rata; ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header bg-white py-4 px-4 border-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-list me-2 text-primary"></i>Daftar Nilai Siswa</h5>
            <a href="tambah.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-bold">
                <i class="fas fa-plus-circle me-2"></i>Tambah Siswa
            </a>
        </div>
        <div class="card-body px-0 pt-0">
            <div class="table-responsive px-4">
                <table class="table hover">
                    <thead>
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">NIS</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3 text-center">Nilai</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM siswa");
                        while($d = mysqli_fetch_array($query)){
                            $status = ($d['nilai'] >= 75) ? "Lulus" : "Remedial";
                            $badge_class = ($d['nilai'] >= 75) ? "bg-success-subtle text-success" : "bg-danger-subtle text-danger";
                        ?>
                        <tr>
                            <td class="fw-bold"><?php echo $no++; ?></td>
                            <td><span class="badge bg-light text-dark p-2 rounded-3 border fw-normal"><?php echo $d['nis']; ?></span></td>
                            <td class="fw-bold text-dark"><?php echo $d['nama']; ?></td>
                            <td class="text-center">
                                <h6 class="mb-0 fw-bold"><?php echo $d['nilai']; ?></h6>
                            </td>
                            <td class="text-center">
                                <span class="badge-score <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                            </td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn-action bg-warning-subtle text-warning shadow-sm me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="javascript:void(0);" 
                                    onclick="confirmDelete(<?php echo $d['id']; ?>)" 
                                    class="btn-action bg-danger-subtle text-danger shadow-sm" 
                                    title="Hapus">
                                     <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data siswa ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        border: 'none',
        borderRadius: '20px'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "hapus.php?id=" + id;
        }
    })
}
</script>
<script>
function confirmLogout() {
    Swal.fire({
        title: 'Ingin keluar?',
        text: "Pastikan semua pekerjaan Anda telah tersimpan.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4e73df',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal',
        borderRadius: '20px'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "logout.php";
        }
    })
}
</script>

</body>
</html>