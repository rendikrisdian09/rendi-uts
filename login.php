<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | AKADEMIKPRO</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0;
        }
        .card-login { 
            border: none; 
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            background: rgba(255, 255, 255, 0.95); 
            width: 100%; 
            max-width: 400px; 
            padding: 2.5rem;
            position: relative;
        }
        .brand-logo { 
            width: 80px; 
            height: 80px; 
            background: #4e73df; 
            border-radius: 20px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: -70px auto 20px; 
            color: white; 
            font-size: 2rem; 
            box-shadow: 0 8px 15px rgba(78, 115, 223, 0.3); 
        }
        .form-control { 
            border-radius: 12px; 
            padding: 12px 15px 12px 45px; 
            background-color: #f8f9fc; 
            border: 1px solid #d1d3e2;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
            border-color: #4e73df;
        }
        .input-group-icon { 
            position: absolute; 
            left: 15px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #4e73df; 
            z-index: 10; 
        }
        .btn-login { 
            background: linear-gradient(45deg, #4e73df, #224abe); 
            border: none; 
            border-radius: 12px; 
            padding: 12px; 
            font-weight: 600; 
            color: white;
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34, 74, 190, 0.4);
            color: white;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card-login animate__animated animate__fadeIn">
        <div class="brand-logo">
            <i class="fas fa-university"></i>
        </div>
        <div class="text-center mb-4">
            <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
            <p class="text-muted small">Masuk untuk mengelola sistem akademik</p>
        </div>

        <form method="post" action="loginsubmit.php">
            <div class="mb-3 position-relative">
                <i class="fas fa-user input-group-icon"></i>
                <input name="username" type="text" class="form-control" placeholder="Username" required autofocus>
            </div>
            
            <div class="mb-4 position-relative">
                <i class="fas fa-lock input-group-icon"></i>
                <input name="pass" type="password" class="form-control" placeholder="Password" required>
            </div>
            
            <button type="submit" class="btn btn-login w-100 shadow">MASUK SEKARANG</button>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">&copy; 2026 AKADEMIKPRO System</small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php 
// Gabungkan logika pengecekan pesan error
if( (isset($_GET['status']) && $_GET['status'] == 'error') || (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') ): 
?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Akses Ditolak!',
        text: 'Username atau Password yang Anda masukkan salah.',
        confirmButtonColor: '#4e73df',
        showClass: {
            popup: 'animate__animated animate__shakeX'
        },
        timer: 3000,
        timerProgressBar: true
    });
</script>
<?php endif; ?>

</body>
</html>