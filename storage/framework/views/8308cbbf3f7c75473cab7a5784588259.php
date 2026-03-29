<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Aspirasi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-soft: #5a67d8; --bg-body: #f8fafc; }
        body { background-color: var(--bg-body); font-family: 'Inter', sans-serif; color: #4a5568; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; position: fixed; background: #fff; border-right: 1px solid #edf2f7; z-index: 100; }
        .main { margin-left: 260px; padding: 40px; }
        
        /* Stats Card */
        .stat-card { border: none; border-radius: 20px; padding: 25px; transition: 0.3s; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
        .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; }

        /* Components */
        .card { border: none; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); background: #fff; }
        .filter-card { padding: 25px; margin-bottom: 30px; }
        
        /* Table */
        .table thead th { background: #f8fafc; color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.1em; border: none; padding: 15px; }
        .table td { vertical-align: middle; border-bottom: 1px solid #f1f5f9; padding: 1.2rem 15px; }
        
        /* Badge Status */
        .badge-status { padding: 8px 16px; border-radius: 12px; font-weight: 700; font-size: 0.75rem; display: inline-block; }
        .status-menunggu { background: #fee2e2; color: #991b1b; }
        .status-proses { background: #fef3c7; color: #92400e; }
        .status-selesai { background: #dcfce7; color: #166534; }

        /* Log History */
        .log-item { border-left: 2px solid #e2e8f0; padding-left: 20px; position: relative; margin-bottom: 25px; }
        .log-item::before { content: ""; width: 12px; height: 12px; background: var(--primary-soft); border: 3px solid #fff; border-radius: 50%; position: absolute; left: -7px; top: 5px; box-shadow: 0 0 0 2px #5a67d8; }
        
        /* Custom Button */
        .btn-white { background: #fff; border: 1px solid #e2e8f0; }
        .btn-white:hover { background: #f8fafc; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-4 shadow-sm">
    <div class="d-flex align-items-center mb-5 px-2">
        <div class="bg-primary text-white p-2 rounded-3 me-3"><i class="fas fa-bolt"></i></div>
        <h4 class="fw-bold text-dark mb-0">Aspirasi</h4>
    </div>
    
    <nav class="nav flex-column gap-2 h-100">
        <a href="#" class="nav-link active rounded-4 p-3 bg-primary text-white shadow-sm"><i class="fas fa-th-large me-2"></i> Dashboard</a>
        <a href="<?php echo e(route('logout')); ?>" class="nav-link text-danger mt-auto p-3 fw-bold"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </nav>
</div>

<div class="main">
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-1">Manajemen Aspirasi</h2>
            <p class="text-muted">Pantau dan tindak lanjuti laporan siswa hari ini.</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="bg-white p-2 rounded-pill shadow-sm d-inline-flex align-items-center px-3">
                <img src="https://ui-avatars.com/api/?name=Admin+School&background=5a67d8&color=fff" class="rounded-circle me-2" width="32">
                <span class="small fw-bold">Admin School</span>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="stat-icon bg-primary text-white shadow-sm"><i class="fas fa-envelope-open-text"></i></div>
                <h6 class="text-muted small fw-bold uppercase">Total Aspirasi</h6>
                <h2 class="fw-bold mb-0 text-dark"><?php echo e($aspirasi->count()); ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="stat-icon bg-warning text-white shadow-sm"><i class="fas fa-spinner"></i></div>
                <h6 class="text-muted small fw-bold uppercase">Sedang Proses</h6>
                <h2 class="fw-bold mb-0 text-dark"><?php echo e($aspirasi->where('status', 'Proses')->count()); ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="stat-icon bg-success text-white shadow-sm"><i class="fas fa-check-double"></i></div>
                <h6 class="text-muted small fw-bold uppercase">Sudah Selesai</h6>
                <h2 class="fw-bold mb-0 text-dark"><?php echo e($aspirasi->where('status', 'Selesai')->count()); ?></h2>
            </div>
        </div>
    </div>

    <div class="card filter-card border-0 mb-4">
        <form action="<?php echo e(route('admin.dashboard')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">CARI DATA</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0 shadow-none" placeholder="NIS atau isi laporan..." value="<?php echo e(request('search')); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">STATUS</label>
                <select name="status" class="form-select bg-light border-0">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" <?php echo e(request('status') == 'Menunggu' ? 'selected' : ''); ?>>Menunggu</option>
                    <option value="Proses" <?php echo e(request('status') == 'Proses' ? 'selected' : ''); ?>>Proses</option>
                    <option value="Selesai" <?php echo e(request('status') == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold shadow-sm">Terapkan Filter</button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-white w-100 py-2 rounded-3 text-muted small">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-9">
            <div class="card p-4">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>IDENTITAS SISWA</th>
                                <th>DETAIL LAPORAN</th>
                                <th>STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $aspirasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <span class="fw-bold d-block text-dark"><?php echo e($item->student->nama ?? 'Siswa Umum'); ?></span>
                                    <span class="text-muted small">NIS: <?php echo e($item->nis); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-primary mb-2 rounded-pill px-3"><?php echo e($item->category->ket_kategori); ?></span>
                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 280px;"><?php echo e($item->ket); ?></p>
                                </td>
                                <td>
                                    <span class="badge-status <?php echo e('status-'.strtolower($item->status)); ?>">
                                        <?php echo e($item->status); ?>

                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm rounded-3 overflow-hidden">
                                        <button class="btn btn-sm btn-white px-3" data-bs-toggle="modal" data-bs-target="#editModal<?php echo e($item->id); ?>">
                                            <i class="fas fa-reply text-primary"></i>
                                        </button>
                                        <form action="<?php echo e(route('admin.delete', $item->id)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-white px-3 border-start" onclick="return confirm('Hapus permanen data ini?')">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                    <p class="text-muted">Tidak ada data aspirasi ditemukan.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card p-4 h-100">
                <h6 class="fw-bold text-dark mb-4 d-flex align-items-center">
                    <i class="fas fa-history me-2 text-primary"></i> Log Update
                </h6>
                <div class="log-container">
                    <?php $__empty_1 = true; $__currentLoopData = $aspirasi->sortByDesc('updated_at')->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="log-item">
                        <small class="text-muted d-block fw-medium"><?php echo e($log->updated_at->diffForHumans()); ?></small>
                        <span class="small d-block fw-bold text-dark mb-1">ID #<?php echo e($log->id); ?> diupdate</span>
                        <div class="badge bg-light text-dark rounded-pill px-2 py-1" style="font-size: 10px;"><?php echo e($log->status); ?></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small">Belum ada aktivitas.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__currentLoopData = $aspirasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="editModal<?php echo e($item->id); ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-primary text-white p-4">
                <h5 class="fw-bold m-0"><i class="fas fa-comment-dots me-2"></i>Tanggapi Laporan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.feedback', $item->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4 bg-light">
                    <div class="bg-white p-3 rounded-4 mb-4 border">
                        <small class="text-muted fw-bold d-block mb-1">LAPORAN SISWA:</small>
                        <p class="small mb-0 text-dark"><?php echo e($item->ket); ?></p>
                    </div>

                    <label class="form-label small fw-bold text-muted uppercase">Update Status Kerja</label>
                    <select name="status" class="form-select mb-4 py-3 rounded-3 shadow-sm border-0">
                        <option value="Menunggu" <?php echo e($item->status == 'Menunggu' ? 'selected' : ''); ?>>Menunggu</option>
                        <option value="Proses" <?php echo e($item->status == 'Proses' ? 'selected' : ''); ?>>Proses</option>
                        <option value="Selesai" <?php echo e($item->status == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                    </select>
                    
                    <label class="form-label small fw-bold text-muted uppercase">Tanggapan Anda</label>
                    <textarea name="feedback" class="form-control rounded-3 border-0 shadow-sm" rows="5" placeholder="Tulis instruksi atau balasan untuk siswa..."><?php echo e($item->feedback); ?></textarea>
                </div>
                <div class="modal-footer border-0 p-4 bg-light pt-0">
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">Simpan & Kirim Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\pengaduan-sekolah\resources\views/admin_dashboard.blade.php ENDPATH**/ ?>