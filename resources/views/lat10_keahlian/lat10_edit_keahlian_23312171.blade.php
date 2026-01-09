<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lat10 Edit Keahlian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-6 text-center">Edit Keahlian</h2>

            <form action="{{ route('lat10-keahlian.update', $keahlian->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-1 font-semibold">Nama Keahlian *</label>
                    <input type="text" name="nama_keahlian" value="{{ $keahlian->nama_keahlian }}" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Deskripsi *</label>
                    <textarea name="deskripsi" rows="3" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $keahlian->deskripsi }}</textarea>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Icon *</label>
                    <select name="icon" id="iconSelect" required class="w-full border px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Icon --</option>
                        <option value="fa-code" {{ $keahlian->icon == 'fa-code' ? 'selected' : '' }}>Code</option>
                        <option value="fa-laptop-code" {{ $keahlian->icon == 'fa-laptop-code' ? 'selected' : '' }}>Laptop Code</option>
                        <option value="fa-mobile-alt" {{ $keahlian->icon == 'fa-mobile-alt' ? 'selected' : '' }}>Mobile</option>
                        <option value="fa-database" {{ $keahlian->icon == 'fa-database' ? 'selected' : '' }}>Database</option>
                        <option value="fa-server" {{ $keahlian->icon == 'fa-server' ? 'selected' : '' }}>Server</option>
                        <option value="fa-pencil-ruler" {{ $keahlian->icon == 'fa-pencil-ruler' ? 'selected' : '' }}>Pencil Ruler</option>
                        <option value="fa-palette" {{ $keahlian->icon == 'fa-palette' ? 'selected' : '' }}>Palette</option>
                        <option value="fa-network-wired" {{ $keahlian->icon == 'fa-network-wired' ? 'selected' : '' }}>Network</option>
                    </select>
                    <div class="flex items-center gap-3 mt-3">
                        <i id="iconPreview" class="fas {{ $keahlian->icon }} text-blue-600 text-3xl"></i>
                        <span id="iconText" class="text-gray-600">Icon: {{ $keahlian->icon }}</span>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('lat10-keahlian.index') }}" class="px-4 py-2 bg-gray-300 rounded-md">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('iconSelect').addEventListener('change', (e) => {
            const icon = e.target.value;
            if (icon) {
                document.getElementById('iconPreview').className = `fas ${icon} text-blue-600 text-3xl`;
                document.getElementById('iconText').textContent = `Icon: ${icon}`;
            }
        });
    </script>
</body>
</html>