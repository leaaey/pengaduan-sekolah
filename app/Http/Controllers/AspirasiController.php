<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Student;
use Illuminate\Support\Facades\Session;

class AspirasiController extends Controller
{
    // 1. Menampilkan Form Input Aspirasi & Histori Umum (Siswa)
    public function index(Request $request) 
    {
        $query = Aspiration::with('category')->orderBy('created_at', 'desc');

        if ($request->has('cari_nis') && $request->cari_nis != '') {
            $query->where('nis', $request->cari_nis);
        }

        $histori = $query->get();
        return view('index', compact('histori'));
    }

    // 2. Menyimpan Data Aspirasi ke Database
    public function store(Request $request) 
    {
        $request->validate([
            'nis'         => 'required|numeric',
            'lokasi'      => 'required',
            'category_id' => 'required',
            'ket'         => 'required'
        ]);

        // Simpan data tanpa cek relasi Student (agar fleksibel untuk semua NIS)
        Aspiration::create([
            'nis'         => $request->nis,
            'category_id' => $request->category_id,
            'lokasi'      => $request->lokasi,
            'ket'         => $request->ket,
            'status'      => 'Menunggu'
        ]);

        return back()->with('success', 'Aspirasi berhasil dikirim!');
    }

    // 3. Menampilkan Dashboard Admin
    public function adminIndex(Request $request) 
    {
        if (!Session::has('login_as') || Session::get('login_as') !== 'admin') {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $query = Aspiration::with(['category', 'student']);

        // Logika Filter Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Logika Search NIS atau Keterangan
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('ket', 'like', '%' . $request->search . '%');
            });
        }

        $aspirasi = $query->orderBy('created_at', 'desc')->get();
        
        return view('admin_dashboard', compact('aspirasi'));
    }

    // 4. Update Feedback & Status oleh Admin
    public function updateFeedback(Request $request, $id) 
    {
        $request->validate([
            'feedback' => 'required',
            'status'   => 'required'
        ]);

        $item = Aspiration::findOrFail($id);
        $item->update([
            'feedback' => $request->feedback,
            'status'   => $request->status
        ]);

        return back()->with('success', 'Berhasil memberikan umpan balik!');
    }

    // 5. Menghapus Data Aspirasi
    public function destroy($id) 
    {
        $item = Aspiration::findOrFail($id);
        $item->delete();
        return back()->with('success', 'Laporan berhasil dihapus!');
    }

    // 6. Cek Histori Spesifik Berdasarkan NIS (Untuk Siswa)
    public function histori(Request $request) 
    {
        $data = [];
        if ($request->has('cari_nis') && $request->cari_nis != '') {
            $data = Aspiration::where('nis', $request->cari_nis)
                              ->with('category')
                              ->orderBy('created_at', 'desc')
                              ->get();
        }

        return view('histori', compact('data'));
    }
}