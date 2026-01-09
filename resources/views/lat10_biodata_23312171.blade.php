<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lat10 Biodata — Rizky Dwi Rayhan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .scroll-animate.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside class="sidebar fixed top-0 left-0 w-64 h-full bg-gray-900 text-white shadow-lg -translate-x-full lg:translate-x-0 transition-transform duration-300 z-50">
            <div class="py-5 text-center font-bold text-xl border-b border-gray-700">Menu Navigasi</div>
            <nav class="mt-4 space-y-2 px-3 text-sm">
                <a href="#data-diri" class="flex items-center gap-3 p-3 rounded hover:bg-gray-800"><i class="fas fa-user"></i> Data Diri</a>
                <a href="#riwayat-sekolah" class="flex items-center gap-3 p-3 rounded hover:bg-gray-800"><i class="fas fa-school"></i> Riwayat Sekolah</a>
                <a href="#riwayat-organisasi" class="flex items-center gap-3 p-3 rounded hover:bg-gray-800"><i class="fas fa-users"></i> Organisasi</a>
                <a href="#riwayat-kegiatan" class="flex items-center gap-3 p-3 rounded hover:bg-gray-800"><i class="fas fa-calendar-check"></i> Kegiatan</a>
                <a href="#riwayat-proyek" class="flex items-center gap-3 p-3 rounded hover:bg-gray-800"><i class="fas fa-laptop-code"></i> Proyek</a>
                <a href="#daftar-keahlian" class="flex items-center gap-3 p-3 rounded hover:bg-gray-800"><i class="fas fa-code"></i> Keahlian</a>
                <hr class="my-3 border-gray-700">
                <a href="{{ route('lat10-keahlian.index') }}" class="flex items-center gap-3 p-3 rounded hover:bg-blue-700"><i class="fas fa-cog"></i> Kelola Keahlian</a>
                <a href="{{ route('lat10-proyek.index') }}" class="flex items-center gap-3 p-3 rounded hover:bg-blue-700"><i class="fas fa-briefcase"></i> Kelola Proyek</a>
            </nav>
        </aside>

        <button id="toggleSidebar" class="lg:hidden fixed top-4 left-4 bg-gray-900 text-white p-2 rounded-md z-50 shadow-lg">
            <i class="fas fa-bars text-xl"></i>
        </button>

        <main class="flex-1 lg:ml-64">
            <header class="bg-gradient-to-r from-blue-600 to-blue-800 py-12 text-center text-white shadow-md">
                <h1 class="text-4xl font-bold">Rizky Dwi Rayhan</h1>
                <p class="opacity-90 mt-2">Fullstack Web Development Student</p>
            </header>

            <div class="flex justify-center -mt-10">
                <img src="{{ asset('storage/pas_foto.jpeg') }}" class="w-36 h-36 rounded-full border-4 border-white shadow-xl object-cover hover:scale-105 transition-transform duration-300">
            </div>

            <div class="p-6 space-y-8">
                <!-- Data Diri -->
                <section id="data-diri" class="bg-white p-6 shadow-lg rounded-xl scroll-animate">
                    <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                        <i class="fas fa-user-circle"></i> Informasi Pribadi
                    </h2>
                    <div class="space-y-2 text-gray-700">
                        <div class="flex hover:bg-gray-50 p-2 rounded"><div class="w-44 font-semibold">Nama</div><div class="w-4">:</div><div>Rizky Dwi Rayhan</div></div>
                        <div class="flex hover:bg-gray-50 p-2 rounded"><div class="w-44 font-semibold">Jenis Kelamin</div><div class="w-4">:</div><div>Laki-laki</div></div>
                        <div class="flex hover:bg-gray-50 p-2 rounded"><div class="w-44 font-semibold">Tempat, Tanggal Lahir</div><div class="w-4">:</div><div>Metro, 17 Desember 2004</div></div>
                        <div class="flex hover:bg-gray-50 p-2 rounded"><div class="w-44 font-semibold">Telepon</div><div class="w-4">:</div><div>089674538203</div></div>
                        <div class="flex hover:bg-gray-50 p-2 rounded"><div class="w-44 font-semibold">Email</div><div class="w-4">:</div><div>rizkyrayhan123@gmail.com</div></div>
                    </div>
                </section>

                <!-- Riwayat Sekolah -->
                <section id="riwayat-sekolah" class="bg-white p-6 shadow-lg rounded-xl scroll-animate">
                    <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                        <i class="fas fa-graduation-cap"></i> Riwayat Pendidikan
                    </h2>
                    <div class="space-y-4">
                        <div class="flex gap-4 items-start hover:bg-gray-50 p-3 rounded-lg transition">
                            <div class="w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                            <div><p class="font-semibold text-gray-800">SD Pertiwi Teladan</p><p class="text-sm text-gray-600">2011 – 2017</p></div>
                        </div>
                        <div class="flex gap-4 items-start hover:bg-gray-50 p-3 rounded-lg transition">
                            <div class="w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                            <div><p class="font-semibold text-gray-800">SMPN 1 Metro</p><p class="text-sm text-gray-600">2017 – 2019</p></div>
                        </div>
                        <div class="flex gap-4 items-start hover:bg-gray-50 p-3 rounded-lg transition">
                            <div class="w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                            <div><p class="font-semibold text-gray-800">SMAN 4 Metro</p><p class="text-sm text-gray-600">2020 – 2023</p></div>
                        </div>
                        <div class="flex gap-4 items-start hover:bg-blue-50 p-3 rounded-lg transition bg-blue-50">
                            <div class="w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                            <div><p class="font-semibold text-gray-800">Universitas Teknokrat Indonesia</p><p class="text-sm text-blue-600 font-medium">2023 – Sekarang</p></div>
                        </div>
                    </div>
                </section>

                <!-- Organisasi -->
                <section id="riwayat-organisasi" class="bg-white p-6 shadow-lg rounded-xl scroll-animate">
                    <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                        <i class="fas fa-users"></i> Organisasi
                    </h2>
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 p-4 rounded-lg border-l-4 border-red-500">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-heart text-red-500 text-2xl"></i>
                            <div><p class="font-semibold text-gray-800">Tandu Palang Merah Remaja (PMR)</p><p class="text-sm text-gray-600">Anggota Aktif</p></div>
                        </div>
                    </div>
                </section>

                <!-- Kegiatan -->
                <section id="riwayat-kegiatan" class="bg-white p-6 shadow-lg rounded-xl scroll-animate">
                    <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                        <i class="fas fa-calendar-check"></i> Kegiatan
                    </h2>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                            <i class="fas fa-gamepad text-purple-600 text-xl"></i><span class="text-gray-700">UKM Esport Divisi PUBG Mobile</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg hover:bg-green-100 transition">
                            <i class="fas fa-code text-green-600 text-xl"></i><span class="text-gray-700">Pelatihan Junior Web Developer</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition">
                            <i class="fas fa-shield-alt text-orange-600 text-xl"></i><span class="text-gray-700">Panitia Keamanan Lomba PMR</span>
                        </div>
                    </div>
                </section>

                <!-- Proyek -->
                <section id="riwayat-proyek" class="bg-white p-6 shadow-lg rounded-xl scroll-animate">
                    <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                        <i class="fas fa-laptop-code"></i> Portofolio Proyek
                    </h2>
                    <div id="projectGrid" class="grid gap-4 sm:grid-cols-2"></div>
                </section>

                <!-- Keahlian -->
                <section id="daftar-keahlian" class="bg-white p-6 shadow-lg rounded-xl scroll-animate">
                    <h2 class="text-2xl font-semibold text-blue-700 mb-4">
                        <i class="fas fa-code"></i> Keahlian
                    </h2>
                    <div id="skillsList" class="space-y-3"></div>
                </section>
            </div>

            <footer class="text-center py-5 text-white bg-gray-900 mt-5">
                © 2024 Pweb2 • Rizky Dwi Rayhan • 23312171
            </footer>
        </main>
    </div>

