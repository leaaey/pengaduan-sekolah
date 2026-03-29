<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['ket_kategori'];

    public function aspirations()
    {
        return $this->hasMany(Aspiration::class, 'category_id');
    }
}