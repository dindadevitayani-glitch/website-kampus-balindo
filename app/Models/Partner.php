<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    // Jika Anda belum menambahkan properti $fillable, tambahkan ini agar data bisa disimpan:
    protected $fillable = ['name', 'logo'];
}