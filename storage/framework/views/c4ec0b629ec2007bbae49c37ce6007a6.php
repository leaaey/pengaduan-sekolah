<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Pengaduan Sekolah</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            height: 100vh;
        }
        .login-card {
            border-radius: 20px;
            border: none;
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
            padding: 10px;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
        }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container card login-card p-5 shadow-lg" style="max-width: 420px;">
        <div class="text-center mb-4">
            <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
            <h3 class="fw-bold">Admin Login</h3>
            <p class="text-muted small">Silakan masuk untuk mengelola aspirasi</p>
        </div>

        <?php if(session('error')): ?> 
            <div class="alert alert-danger border-0 small">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo e(session('error')); ?>

            </div> 
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control bg-light border-start-0" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 shadow-sm">
                Masuk Sekarang <i class="fas fa-sign-in-alt ms-1"></i>
            </button>
            
            <div class="text-center mt-4">
                <a href="/" class="text-decoration-none small text-muted">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Form Siswa
                </a>
            </div>
        </form>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\pengaduan-sekolah\resources\views/login.blade.php ENDPATH**/ ?>