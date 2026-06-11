<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database sesuai sql kamu
    protected $table = 'mahasiswa';

    // Menentukan primary key tabel
    protected $primaryKey = 'id';

    public $incrementing = true;

    // Menonaktifkan timestamp karena tabel mahasiswa tidak punya created_at/updated_at
    public $timestamps = false;

    // Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'id',
        'ipk',
        'kehadiran',
        'sks_lulus',
        'status_kerja',
        'tepat_waktu'
    ];
}