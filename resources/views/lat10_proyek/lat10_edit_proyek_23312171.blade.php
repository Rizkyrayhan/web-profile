<!-- resources/views/lat10_proyek/lat10_edit_proyek_23312171.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lat10 Edit Proyek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold">Edit Proyek</h2>
                <a href="{{ $backUrl ?? route('lat10-proyek.show', $proyek->id) }}" class="text-blue-700 hover:text-blue-800">
                    <i class="fas fa-times text-2xl"></i>
                </a>
            </div>

            <form action="{{ route('lat10-proyek.update', $proyek->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-semibold">Nama Proyek *</label>
                        <input type="text" name="nama_proyek" value="{{ $proyek->nama_proyek }}" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block mb-1 font-semibold">Tahun *</label>
                        <input type="number" name="tahun_proyek" value="{{ $proyek->tahun_proyek }}" required min="2000" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-semibold">Jenis Proyek *</label>
                        <select name="jenis_proyek" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih --</option>
                            <option value="Komersil" {{ $proyek->jenis_proyek == 'Komersil' ? 'selected' : '' }}>Komersil</option>
                            <option value="Tugas" {{ $proyek->jenis_proyek == 'Tugas' ? 'selected' : '' }}>Tugas</option>
                            <option value="Project Akhir" {{ $proyek->jenis_proyek == 'Project Akhir' ? 'selected' : '' }}>Project Akhir</option>
                            <option value="Freelance" {{ $proyek->jenis_proyek == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                            <option value="Personal" {{ $proyek->jenis_proyek == 'Personal' ? 'selected' : '' }}>Personal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-semibold">Durasi</label>
                        <input type="text" name="durasi" value="{{ $proyek->durasi }}" placeholder="Contoh: 1 bulan" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Tim Pengembang</label>
                    <input type="text" name="tim" value="{{ $proyek->tim }}" placeholder="Pisahkan dengan koma" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $proyek->deskripsi }}</textarea>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Gambar Proyek</label>
                    @if($proyek->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $proyek->gambar) }}" alt="{{ $proyek->nama_proyek }}" class="w-48 h-auto rounded border">
                    </div>
                    @endif
                    <input type="file" name="gambar" accept="image/*" class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar</p>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Link Video Demo (YouTube Embed)</label>
                    <input type="url" name="video" value="{{ $proyek->video }}" placeholder="https://www.youtube.com/embed/..." class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ $backUrl ?? route('lat10-proyek.show', $proyek->id) }}" class="px-4 py-2 bg-gray-300 rounded-md">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">Update</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
