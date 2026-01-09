<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lat10 Tambah Proyek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-3xl font-bold mb-6">Tambah Proyek</h2>

            <form action="{{ route('lat10-proyek.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-semibold">Nama Proyek *</label>
                        <input type="text" name="nama_proyek" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block mb-1 font-semibold">Tahun *</label>
                        <input type="number" name="tahun_proyek" required min="2000" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-semibold">Jenis Proyek *</label>
                        <select name="jenis_proyek" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih --</option>
                            <option value="Komersil">Komersil</option>
                            <option value="Tugas">Tugas</option>
                            <option value="Project Akhir">Project Akhir</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Personal">Personal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-semibold">Durasi</label>
                        <input type="text" name="durasi" placeholder="Contoh: 1 bulan" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Tim Pengembang</label>
                    <input type="text" name="tim" placeholder="Pisahkan dengan koma" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Gambar Proyek</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG, GIF (Max 5MB)</p>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Link Video Demo (YouTube Embed)</label>
                    <input type="url" name="video" placeholder="https://www.youtube.com/embed/..." class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('lat10-proyek.index') }}" class="px-4 py-2 bg-gray-300 rounded-md">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>