<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Aspirasi Siswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; color: #334155; }
        .soft-card { border: none; border-radius: 24px; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.02); transition: 0.3s; }
        .header-section { background: white; padding: 18px 0; border-bottom: 1px solid #e2e8f0; margin-bottom: 30px; }
        
        /* Form Styling */
        .form-label { font-size: 0.75rem; font-weight: 700; color: #64748b; letter-spacing: 0.05em; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 12px; border: 1.5px solid #f1f5f9; padding: 12px 16px; font-size: 0.95rem; }
        .form-control:focus { border-color: #5a67d8; box-shadow: 0 0 0 4px rgba(90, 103, 216, 0.1); }
        
        .btn-soft { background-color: #5a67d8; color: white; border-radius: 14px; font-weight: 600; padding: 14px; border: none; transition: 0.3s; width: 100%; }
        .btn-soft:hover { background-color: #4c51bf; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(90, 103, 216, 0.2); }

        /* Status & Badges */
        .status-badge { padding: 6px 14px; border-radius: 99px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .status-Menunggu { background: #f1f5f9; color: #475569; }
        .status-Proses { background: #fffbeb; color: #b45309; }
        .status-Selesai { background: #f0fdf4; color: #15803d; }

        /* History Card */
        .history-item { border: 1px solid #f1f5f9; border-radius: 18px; padding: 20px; margin-bottom: 15px; background: #fff; }
        .feedback-box { background: #f8fafc; border-left: 4px solid #5a67d8; border-radius: 10px; padding: 15px; margin-top: 12px; font-size: 0.85rem; }
        
        /* Custom Scrollbar */
        .histori-container::-webkit-scrollbar { width: 6px; }
        .histori-container::-webkit-scrollbar-track { background: transparent; }
        .histori-container::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body>

<div class="header-section shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white p-2 rounded-3 me-3"><i class="fas fa-bullhorn"></i></div>
            <h5 class="fw-bold mb-0">Layanan Aspirasi</h5>
        </div>
        <a href="/" class="btn btn-light btn-sm rounded-pill px-4 border">Kembali ke Beranda</a>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="soft-card p-4">
                <h5 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="fas fa-paper-plane me-2 text-primary"></i> Buat Laporan
                </h5>
                
                <?php if(session('success')): ?>
                    <div class="alert alert-success border-0 rounded-4 small mb-4 py-3 shadow-sm">
                        <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('aspirasi.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label uppercase">NOMOR INDUK SISWA (NIS)</label>
                        <input type="number" name="nis" class="form-control" placeholder="Contoh: 12345" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label uppercase">LOKASI KEJADIAN</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Misal: Kantin, Kelas 11-B" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label uppercase">KATEGORI LAPORAN</label>
                        <select name="category_id" class="form-select">
                            <?php $__currentLoopData = \App\Models\Category::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->ket_kategori); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label uppercase">ISI ASPIRASI / KELUHAN</label>
                        <textarea name="ket" class="form-control" rows="5" placeholder="Tuliskan detail laporan Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-soft shadow-sm">Kirim Aspirasi Sekarang</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="soft-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-history me-2 text-primary"></i> Riwayat Terbaru</h5>
                    <form action="<?php echo e(route('aspirasi.form')); ?>" method="GET" class="d-flex gap-2">
                        <input type="number" name="cari_nis" class="form-control form-control-sm border-0 bg-light" placeholder="Filter NIS..." value="<?php echo e(request('cari_nis')); ?>" style="width: 140px; border-radius: 8px;">
                        <button class="btn btn-primary btn-sm rounded-3" type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <div class="histori-container px-1" style="max-height: 620px; overflow-y: auto;">
                    <?php $__empty_1 = true; $__currentLoopData = $histori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="history-item shadow-sm">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="status-badge status-<?php echo e($h->status); ?>"><?php echo e($h->status); ?></span>
                                    <small class="text-muted ms-2 fw-medium"><i class="far fa-clock me-1"></i><?php echo e($h->created_at->diffForHumans()); ?></small>
                                </div>
                                <span class="badge bg-light text-primary border rounded-pill px-3"><?php echo e($h->category->ket_kategori); ?></span>
                            </div>
                            
                            <p class="mb-3 text-dark leading-relaxed" style="font-size: 0.95rem;"><?php echo e($h->ket); ?></p>
                            
                            <div class="feedback-box">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 20px; height: 20px; font-size: 10px;">
                                        <i class="fas fa-reply"></i>
                                    </div>
                                    <strong class="text-dark" style="font-size: 0.8rem;">Respon Admin</strong>
                                </div>
                                <span class="text-secondary italic">
                                    <?php echo e($h->feedback ?? 'Laporan telah diterima dan sedang menunggu antrian tindak lanjut.'); ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-5 border rounded-4 border-dashed bg-light">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3 opacity-25"></i>
                            <p class="text-muted mb-0 fw-medium">Belum ada aspirasi yang dikirim.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\pengaduan-sekolah\resources\views/index.blade.php ENDPATH**/ ?>