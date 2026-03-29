<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aspiration extends Model
{
    protected $fillable = ['nis', 'category_id', 'lokasi', 'ket', 'status', 'feedback'];

    // Relasi ke kategori
    public function category() {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke siswa (Optional)
    public function student() {
        return $this->belongsTo(Student::class, 'nis', 'nis');
    }
}