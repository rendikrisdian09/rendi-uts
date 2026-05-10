<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['username'])) { header("location: login.php"); exit(); }

// Mengambil data berdasarkan ID yang dikirim melalui URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$data = mysqli_fetch_array($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Nilai Siswa | AkademikPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .container { padding-top: 50px; padding-bottom: 50px; }
        .edit-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #ffffff;
        }
        .card-header-gradient {
            background: linear-gradient(45deg, #f6ad55, #ed8936); /* Warna orange untuk Edit */
            color: white;
            padding: 30px;
            border: none;
            text-align: center;
        }
        .card-header-gradient i { font-size: 3rem; margin-bottom: 15px; opacity: 0.8; }
        .form-label { font-weight: 600; color: #ed8936; margin-bottom: 8px; }
        .input-group-text { background-color: #fffaf0; border-right: none; color: #ed8936; }
        .form-control { border-left: none; padding: 12px; border-radius: 0 10px 10px 0; }
        .form-control:focus { box-shadow: none; border-color: #dee2e6; background-color: #fff; }
        .btn-update {
            background: linear-gradient(45deg, #f6ad55, #ed8936);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(237, 137, 54, 0.4);
        }
        .btn-back { border-radius: 10px; padding: 12px; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <a href="index.php" class="btn text-muted mb-3 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>

            <div class="card edit-card">
                <div class="card-header-gradient">
                    <i class="fas fa-user-edit"></i>
                    <h3 class="fw-bold mb-0">Edit Data Siswa</h3>
                    <p class="small mb-0 opacity-75">Perbarui informasi nilai siswa di bawah ini</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form method="post" action="proses_edit.php">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                        
                        <div class="mb-4">
                            <label for="nis" class="form-label">Nomor Induk Siswa (NIS)</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" name="nis" class="form-control" id="nis" 
                                       value="<?php echo $data['nis']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nama" class="form-label">Nama Lengkap Siswa</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="nama" class="form-control" id="nama" 
                                       value="<?php echo $data['nama']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nilai" class="form-label">Nilai Akademik</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text"><i class="fas fa-star"></i></span>
                                <input type="number" name="nilai" class="form-control" id="nilai" 
                                       min="0" max="100" value="<?php echo $data['nilai']; ?>" required>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-8">
                                <button type="submit" class="btn btn-warning btn-update w-100 text-white">
                                    <i class="fas fa-sync-alt me-2"></i>Perbarui Data
                                </button>
                            </div>
                            <div class="col-4">
                                <a href="index.php" class="btn btn-light btn-back w-100 border">
                                    Batal
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <div class="text-center mt-4 text-muted small">
                &copy; 2026 Portal Akademik Pro
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>