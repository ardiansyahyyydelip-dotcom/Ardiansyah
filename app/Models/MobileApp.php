<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileApp extends Model
{
    use HasFactory;

    // Ini yang ngizinin data masuk ke database
    protected $fillable = [
        'nama_aplikasi', 
        'developer', 
        'versi', 
        'deskripsi', 
        'gambar'
    ];
}