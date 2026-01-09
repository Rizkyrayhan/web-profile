<!-- resources/views/lat10_proyek/lat10_index_proyek_23312171.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lat10 Kelola Proyek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">
    <div class="flex flex-1">
        <aside class="fixed top-0 left-0 w-64 h-full bg-gray-900 text-white shadow-lg z-50">
            <nav class="mt-5 px-3 space-y-2">
                <a href="{{ route('lat10.biodata') }}" class="flex items-center gap-2 p-2 rounded hover:bg-gray-800">
                    <i class="fas fa-home"></i> Biodata
                </a>
                <a href="{{ route('lat10-keahlian.index') }}" class="flex items-center gap-2 p-2 rounded hover:bg-gray-800">
                    <i class="fas fa-cog"></i> Kelola Keahlian
                </a>
                <a href="{{ route('lat10-proyek.index') }}" class="flex items-center gap-2 p-2 rounded bg-blue-700">
                    <i class="fas fa-briefcase"></i> Kelola Proyek
                </a>
            </nav>
        </aside>

        <main class="flex-1 lg:ml-64 flex flex-col">
            <div class="text-white py-10 bg-gradient-to-r from-blue-600 to-blue-800 text-center">
                <h1 class="text-4xl font-bold mb-2">Kelola Data Proyek</h1>
                <p class="text-lg opacity-90">Manajemen Proyek yang Pernah Dikerjakan</p>
            </div>

            <div class="p-6 flex-1">
                <section class="bg-white rounded-lg shadow-lg p-6">
                    <!-- Control Panel -->
                    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                        <a href="{{ route('lat10-proyek.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
                            <i class="fas fa-plus"></i> Tambah Proyek
                        </a>
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-500"></i>
                            <input type="text" id="searchInput" placeholder="Cari proyek..." 
                                   class="pl-10 pr-3 py-2 border rounded-md w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="overflow-x-auto hidden md:block">
                        <table class="w-full border-collapse border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 border-b text-center">Gambar</th>
                                    <th class="px-4 py-3 border-b text-left">Nama Proyek</th>
                                    <th class="px-4 py-3 border-b text-center">Tahun</th>
                                    <th class="px-4 py-3 border-b text-left">Jenis</th>
                                    <th class="px-4 py-3 border-b text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody" class="text-gray-700">
                                @foreach($proyeks as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 border-b text-center">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_proyek }}" class="w-16 h-16 object-cover rounded">
                                        @else
                                            <i class="fas fa-image text-3xl text-gray-400"></i>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b font-semibold">{{ $item->nama_proyek }}</td>
                                    <td class="px-4 py-3 border-b text-center">{{ $item->tahun_proyek }}</td>
                                    <td class="px-4 py-3 border-b">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">{{ $item->jenis_proyek }}</span>
                                    </td>
                                    <td class="px-4 py-3 border-b">
                                        <div class="flex gap-2 justify-center flex-wrap">
                                            <a href="{{ route('lat10-proyek.show', $item->id) }}" 
                                               class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                            <a href="{{ route('lat10-proyek.edit', $item->id) }}" 
                                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                                                <i class="fas fa-edit"></i> Ubah
                                            </a>
                                            <button type="button" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm btn-hapus" 
                                                    data-id="{{ $item->id }}" data-nama="{{ $item->nama_proyek }}">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card View -->
                    <div id="mobileCards" class="md:hidden grid gap-4">
                        @foreach($proyeks as $item)
                        <div class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_proyek }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-image text-5xl text-gray-400"></i>
                                </div>
                            @endif
                            <div class="p-4">
                                <div class="flex justify-between items-center mb-2">
                                    <h3 class="font-bold text-gray-800">{{ $item->nama_proyek }}</h3>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">{{ $item->tahun_proyek }}</span>
                                </div>
                                <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-sm mb-3">{{ $item->jenis_proyek }}</span>
                                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($item->deskripsi, 100) }}</p>
                                <div class="grid grid-cols-3 gap-2">
                                    <a href="{{ route('lat10-proyek.show', $item->id) }}" class="px-3 py-2 bg-green-500 text-white rounded hover:bg-green-600 text-xs text-center">Detail</a>
                                    <a href="{{ route('lat10-proyek.edit', $item->id) }}" class="px-3 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs text-center">Ubah</a>
                                    <button type="button" class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 text-xs btn-hapus" 
                                            data-id="{{ $item->id }}" data-nama="{{ $item->nama_proyek }}">Hapus</button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <!-- Footer -->
            <footer class="text-center py-4 text-white bg-gray-900 mt-auto">
                <p class="text-sm">© 2024 Pweb2-IF23B | Rizky Dwi Rayhan | 23312171</p>
            </footer>
        </main>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let timeout;
        document.getElementById('searchInput').addEventListener('input', (e) => {
            clearTimeout(timeout);
            timeout = setTimeout(async () => {
                const keyword = encodeURIComponent(e.target.value);
                const response = await fetch(`/api/lat10-proyek/search?keyword=${keyword}`);
                const result = await response.json();
                const tbody = document.getElementById('tableBody');
                
                if (!result.data || !result.data.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4">Tidak ada data</td></tr>';
                    return;
                }

                tbody.innerHTML = result.data.map(item => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 border-b text-center">
                            ${item.gambar ? `<img src="/storage/${item.gambar}" alt="${item.nama_proyek}" class="w-16 h-16 object-cover rounded">` : '<i class="fas fa-image text-3xl text-gray-400"></i>'}
                        </td>
                        <td class="px-4 py-3 border-b font-semibold">${item.nama_proyek}</td>
                        <td class="px-4 py-3 border-b text-center">${item.tahun_proyek}</td>
                        <td class="px-4 py-3 border-b"><span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">${item.jenis_proyek}</span></td>
                        <td class="px-4 py-3 border-b">
                            <div class="flex gap-2 justify-center">
                                <a href="/lat10-proyek/${item.id}" class="px-3 py-1 bg-green-500 text-white rounded text-sm">Detail</a>
                                <a href="/lat10-proyek/${item.id}/edit" class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">Ubah</a>
                                <button type="button" class="px-3 py-1 bg-red-500 text-white rounded text-sm btn-hapus" 
                                        data-id="${item.id}" data-nama="${item.nama_proyek}">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('');

                attachDeleteListeners();
            }, 500);
        });

        function attachDeleteListeners() {
            document.querySelectorAll('.btn-hapus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const nama = this.getAttribute('data-nama');
                    hapusProyek(id, nama);
                });
            });
        }

        async function hapusProyek(id, nama) {
            if (!confirm(`Hapus proyek "${nama}"?`)) return;
            
            try {
                const response = await fetch(`/lat10-proyek/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                
                const result = await response.json();
                
                if (response.ok && result.success) {
                    alert(result.message || 'Berhasil dihapus!');
                    location.reload();
                } else {
                    alert(result.message || 'Gagal menghapus data');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        }

        document.addEventListener('DOMContentLoaded', attachDeleteListeners);
    </script>
</body>
</html>