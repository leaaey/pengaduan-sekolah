<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'nis';
public $incrementing = false;
protected $fillable = ['nis', 'nama', 'kelas', 'password'];
}