<!-- Cari bagian <script> di akhir file dan ganti dengan ini: -->
<script>
    console.log('Script dimulai...');

    // Tunggu DOM fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM fully loaded');

        // Sidebar Toggle
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const overlay = document.getElementById('overlay');

        if (toggleBtn && sidebar && overlay) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });
        }

        // Scroll Observer
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('show');
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-animate').forEach(el => observer.observe(el));

        // ===== FETCH DATA PROYEK =====
        console.log('Fetching proyek...');
        const projectGrid = document.getElementById('projectGrid');
        
        if (!projectGrid) {
            console.error('Element projectGrid tidak ditemukan!');
        } else {
            console.log('Element projectGrid ditemukan');
            
            fetch('/api/lat10-proyek')
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(result => {
                    console.log('Proyek data received:', result);
                    const data = result.data || [];
                    
                    if (!data || data.length === 0) {
                        console.warn('⚠️ Data proyek kosong');
                        projectGrid.innerHTML = '<p class="text-center text-gray-500 col-span-full">Belum ada proyek</p>';
                        return;
                    }
                    
                    console.log('Rendering ' + data.length + ' proyek...');
                    
                    const html = data.map((item, idx) => {
                        console.log('Rendering proyek:', item.nama_proyek);
                        return `
                            <div class="bg-blue-50 p-5 rounded-xl shadow-md border border-blue-200 hover:shadow-xl transition-all">
                                ${item.gambar ? `<img src="/storage/${item.gambar}" alt="${item.nama_proyek}" class="w-full h-40 object-cover rounded-lg mb-3">` : '<div class="w-full h-40 bg-blue-200 rounded-lg mb-3 flex items-center justify-center"><i class="fas fa-image text-4xl text-blue-400"></i></div>'}
                                <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-laptop-code"></i> ${item.nama_proyek}</h3>
                                <p class="text-gray-700 text-sm mb-3">${item.deskripsi || 'Tidak ada deskripsi'}</p>
                                <div class="flex justify-between text-xs text-gray-600 mb-3">
                                    <span><i class="fas fa-calendar"></i> ${item.tahun_proyek}</span>
                                    <span class="px-2 py-1 bg-blue-200 text-blue-800 rounded text-xs font-semibold">${item.jenis_proyek}</span>
                                </div>
                                <a href="/lat10-proyek/${item.id}" class="block text-center px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition">
                                    Detail Proyek <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        `;
                    }).join('');
                    
                    projectGrid.innerHTML = html;
                    console.log('Proyek berhasil di-render');
                })
                .catch(e => {
                    console.error('Error fetching proyek:', e);
                    projectGrid.innerHTML = '<p class="text-center text-red-500 col-span-full">Error: ' + e.message + '</p>';
                });
        }

        // ===== FETCH DATA KEAHLIAN =====
        console.log('Fetching keahlian...');
        const skillsList = document.getElementById('skillsList');
        
        if (!skillsList) {
            console.error('Element skillsList tidak ditemukan!');
        } else {
            console.log('Element skillsList ditemukan');
            
            fetch('/api/lat10-keahlian')
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(result => {
                    console.log('Keahlian data received:', result);
                    const data = result.data || [];
                    
                    if (!data || data.length === 0) {
                        console.warn('⚠️ Data keahlian kosong');
                        skillsList.innerHTML = '<p class="text-center text-gray-500">Belum ada keahlian</p>';
                        return;
                    }
                    
                    console.log('Rendering ' + data.length + ' keahlian...');
                    
                    const html = data.map((item, idx) => {
                        console.log('Rendering keahlian:', item.nama_keahlian);
                        return `
                            <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-all">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <i class="fas ${item.icon}"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800">${item.nama_keahlian}</p>
                                    <p class="text-sm text-gray-600">${item.deskripsi}</p>
                                </div>
                            </div>
                        `;
                    }).join('');
                    
                    skillsList.innerHTML = html;
                    console.log('Keahlian berhasil di-render');
                })
                .catch(e => {
                    console.error('Error fetching keahlian:', e);
                    skillsList.innerHTML = '<p class="text-center text-red-500">Error: ' + e.message + '</p>';
                });
        }
    });
</script>