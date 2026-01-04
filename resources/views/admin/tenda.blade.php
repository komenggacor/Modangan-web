<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Tenda - Admin Pantai Modangan</title>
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
        /** @var \Illuminate\Support\Collection<int, \App\Models\TentPackage> $packages */
        /** @var \App\Models\TentPackage|null $editing */
        $showModal = ($creating ?? false) || !empty($editing);
        $isEditing = !empty($editing);

        $modalTitle = $isEditing ? 'Edit Paket Tenda' : 'Tambah Paket Tenda';
        $submitText = $isEditing ? 'Update Paket' : 'Simpan Paket';
        $formAction = $isEditing ? url('/admin/tenda/' . $editing->id) : url('/admin/tenda');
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
                    <!-- Active State -->
                    <a href="/admin/tenda" class="flex items-center px-4 py-3 bg-teal-800 text-white rounded-lg transition-colors group">
                        <i class="fas fa-campground w-5 h-5 mr-3 text-teal-300"></i>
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
                <span class="font-bold text-lg text-gray-800">Kelola Paket Tenda</span>
                <button class="text-gray-500 hover:text-teal-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="max-w-6xl mx-auto px-6 py-8">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Kelola Paket Tenda</h1>
                        <p class="text-gray-500 mt-1">Atur harga dan fasilitas sewa tenda camping.</p>
                    </div>
                    <a href="/admin/tenda?create=1" class="px-5 py-2.5 bg-teal-600 text-white rounded-lg font-medium shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-all flex items-center">
                        <i class="fas fa-plus mr-2"></i> Tambah Paket
                    </a>
                </div>

                <!-- Package Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($packages as $package)
                        @php
                            $imageSrc = $package->image_path ? asset($package->image_path) : 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                            $facilityLines = $package->facilities ? preg_split('/\r?\n/', $package->facilities) : [];
                            $facilityLines = array_values(array_filter(array_map('trim', $facilityLines)));
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group hover:shadow-md transition-shadow {{ $package->is_active ? '' : 'opacity-70' }}">
                            <div class="h-48 overflow-hidden relative">
                                <img src="{{ $imageSrc }}" alt="Tenda" class="w-full h-full object-cover">
                                <div class="absolute top-2 left-2">
                                    @if($package->is_active)
                                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Aktif</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">Nonaktif</span>
                                    @endif
                                </div>
                                <div class="absolute top-2 right-2 flex gap-2">
                                    <a href="/admin/tenda?edit={{ $package->id }}" class="p-2 bg-white/90 backdrop-blur rounded-full text-blue-600 hover:bg-white shadow-sm transition-all">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="/admin/tenda/{{ $package->id }}" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-white/90 backdrop-blur rounded-full text-red-600 hover:bg-white shadow-sm transition-all">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $package->name }}</h3>
                                <div class="flex items-baseline mb-4">
                                    <span class="text-xl font-bold text-teal-600">Rp {{ number_format((int) $package->price, 0, ',', '.') }}</span>
                                    <span class="text-sm text-gray-500 ml-1">{{ $package->unit }}</span>
                                </div>
                                @if(count($facilityLines) > 0)
                                    <ul class="text-sm text-gray-600 space-y-2 mb-4">
                                        @foreach(array_slice($facilityLines, 0, 5) as $line)
                                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2 text-xs"></i> {{ $line }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-sm text-gray-500">(Belum ada fasilitas)</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center text-gray-500">
                            Belum ada paket tenda. Klik "Tambah Paket" untuk membuat paket pertama.
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah/Edit Paket -->
    <div id="tendaModal" class="fixed inset-0 z-50 {{ $showModal ? '' : 'hidden' }}">
        <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="window.location='/admin/tenda'"></div>

        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg pointer-events-auto overflow-hidden transform transition-all">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">{{ $modalTitle }}</h3>
                    <a href="/admin/tenda" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times"></i>
                    </a>
                </div>

                <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
                    @csrf
                    @if($isEditing)
                        @method('PUT')
                    @endif

                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket</label>
                            <input name="name" type="text" value="{{ old('name', $isEditing ? $editing->name : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" placeholder="Contoh: Paket Family" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                <input name="price" type="number" value="{{ old('price', $isEditing ? $editing->price : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" placeholder="50000" min="0" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                                <input name="unit" type="text" value="{{ old('unit', $isEditing ? $editing->unit : '/ malam') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" placeholder="/ malam" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fasilitas (1 baris = 1 item)</label>
                            <textarea name="facilities" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none resize-none" placeholder="Contoh:\nKapasitas 2-3 Orang\nTermasuk Pasang\nMatras Spon">{{ old('facilities', $isEditing ? $editing->facilities : '') }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan (Sort)</label>
                                <input name="sort_order" type="number" value="{{ old('sort_order', $isEditing ? $editing->sort_order : 0) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" min="0">
                            </div>
                            <div class="flex items-end">
                                <label class="inline-flex items-center">
                                    <input name="is_active" type="checkbox" class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500" {{ old('is_active', $isEditing ? $editing->is_active : true) ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-700">Aktif</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar (opsional)</label>
                            <div onclick="document.getElementById('tendaImage').click()" class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:bg-gray-50 transition-colors cursor-pointer">
                                <i class="fas fa-image text-gray-400 text-xl mb-1"></i>
                                <p class="text-xs text-gray-500">Klik untuk memilih gambar (JPG/PNG, max 5MB)</p>
                                <input type="file" name="image" id="tendaImage" class="hidden" accept="image/*">
                            </div>
                            @if($isEditing && $editing->image_path)
                                <p class="text-xs text-gray-500 mt-2">Gambar saat ini: <a class="text-teal-700 underline" href="{{ asset($editing->image_path) }}" target="_blank">lihat</a></p>
                            @endif
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                        <a href="/admin/tenda" class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-lg font-medium transition-colors">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg font-medium hover:bg-teal-700 shadow-lg shadow-teal-500/30 transition-all">
                            {{ $submitText }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.onkeydown = function(evt) {
            evt = evt || window.event;
            if (evt.key === "Escape" || evt.keyCode === 27) {
                window.location = '/admin/tenda';
            }
        };
    </script>
</body>
</html>
