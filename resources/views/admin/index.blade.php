<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pantai Modangan</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        teal: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            900: '#134e4a',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="hidden md:flex flex-col w-64 bg-teal-900 text-white transition-all duration-300 z-20">
            <div class="h-20 flex items-center justify-center border-b border-teal-800/50">
                <a href="/" class="text-2xl font-bold tracking-wider">
                    MODANGAN<span class="text-teal-400">.</span>
                </a>
            </div>

            <div class="flex-1 overflow-y-auto py-6">
                <!-- Menu -->
                <nav class="space-y-1 px-4">
                    <a href="/admin/dashboard" class="flex items-center px-4 py-3 bg-teal-800 text-white rounded-lg transition-colors group">
                        <i class="fas fa-home w-5 h-5 mr-3 text-teal-300"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="mt-8 mb-2 px-4 text-xs font-semibold text-teal-400 uppercase tracking-wider">
                        Konten Website
                    </div>
                    <a href="/admin/homepage" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-desktop w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Homepage</span>
                    </a>
                    <a href="/admin/karcis" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-ticket-alt w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Video & Karcis</span>
                    </a>
                    <a href="/admin/maps-footer" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-map-marked-alt w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Maps & Footer</span>
                    </a>

                    <div class="mt-8 mb-2 px-4 text-xs font-semibold text-teal-400 uppercase tracking-wider">
                        Data Master
                    </div>
                    <a href="/admin/sejarah" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-book-reader w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Artikel Sejarah</span>
                    </a>
                    <a href="/admin/tenda" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-campground w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Paket Sewa Tenda</span>
                    </a>
                    <a href="/admin/galeri" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-images w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Galeri Foto</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-teal-800/50">
                <form method="POST" action="/admin/logout">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2 text-teal-200 hover:text-white transition-colors">
                    <i class="fas fa-sign-out-alt w-5 h-5 mr-3"></i>
                    <span>Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <!-- Topbar (Mobile) -->
            <div class="bg-white shadow-sm sticky top-0 z-10 p-4 md:hidden flex items-center justify-between">
                <span class="font-bold text-lg text-gray-800">Dashboard</span>
                <button class="text-gray-500 hover:text-teal-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Content Container -->
            <div class="max-w-7xl mx-auto px-6 py-8">
                <header class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, Admin!</h1>
                    <p class="text-gray-500 mt-2">Berikut adalah ringkasan performa website Pantai Modangan hari ini.</p>
                </header>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Total Pengunjung</h3>
                            <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-500">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">1,204</div>
                        <div class="text-sm text-green-500 mt-2 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> +12.5% <span class="text-gray-400 ml-1">dari kemarin</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Pemesanan Tenda</h3>
                            <div class="w-10 h-10 bg-teal-50 rounded-full flex items-center justify-center text-teal-500">
                                <i class="fas fa-campground"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">8</div>
                        <div class="text-sm text-gray-400 mt-2">Pesanan baru hari ini</div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Artikel Sejarah</h3>
                            <div class="w-10 h-10 bg-orange-50 rounded-full flex items-center justify-center text-orange-500">
                                <i class="fas fa-history"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">12</div>
                        <div class="text-sm text-gray-400 mt-2">Total artikel diterbitkan</div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-gray-500 text-sm font-medium">Galeri Foto</h3>
                            <div class="w-10 h-10 bg-purple-50 rounded-full flex items-center justify-center text-purple-500">
                                <i class="fas fa-image"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">45</div>
                        <div class="text-sm text-gray-400 mt-2">Total foto di galeri</div>
                    </div>
                </div>

                <!-- Recent Activity / Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50">
                            <h3 class="font-semibold text-gray-800">Aksi Cepat</h3>
                        </div>
                        <div class="p-6 grid grid-cols-2 gap-4">
                            <a href="/admin/karcis" class="flex flex-col items-center justify-center p-4 rounded-xl border border-dashed border-gray-300 hover:border-teal-500 hover:bg-teal-50 transition-all group">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 group-hover:bg-teal-500 group-hover:text-white transition-colors mb-3">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-600 group-hover:text-teal-700">Ubah Harga Tiket</span>
                            </a>
                            <a href="/admin/galeri" class="flex flex-col items-center justify-center p-4 rounded-xl border border-dashed border-gray-300 hover:border-teal-500 hover:bg-teal-50 transition-all group">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 group-hover:bg-teal-500 group-hover:text-white transition-colors mb-3">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-600 group-hover:text-teal-700">Upload Foto Baru</span>
                            </a>
                        </div>
                    </div>

                    <!-- System Info -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-50 bg-gray-50">
                            <h3 class="font-semibold text-gray-800">Informasi Sistem</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-500 text-sm">Status Server</span>
                                    <span id="system-server-status" class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">ONLINE</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-500 text-sm">Versi Website</span>
                                    <span id="system-website-version" class="text-gray-900 font-medium text-sm">v1.2.0</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-500 text-sm">Database</span>
                                    <span id="system-db-status" class="text-gray-900 font-medium text-sm">Connected</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-500 text-sm">Terakhir Login</span>
                                    <span id="system-last-login" class="text-gray-900 font-medium text-sm">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        (function () {
            const elServer = document.getElementById('system-server-status');
            const elVersion = document.getElementById('system-website-version');
            const elDb = document.getElementById('system-db-status');
            const elLast = document.getElementById('system-last-login');

            function setServerBadge(online) {
                if (!elServer) return;
                elServer.textContent = online ? 'ONLINE' : 'OFFLINE';
                elServer.classList.toggle('bg-green-100', online);
                elServer.classList.toggle('text-green-700', online);
                elServer.classList.toggle('bg-red-100', !online);
                elServer.classList.toggle('text-red-700', !online);
            }

            async function refreshSystemInfo() {
                try {
                    const res = await fetch('/admin/system-info', {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!res.ok) {
                        setServerBadge(false);
                        return;
                    }

                    const data = await res.json();
                    setServerBadge((data.server_status || '').toUpperCase() === 'ONLINE');

                    if (elVersion && data.website_version) elVersion.textContent = data.website_version;
                    if (elDb && data.db_status) elDb.textContent = data.db_status;
                    if (elLast) elLast.textContent = data.last_login ?? '-';
                } catch (e) {
                    setServerBadge(false);
                }
            }

            refreshSystemInfo();
            setInterval(refreshSystemInfo, 5000);
        })();
    </script>

</body>
</html>
