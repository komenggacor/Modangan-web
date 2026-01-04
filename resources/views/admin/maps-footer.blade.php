<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Maps & Footer - Admin Pantai Modangan</title>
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
        $contactAddress = \App\Models\SiteSetting::getValue('contact.address', 'Dusun Kalitekuk, Desa Sumberoto, Kec. Donomulyo, Kab. Malang, Jawa Timur');
        $contactPhone = \App\Models\SiteSetting::getValue('contact.phone', '+62 812-3456-7890');
        $contactEmail = \App\Models\SiteSetting::getValue('contact.email', 'info@pantaimodangan.com');
        $instagramUrl = \App\Models\SiteSetting::getValue('social.instagram_url', '#');
        $facebookUrl = \App\Models\SiteSetting::getValue('social.facebook_url', '#');
        $youtubeUrl = \App\Models\SiteSetting::getValue('social.youtube_url', '#');
        $mapsEmbedSrc = old('maps_embed_src', \App\Models\SiteSetting::getValue('maps.embed_src', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15786.123456789!2d112.123456!3d-8.456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwMjcnMjQuNCJTIDExMsKwMjQnNTYuNyJF!5e0!3m2!1sen!2sid!4v1600000000000!5m2!1sen!2sid'));

        $isValidMapsEmbed = false;
        if (is_string($mapsEmbedSrc) && trim($mapsEmbedSrc) !== '') {
            $u = @parse_url(trim($mapsEmbedSrc));
            $host = is_array($u) && isset($u['host']) ? strtolower((string) $u['host']) : '';
            $path = is_array($u) && isset($u['path']) ? (string) $u['path'] : '';
            $isValidMapsEmbed = ($host !== 'maps.app.goo.gl')
                && ($host !== 'goo.gl')
                && (!str_ends_with($host, '.goo.gl'))
                && (str_contains($host, 'google.'))
                && (str_starts_with($path, '/maps/embed') || str_starts_with($path, '/maps/d/embed'));
        }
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
                    <a href="/admin/karcis" class="flex items-center px-4 py-3 text-teal-100 hover:bg-teal-800 hover:text-white rounded-lg transition-colors group">
                        <i class="fas fa-ticket-alt w-5 h-5 mr-3 text-teal-400 group-hover:text-white transition-colors"></i>
                        <span>Video & Karcis</span>
                    </a>
                    <!-- Active State -->
                    <a href="/admin/maps-footer" class="flex items-center px-4 py-3 bg-teal-800 text-white rounded-lg transition-colors group">
                        <i class="fas fa-map-marked-alt w-5 h-5 mr-3 text-teal-300"></i>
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
                <span class="font-bold text-lg text-gray-800">Kelola Maps & Footer</span>
                <button class="text-gray-500 hover:text-teal-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="max-w-5xl mx-auto px-6 py-8">
                <form method="POST" action="/admin/maps-footer">
                    @csrf
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Kelola Maps & Footer</h1>
                            <p class="text-gray-500 mt-1">Atur informasi kontak dan lokasi Google Maps.</p>
                        </div>
                        <button type="submit" class="px-5 py-2.5 bg-teal-600 text-white rounded-lg font-medium shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-all flex items-center">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>

                    <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Column 1: Contact Info -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Informasi Kontak</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                    <textarea name="contact_address" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">{{ $contactAddress }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon/WA</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-phone text-gray-400"></i>
                                        </div>
                                        <input name="contact_phone" type="text" value="{{ $contactPhone }}" class="w-full pl-10 px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                        </div>
                                        <input name="contact_email" type="email" value="{{ $contactEmail }}" class="w-full pl-10 px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Social Media</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Instagram Link</label>
                                    <input name="social_instagram_url" type="text" value="{{ $instagramUrl }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook Link</label>
                                    <input name="social_facebook_url" type="text" value="{{ $facebookUrl }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Youtube Link</label>
                                    <input name="social_youtube_url" type="text" value="{{ $youtubeUrl }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Google Maps -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Google Maps Embed</h3>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Embed Src / Iframe</label>
                                <textarea name="maps_embed_src" rows="5" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500 font-mono text-xs text-gray-600">{{ $mapsEmbedSrc }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Gunakan menu <span class="font-semibold">Share</span> → <span class="font-semibold">Embed a map</span> di Google Maps, lalu paste URL embed (biasanya diawali <span class="font-mono">https://www.google.com/maps/embed</span>). Link share seperti <span class="font-mono">maps.app.goo.gl</span> tidak bisa di-embed.</p>
                                @error('maps_embed_src')
                                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">Maps Preview</label>
                            <div class="rounded-lg overflow-hidden h-64 bg-gray-100 relative group border border-gray-200">
                                @if($isValidMapsEmbed)
                                    <iframe
                                        src="{{ trim($mapsEmbedSrc) }}"
                                        width="100%"
                                        height="100%"
                                        style="border:0;"
                                        allowfullscreen=""
                                        loading="lazy">
                                    </iframe>
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-center px-6">
                                        <div>
                                            <div class="text-sm font-semibold text-gray-700">Preview tidak tersedia</div>
                                            <div class="text-xs text-gray-500 mt-1">Masukkan URL embed Google Maps agar peta bisa tampil di sini.</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
