<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Aspirasi Siswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa; 
            color: #495057;
            height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-choice {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: #ffffff;
            height: 100%;
        }
        .card-choice:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
        }
        /* Warna Biru Soft untuk Siswa */
        .btn-soft-blue {
            background-color: #e3f2fd;
            color: #0d6efd;
            border: none;
            font-weight: 600;
        }
        /* Warna Hijau Soft untuk Histori */
        .btn-soft-green {
            background-color: #e6fffa;
            color: #38b2ac;
            border: none;
            font-weight: 600;
        }
        /* Warna Abu Soft untuk Admin */
        .btn-soft-dark {
            background-color: #f1f3f5;
            color: #343a40;
            border: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container text-center">
        <h1 class="mb-2 fw-bold" style="color: #5a67d8;">Layanan Aspirasi Sekolah</h1>
        <p class="mb-5 text-muted">Sampaikan aspirasimu dan pantau perkembangannya dengan mudah.</p>
        
        <div class="row justify-content-center g-4">
            
            <div class="col-md-4">
                <a href="<?php echo e(route('aspirasi.form')); ?>" class="text-decoration-none">
                    <div class="card card-choice p-4 shadow-sm">
                        <div class="card-body">
                            <div class="display-5 mb-3">✍️</div>
                            <h4 class="fw-bold mb-3 text-dark">Kirim Aspirasi</h4>
                            <p class="small text-muted mb-4">Laporkan keluhan atau saran fasilitas sekolah di sini.</p>
                            <span class="btn btn-soft-blue w-100 py-2">Buka Form</span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="<?php echo e(route('login')); ?>" class="text-decoration-none">
                    <div class="card card-choice p-4 shadow-sm">
                        <div class="card-body">
                            <div class="display-5 mb-3">🛡️</div>
                            <h4 class="fw-bold mb-3 text-dark">Login Admin</h4>
                            <p class="small text-muted mb-4">Khusus petugas untuk mengelola laporan yang masuk.</p>
                            <span class="btn btn-soft-dark w-100 py-2">Masuk Panel</span>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\pengaduan-sekolah\resources\views/welcome.blade.php ENDPATH**/ ?>