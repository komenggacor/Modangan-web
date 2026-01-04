<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Karcis & Video - Admin Pantai Modangan</title>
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

    @php
        /** @var string|null $entry */
        $entry = \App\Models\SiteSetting::getValue('ticket.entry_price', '10000');
        $motor = \App\Models\SiteSetting::getValue('ticket.parking_motor_price', '5000');
        $car = \App\Models\SiteSetting::getValue('ticket.parking_car_price', '10000');
        $youtube = \App\Models\SiteSetting::getValue('promo.youtube_embed_url', 'https://www.youtube.com/embed/ScMzIvxBSi4');
    @endphp

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="hidden md:flex flex-col w-64 bg-teal-900 text-white transition-all duration-300 z-20">
            <div class="h-20 flex items-center justify-center border-b border-teal-800/50">
                <a href="/" class="text-2xl font-bold tracking-wider">
                    MODANGAN<span class="text-teal-400">.</span>
                </a>
            </div>

            <div class="flex-1 overflow-y-auto py-6">
                <nav class="space-y-1 px-4">
                    <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-home w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="mt-8 mb-2 px-4 text-xs font-semibold text-teal-400 uppercase tracking-wider">
                        Konten Website
                    </div>
                    <a href="/admin/homepage" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-desktop w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Homepage</span>
                    </a>
                    <!-- Active State -->
                    <a href="/admin/karcis" class="flex items-center px-4 py-3 bg-teal-800 text-white rounded-lg transition-colors group">
                        <i class="fas fa-ticket-alt w-5 h-5 mr-3 text-teal-300"></i>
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
            <div class="bg-white shadow-sm sticky top-0 z-10 p-4 md:hidden flex items-center justify-between">
                <span class="font-bold text-lg text-gray-800">Kelola Video & Karcis</span>
                <button class="text-gray-500 hover:text-teal-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <form method="POST" action="/admin/karcis" class="max-w-5xl mx-auto px-6 py-8">
                @csrf

                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Kelola Video & Karcis</h1>
                        <p class="text-gray-500 mt-1">Update harga tiket dan konten video promosi.</p>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-teal-600 text-white rounded-lg font-medium shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-all flex items-center">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Column 1: Prices -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Harga Tiket</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tiket Masuk (Per Orang)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 text-sm">Rp</span>
                                        </div>
                                        <input name="ticket_entry_price" type="number" value="{{ old('ticket_entry_price', $entry) }}" class="w-full pl-10 px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Parkir Motor</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 text-sm">Rp</span>
                                        </div>
                                        <input name="ticket_parking_motor_price" type="number" value="{{ old('ticket_parking_motor_price', $motor) }}" class="w-full pl-10 px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Parkir Mobil</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 text-sm">Rp</span>
                                        </div>
                                        <input name="ticket_parking_car_price" type="number" value="{{ old('ticket_parking_car_price', $car) }}" class="w-full pl-10 px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Video -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Video Promosi</h3>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Link Youtube Embed</label>
                                <input name="promo_youtube_embed_url" type="text" value="{{ old('promo_youtube_embed_url', $youtube) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500 text-sm font-mono text-gray-600">
                                <p class="text-xs text-gray-500 mt-1">Pastikan menggunakan format embed.</p>
                            </div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">Preview Video</label>
                            <div class="relative rounded-lg overflow-hidden bg-black aspect-video">
                                <iframe
                                    class="w-full h-full absolute inset-0"
                                    src="{{ old('promo_youtube_embed_url', $youtube) }}"
                                    title="Video Wisata Pantai Modangan"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

</body>
</html>
