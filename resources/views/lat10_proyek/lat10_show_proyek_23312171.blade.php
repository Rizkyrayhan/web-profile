<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $proyek->nama_proyek }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ $backUrl ?? route('lat10-proyek.index') }}" class="flex items-center gap-2 text-blue-700 hover:text-blue-800 font-semibold">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </nav>

    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">{{ $proyek->nama_proyek }}</h1>
            <p class="text-lg opacity-90">{{ $proyek->deskripsi }}</p>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                @if($proyek->gambar)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4"><i class="fas fa-image"></i> Preview</h2>
                    <img src="{{ asset('storage/' . $proyek->gambar) }}" alt="{{ $proyek->nama_proyek }}" class="w-full rounded-lg">
                </div>
                @endif

                @if($proyek->video)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4"><i class="fas fa-play-circle"></i> Video Demo</h2>
                    <div style="padding-bottom: 56.25%; position: relative;">
                        <iframe src="{{ $proyek->video }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" 
                                frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="font-bold text-lg mb-3"><i class="fas fa-info-circle"></i> Info Proyek</h3>
                    <div class="space-y-2 text-sm">
                        <div><strong>Tahun:</strong> {{ $proyek->tahun_proyek }}</div>
                        <div><strong>Jenis:</strong> {{ $proyek->jenis_proyek }}</div>
                        <div><strong>Durasi:</strong> {{ $proyek->durasi ?: '-' }}</div>
                    </div>
                </div>

                @if($proyek->tim)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="font-bold text-lg mb-3"><i class="fas fa-users"></i> Tim</h3>
                    @foreach(explode(',', $proyek->tim) as $member)
                    <div class="flex items-center gap-2 py-2">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                            {{ substr(trim($member), 0, 1) }}
                        </div>
                        <span class="text-sm">{{ trim($member) }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                <a href="{{ route('lat10-proyek.edit', $proyek->id) }}" class="block text-center px-4 py-3 bg-blue-700 text-white rounded-lg hover:bg-blue-800">
                    <i class="fas fa-edit"></i> Edit Proyek
                </a>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 text-white py-8 mt-12">
        <div class="text-center">© 2024 Pweb2 • Rizky Dwi Rayhan • 23312171</div>
    </footer>
</body>
</html>