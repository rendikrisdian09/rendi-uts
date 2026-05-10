<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['username'])) { header("location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai Siswa | AkademikPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .container {
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .form-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #ffffff;
        }
        .card-header-gradient {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
            padding: 30px;
            border: none;
            text-align: center;
        }
        .card-header-gradient i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        .form-label {
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 8px;
        }
        .input-group-text {
            background-color: #f8f9fc;
            border-right: none;
            color: #4e73df;
        }
        .form-control {
            border-left: none;
            padding: 12px;
            border-radius: 0 10px 10px 0;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }
        .btn-save {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            background: linear-gradient(45deg, #224abe, #4e73df);
        }
        .btn-back {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <a href="index.php" class="btn text-muted mb-3 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>

            <div class="card form-card">
                <div class="card-header-gradient">
                    <i class="fas fa-graduation-cap"></i>
                    <h3 class="fw-bold mb-0">Input Nilai Siswa</h3>
                    <p class="small mb-0 opacity-75">Lengkapi formulir di bawah ini dengan benar</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form method="post" action="proses_tambah.php">
                        
                        <div class="mb-4">
                            <label for="nis" class="form-label">Nomor Induk Siswa (NIS)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" name="nis" class="form-control" id="nis" placeholder="Contoh: 2024001" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nama" class="form-label">Nama Lengkap Siswa</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nilai" class="form-label">Nilai Akademik</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-star"></i></span>
                                <input type="number" name="nilai" class="form-control" id="nilai" min="0" max="100" placeholder="0 - 100" required>
                            </div>
                            <div class="form-text mt-2 text-muted italic">
                                *Masukkan angka dalam rentang 0 sampai 100.
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="col-8">
                                <button type="submit" class="btn btn-primary btn-save w-100 text-white">
                                    <i class="fas fa-save me-2"></i>Simpan Data
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="reset" class="btn btn-light btn-back w-100 border">
                                    Reset
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <div class="text-center mt-4 text-muted">
                <small>&copy; 2026 Portal Akademik Pro</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>