<?php

// app/Models/lat10_Keahlian_23312171.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lat10_Keahlian_23312171 extends Model
{
    use HasFactory;

    protected $table = 'lat10_keahlians_23312171';
    protected $fillable = ['nama_keahlian', 'deskripsi', 'icon', 'visible'];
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
            return $query->where('nama_keahlian', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%");
        }
        return $query;
    }

    // Scope untuk sorting
    public function scopeOrdered($query)
    {
        return $query->orderBy('nama_keahlian', 'asc');
    }
}