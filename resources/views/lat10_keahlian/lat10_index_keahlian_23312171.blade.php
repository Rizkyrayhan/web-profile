<!-- resources/views/lat10_keahlian/lat10_index_keahlian_23312171.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lat10 Kelola Keahlian</title>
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
                <a href="{{ route('lat10-keahlian.index') }}" class="flex items-center gap-2 p-2 rounded bg-blue-700">
                    <i class="fas fa-cog"></i> Kelola Keahlian
                </a>
                <a href="{{ route('lat10-proyek.index') }}" class="flex items-center gap-2 p-2 rounded hover:bg-gray-800">
                    <i class="fas fa-briefcase"></i> Kelola Proyek
                </a>
            </nav>
        </aside>

        <main class="flex-1 lg:ml-64 flex flex-col">
            <div class="text-center text-white py-10 bg-gradient-to-r from-blue-600 to-blue-800">
                <h1 class="text-4xl font-bold mb-2">Kelola Keahlian</h1>
                <p class="text-lg opacity-90">Manajemen Data Keahlian & Kompetensi</p>
            </div>

            <div class="p-6 flex-1">
                <section class="bg-white rounded-lg shadow-lg p-6">
                    <!-- Control Panel -->
                    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                        <a href="{{ route('lat10-keahlian.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
                            <i class="fas fa-plus"></i> Tambah Keahlian
                        </a>
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-500"></i>
                            <input type="text" id="searchInput" placeholder="Cari keahlian..." 
                                   class="pl-10 pr-3 py-2 border rounded-md w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="overflow-x-auto hidden md:block">
                        <table class="w-full border-collapse border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 border-b text-left">Icon</th>
                                    <th class="px-4 py-3 border-b text-left">Nama Keahlian</th>
                                    <th class="px-4 py-3 border-b text-left">Deskripsi</th>
                                    <th class="px-4 py-3 border-b text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody" class="text-gray-700">
                                @foreach($keahlians as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 border-b text-center">
                                        <i class="fas {{ $item->icon }} text-2xl text-blue-600"></i>
                                    </td>
                                    <td class="px-4 py-3 border-b font-semibold">{{ $item->nama_keahlian }}</td>
                                    <td class="px-4 py-3 border-b">{{ Str::limit($item->deskripsi, 50) }}</td>
                                    <td class="px-4 py-3 border-b">
                                        <div class="flex gap-2 justify-center flex-wrap">
                                            <a href="{{ route('lat10-keahlian.edit', $item->id) }}" 
                                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                                                <i class="fas fa-edit"></i> Ubah
                                            </a>
                                            <button type="button" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm btn-hapus" 
                                                    data-id="{{ $item->id }}" data-nama="{{ $item->nama_keahlian }}">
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
                        @foreach($keahlians as $item)
                        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-4 hover:shadow-lg transition">
                            <div class="flex items-start gap-4 mb-3">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas {{ $item->icon }} text-2xl text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800">{{ $item->nama_keahlian }}</h3>
                                    <p class="text-sm text-gray-600">{{ Str::limit($item->deskripsi, 100) }}</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('lat10-keahlian.edit', $item->id) }}" class="flex-1 px-3 py-2 bg-yellow-500 text-white rounded text-sm text-center hover:bg-yellow-600">Ubah</a>
                                <button type="button" class="flex-1 px-3 py-2 bg-red-500 text-white rounded text-sm hover:bg-red-600 btn-hapus" 
                                        data-id="{{ $item->id }}" data-nama="{{ $item->nama_keahlian }}">Hapus</button>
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
                const response = await fetch(`/api/lat10-keahlian/search?keyword=${keyword}`);
                const result = await response.json();
                const tbody = document.getElementById('tableBody');
                
                if (!result.data || !result.data.length) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4">Tidak ada data</td></tr>';
                    return;
                }

                tbody.innerHTML = result.data.map(item => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 border-b text-center">
                            <i class="fas ${item.icon} text-2xl text-blue-600"></i>
                        </td>
                        <td class="px-4 py-3 border-b font-semibold">${item.nama_keahlian}</td>
                        <td class="px-4 py-3 border-b">${item.deskripsi}</td>
                        <td class="px-4 py-3 border-b">
                            <div class="flex gap-2 justify-center">
                                <a href="/lat10-keahlian/${item.id}/edit" class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">Ubah</a>
                                <button type="button" class="px-3 py-1 bg-red-500 text-white rounded text-sm btn-hapus" 
                                        data-id="${item.id}" data-nama="${item.nama_keahlian}">Hapus</button>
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
                    hapusKeahlian(id, nama);
                });
            });
        }

        async function hapusKeahlian(id, nama) {
            if (!confirm(`Hapus keahlian "${nama}"?`)) return;
            
            try {
                const response = await fetch(`/lat10-keahlian/${id}`, {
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