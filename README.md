# Web Profile Portfolio - Rizky Dwi Rayhan

Portfolio website untuk menampilkan biodata, keahlian, dan proyek-proyek yang telah dikerjakan.

## Deskripsi Proyek

Aplikasi web portfolio yang dibangun menggunakan Laravel sebagai backend dan Tailwind CSS untuk frontend. Aplikasi ini menampilkan informasi pribadi, riwayat pendidikan, organisasi, kegiatan, portofolio proyek, dan keahlian yang dimiliki.

## Fitur Utama

- Dashboard biodata dengan informasi pribadi lengkap
- Manajemen keahlian dengan CRUD operations
- Manajemen proyek dengan upload gambar
- Responsive design untuk mobile dan desktop
- API endpoints untuk data keahlian dan proyek
- Search functionality untuk keahlian dan proyek
- Sidebar navigation yang user-friendly

## Teknologi yang Digunakan

- Laravel 12.46.0
- PHP 8.4.0
- MySQL
- Tailwind CSS
- Font Awesome 6.4.0
- JavaScript (Vanilla)

## Struktur Database

### Tabel: lat10_keahlians_23312171
- id: Primary Key
- nama_keahlian: VARCHAR(100)
- deskripsi: TEXT
- icon: VARCHAR(50)
- visible: BOOLEAN
- created_at, updated_at: TIMESTAMP

### Tabel: lat10_proyeks_23312171
- id: Primary Key
- nama_proyek: VARCHAR(150)
- tahun_proyek: INTEGER
- jenis_proyek: VARCHAR(100)
- tim: TEXT
- deskripsi: TEXT
- durasi: VARCHAR(50)
- gambar: VARCHAR(255)
- video: VARCHAR(255)
- visible: BOOLEAN
- created_at, updated_at: TIMESTAMP

## Instalasi dan Setup

### Prasyarat
- PHP 8.4 atau lebih tinggi
- Composer
- MySQL
- Node.js (opsional, jika menggunakan npm)

### Langkah Instalasi

1. Clone repository atau extract project
   
2. Install dependencies PHP
   ```
   composer install
   ```

3. Copy file environment
   ```
   cp .env.example .env
   ```

4. Generate application key
   ```
   php artisan key:generate
   ```

5. Konfigurasi database di file .env
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dbprofile_23312171
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migrasi database
   ```
   php artisan migrate
   ```

7. Jalankan seeder untuk data awal
   ```
   php artisan db:seed
   ```

8. Buat symlink untuk storage
   ```
   php artisan storage:link
   ```

9. Jalankan development server
   ```
   php artisan serve
   ```

10. Akses aplikasi di http://127.0.0.1:8000

## Konfigurasi Session

Aplikasi menggunakan file-based session driver untuk simplicity. Ubah di .env jika diperlukan:
```
SESSION_DRIVER=file
```

## Struktur Folder

```
project-root/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── lat10_Keahlian_Controller_23312171.php
│   │       └── lat10_Proyek_Controller_23312171.php
│   └── Models/
│       ├── lat10_Keahlian_23312171.php
│       └── lat10_Proyek_23312171.php
├── routes/
│   └── web.php
├── resources/
│   └── views/
│       ├── lat10_biodata_23312171.blade.php
│       ├── lat10_keahlian/
│       └── lat10_proyek/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── img/
│   ├── storage/
│   └── css/, js/
└── storage/
    └── app/public/lat10_proyek_23312171/
```

## Routes dan API Endpoints

### Web Routes

- GET / - Halaman biodata utama
- GET /lat10-keahlian - List keahlian
- GET /lat10-keahlian/create - Form tambah keahlian
- POST /lat10-keahlian - Simpan keahlian baru
- GET /lat10-keahlian/{id}/edit - Form edit keahlian
- PUT /lat10-keahlian/{id} - Update keahlian
- DELETE /lat10-keahlian/{id} - Hapus keahlian

- GET /lat10-proyek - List proyek
- GET /lat10-proyek/create - Form tambah proyek
- POST /lat10-proyek - Simpan proyek baru
- GET /lat10-proyek/{id} - Detail proyek
- GET /lat10-proyek/{id}/edit - Form edit proyek
- PUT /lat10-proyek/{id} - Update proyek
- DELETE /lat10-proyek/{id} - Hapus proyek

### API Routes

- GET /api/lat10-keahlian - Dapatkan semua keahlian (JSON)
- GET /api/lat10-keahlian/search - Search keahlian
- GET /api/lat10-keahlian/{id} - Detail keahlian

- GET /api/lat10-proyek - Dapatkan semua proyek (JSON)
- GET /api/lat10-proyek/search - Search proyek
- GET /api/lat10-proyek/{id} - Detail proyek

## Cara Penggunaan

### Menambah Keahlian

1. Klik menu "Kelola Keahlian" di sidebar
2. Klik tombol "Tambah Keahlian"
3. Isi form dengan data keahlian
4. Pilih icon dari dropdown
5. Klik "Simpan"

### Menambah Proyek

1. Klik menu "Kelola Proyek" di sidebar
2. Klik tombol "Tambah Proyek"
3. Isi form dengan data proyek
4. Upload gambar (opsional)
5. Masukkan link video YouTube embed (opsional)
6. Klik "Simpan"

### Mencari Data

Gunakan fitur search di halaman kelola keahlian atau proyek untuk mencari data berdasarkan keyword.

## Manajemen Asset Gambar

### Gambar Statis
Lokasi: public/img/
Akses: asset('img/pas_foto.jpeg')

### Gambar Upload Proyek
Lokasi: storage/app/public/lat10_proyek_23312171/
Akses: asset('storage/' . path_dari_database)

## Troubleshooting

### Error: Base table not found
Jalankan: php artisan migrate

### Error: Session table not found
Ganti SESSION_DRIVER ke file di .env
SESSION_DRIVER=file

### Gambar tidak muncul
Pastikan sudah jalankan: php artisan storage:link

### Error 404 pada API endpoint
Pastikan routes sudah didaftar di routes/web.php dengan benar

## Development Notes

- Menggunakan MVC architecture dengan Eloquent ORM
- API responses dalam format JSON
- Search menggunakan LIKE query dengan keyword
- Soft delete dapat ditambahkan di masa depan

## Author

Rizky Dwi Rayhan
NIM: 23312171
Program Studi: IF23B
Universitas Teknokrat Indonesia

## Lisensi

Private Project

## Catatan Penting

- Jangan commit .env ke version control
- Pastikan folder storage/app/public/lat10_proyek_23312171/ memiliki write permission
- Regular backup database sebelum update
- Test API endpoints sebelum integration dengan frontend