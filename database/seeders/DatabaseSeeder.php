<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Data Proyek
        DB::table('lat10_proyeks_23312171')->insert([
            [
                'nama_proyek' => 'Website Portfolio',
                'tahun_proyek' => 2025,
                'jenis_proyek' => 'Web Development',
                'deskripsi' => 'Portfolio pribadi yang menampilkan biodata, keahlian, dan proyek-proyek yang telah dikerjakan.',
                'tim' => 'Individu',
                'durasi' => '3 bulan',
                'gambar' => 'project1.png',
                'video' => null,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_proyek' => 'Sistem Manajemen Inventori',
                'tahun_proyek' => 2025,
                'jenis_proyek' => 'Web Application',
                'deskripsi' => 'Aplikasi web untuk mengelola stok barang dengan fitur laporan dan analytics.',
                'tim' => 'Tim 3 orang',
                'durasi' => '2 bulan',
                'gambar' => 'project2.png',
                'video' => null,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_proyek' => 'Mobile App Todo List',
                'tahun_proyek' => 2024,
                'jenis_proyek' => 'Mobile Development',
                'deskripsi' => 'Aplikasi mobile untuk manajemen tugas harian dengan notifikasi reminder.',
                'tim' => 'Individu',
                'durasi' => '1 bulan',
                'gambar' => 'project3.png',
                'video' => null,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Seed Data Keahlian
        DB::table('lat10_keahlians_23312171')->insert([
            [
                'nama_keahlian' => 'PHP/Laravel',
                'deskripsi' => 'Backend framework PHP modern untuk membangun aplikasi web yang scalable',
                'icon' => 'fab fa-php',
                'level' => 3,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_keahlian' => 'HTML/CSS',
                'deskripsi' => 'Markup dan styling untuk membuat interface yang menarik dan responsive',
                'icon' => 'fab fa-html5',
                'level' => 3,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_keahlian' => 'JavaScript',
                'deskripsi' => 'Bahasa pemrograman untuk interaksi dinamis di frontend maupun backend',
                'icon' => 'fab fa-js-square',
                'level' => 2,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_keahlian' => 'MySQL',
                'deskripsi' => 'Database management system untuk menyimpan dan mengolah data aplikasi',
                'icon' => 'fas fa-database',
                'level' => 2,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_keahlian' => 'Tailwind CSS',
                'deskripsi' => 'Utility-first CSS framework untuk styling yang cepat dan efisien',
                'icon' => 'fas fa-paint-brush',
                'level' => 2,
                'visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
