<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi - Soft Theme</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .btn-soft { background-color: #5a67d8; color: white; border-radius: 10px; font-weight: 600; }
        .btn-soft:hover { background-color: #4c51bf; color: white; }
        .badge-status { padding: 8px 12px; border-radius: 8px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="color: #4a5568;">Lacak Aspirasi Saya</h2>
                    <p class="text-muted">Masukkan NIS untuk melihat histori laporan dan umpan balik admin</p>
                </div>

                <div class="card p-4 mb-4">
                    <form action="{{ route('aspirasi.histori') }}" method="GET" class="d-flex gap-2">
                        <input type="number" name="cari_nis" class="form-control form-control-lg shadow-sm" 
                               placeholder="Masukkan NIS Anda..." value="{{ request('cari_nis') }}" required>
                        <button type="submit" class="btn btn-soft px-4">Cek Status</button>
                    </form>
                </div>

                @if(request('cari_nis'))
                    @if($data->count() > 0)
                        @foreach($data as $h)
                        <div class="card mb-3 p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <small class="text-muted">{{ $h->created_at->format('d M Y') }}</small>
                                    <h5 class="fw-bold text-primary mt-1">{{ $h->category->ket_kategori }}</h5>
                                    <p class="mb-3">{{ $h->ket }}</p>
                                    
                                    <div class="p-3 rounded-3 border-start border-4 border-primary bg-light shadow-sm">
                                        <small class="fw-bold text-dark">Umpan Balik Admin:</small><br>
                                        <span class="text-muted">{{ $h->feedback ?? 'Admin belum memberikan tanggapan.' }}</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge badge-status {{ $h->status == 'Selesai' ? 'bg-success' : ($h->status == 'Proses' ? 'bg-warning' : 'bg-secondary') }}">
                                        {{ $h->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="card p-5 text-center shadow-sm">
                            <h5 class="text-muted">NIS {{ request('cari_nis') }} tidak ditemukan dalam riwayat kami.</h5>
                        </div>
                    @endif
                @endif

                <div class="text-center mt-4">
                    <a href="/" class="text-decoration-none text-muted">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>