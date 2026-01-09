<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lat10_Proyek_23312171 extends Model
{
    use HasFactory;

    protected $table = 'lat10_proyeks_23312171';
    protected $fillable = [
        'nama_proyek', 
        'tahun_proyek', 
        'jenis_proyek', 
        'tim', 
        'deskripsi', 
        'durasi', 
        'gambar', 
        'video', 
        'visible'
    ];
    protected $casts = ['visible' => 'boolean'];

    // Scope untuk hanya menampilkan data yang visible
    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where('nama_proyek', 'like', "%{$keyword}%")
                        ->orWhere('jenis_proyek', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%");
        }
        return $query;
    }

    // Scope untuk sorting
    public function scopeOrdered($query)
    {
        return $query->orderBy('tahun_proyek', 'desc')->orderBy('nama_proyek', 'asc');
    }
}