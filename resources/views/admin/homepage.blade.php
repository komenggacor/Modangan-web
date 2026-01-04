<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Homepage - Admin Pantai Modangan</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="hidden md:flex flex-col w-64 bg-teal-900 text-white transition-all duration-300 z-20">
            <div class="h-20 flex items-center justify-center border-b border-teal-800/50">
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wider">
                    MODANGAN<span class="text-teal-400">.</span>
                </a>
            </div>

            <div class="flex-1 overflow-y-auto py-6">
                <nav class="space-y-1 px-4">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-home w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="mt-8 mb-2 px-4 text-xs font-semibold text-teal-400 uppercase tracking-wider">
                        Konten Website
                    </div>
                    <!-- Active State -->
                    <a href="{{ route('admin.homepage') }}" class="flex items-center px-4 py-3 bg-teal-800 text-white rounded-lg transition-colors group">
                        <i class="fas fa-desktop w-5 h-5 mr-3 text-teal-300"></i>
                        <span>Homepage</span>
                    </a>
                    <a href="{{ route('admin.karcis') }}" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-ticket-alt w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Video & Karcis</span>
                    </a>
                    <a href="{{ route('admin.maps-footer') }}" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-map-marked-alt w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Maps & Footer</span>
                    </a>

                    <div class="mt-8 mb-2 px-4 text-xs font-semibold text-teal-400 uppercase tracking-wider">
                        Data Master
                    </div>
                    <a href="{{ route('admin.sejarah') }}" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-book-reader w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Artikel Sejarah</span>
                    </a>
                    <a href="{{ route('admin.tenda') }}" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-campground w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Paket Sewa Tenda</span>
                    </a>
                    <a href="{{ route('admin.galeri') }}" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-images w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Galeri Foto</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-teal-800/50">
                <form method="POST" action="{{ route('admin.logout') }}" class="flex">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2 text-teal-200 hover:text-white transition-colors">
                        <i class="fas fa-sign-out-alt w-5 h-5 mr-3"></i>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <div class="bg-white shadow-sm sticky top-0 z-10 p-4 md:hidden flex items-center justify-between">
                <span class="font-bold text-lg text-gray-800">Kelola Homepage</span>
                <button class="text-gray-500 hover:text-teal-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="max-w-5xl mx-auto px-6 py-8">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Kelola Homepage</h1>
                        <p class="text-gray-500 mt-1">Ubah tampilan Hero Section dan Banner utama.</p>
                    </div>
                    <button onclick="alert('Perubahan Homepage berhasil disimpan!')" class="px-5 py-2.5 bg-teal-600 text-white rounded-lg font-medium shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-all flex items-center">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>

                <div class="space-y-6">
                    <!-- Hero Image Section -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Hero & Background</h3>
                        <div class="grid md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Background Image Saat Ini</label>
                                <div class="relative rounded-lg overflow-hidden h-48 border-2 border-dashed border-gray-300 group">
                                    <img src="https://images.unsplash.com/photo-1505228395891-9a51e7e86bf6?q=80" alt="Current Hero" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button class="px-4 py-2 bg-white rounded-full text-sm font-medium text-gray-800 hover:bg-gray-100 transition-colors">
                                            Ganti Foto
                                        </button>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Rekomendasi ukuran: 1920x1080px (Landscape)</p>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Badge Text (Kecil)</label>
                                    <input type="text" value="Hidden Gem Malang Selatan" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Utama</label>
                                    <textarea rows="2" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">Jelajahi Keindahan &lt;br&gt; Pantai Modangan</textarea>
                                    <p class="text-xs text-gray-400 mt-1">Gunakan &lt;br&gt; untuk baris baru.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Intro Text Section -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Deskripsi Pengantar</h3>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Paragraf Utama</label>
                            <textarea rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">Perpaduan harmonis antara deburan ombak laut selatan, hutan pinus yang asri, dan bukit paralayang yang menantang adrenalin.</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
