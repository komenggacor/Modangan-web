<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel Sejarah - Admin Pantai Modangan</title>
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
        /** @var \Illuminate\Support\Collection<int, \App\Models\HistoryArticle> $articles */
        /** @var \App\Models\HistoryArticle|null $editing */
        $showModal = ($creating ?? false) || !empty($editing);
        $isEditing = !empty($editing);

        $modalTitle = $isEditing ? 'Edit Artikel Sejarah' : 'Tambah Artikel Baru';
        $submitText = $isEditing ? 'Update Artikel' : 'Simpan Artikel';
        $formAction = $isEditing ? url('/admin/sejarah/' . $editing->id) : url('/admin/sejarah');
        $status = old('status', $isEditing ? $editing->status : 'published');
        $isPublished = $status === 'published';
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
                    <!-- Active State -->
                    <a href="/admin/sejarah" class="flex items-center px-4 py-3 bg-teal-800 text-white rounded-lg transition-colors group">
                        <i class="fas fa-book-reader w-5 h-5 mr-3 text-teal-300"></i>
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
                <span class="font-bold text-lg text-gray-800">Artikel Sejarah</span>
                <button class="text-gray-500 hover:text-teal-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="max-w-6xl mx-auto px-6 py-8">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Kelola Artikel Sejarah</h1>
                        <p class="text-gray-500 mt-1">Tambah, edit, atau hapus artikel sejarah dan legenda.</p>
                    </div>
                    <a href="/admin/sejarah?create=1" class="px-5 py-2.5 bg-teal-600 text-white rounded-lg font-medium shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-all flex items-center whitespace-nowrap">
                        <i class="fas fa-plus mr-2"></i> Tambah Artikel
                    </a>
                </div>

                <!-- Table Container -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                                    <th class="px-6 py-4">Cover</th>
                                    <th class="px-6 py-4">Judul Artikel</th>
                                    <th class="px-6 py-4">Tanggal Post</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($articles as $article)
                                    @php
                                        $date = $article->published_at ?? $article->created_at;
                                        $coverSrc = $article->cover_path ? asset($article->cover_path) : 'https://images.unsplash.com/photo-1506477331477-33d5d8b3dc85?q=80&w=200';
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="h-12 w-20 rounded-lg overflow-hidden bg-gray-200">
                                                <img src="{{ $coverSrc }}" alt="Cover" class="w-full h-full object-cover">
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $article->title }}</div>
                                            <div class="text-xs text-gray-500 mt-1">Oleh: {{ $article->author_name ?: 'Admin' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $date ? $date->format('d M Y') : '-' }}</td>
                                        <td class="px-6 py-4">
                                            @if($article->status === 'published')
                                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Published</span>
                                            @else
                                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">Draft</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="/admin/sejarah?edit={{ $article->id }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" action="/admin/sejarah/{{ $article->id }}" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                            Belum ada artikel. Klik "Tambah Artikel" untuk membuat artikel pertama.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Modal Tambah/Edit Artikel -->
    <div id="articleModal" class="fixed inset-0 z-50 {{ $showModal ? '' : 'hidden' }}">
        <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="window.location='/admin/sejarah'"></div>

        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl pointer-events-auto overflow-hidden transform transition-all">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">{{ $modalTitle }}</h3>
                    <a href="/admin/sejarah" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times"></i>
                    </a>
                </div>

                <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
                    @csrf
                    @if($isEditing)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="status" value="{{ $isPublished ? 'published' : 'draft' }}" id="statusInput">

                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel</label>
                                <input name="title" type="text" value="{{ old('title', $isEditing ? $editing->title : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="Contoh: Asal Usul Pantai Modangan" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penulis (opsional)</label>
                                <input name="author_name" type="text" value="{{ old('author_name', $isEditing ? $editing->author_name : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="Admin">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Cover (opsional)</label>
                                <div onclick="document.getElementById('articleCover').click()" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-sm text-gray-500">Klik untuk memilih gambar (JPG/PNG, max 5MB)</p>
                                    <input type="file" name="cover" id="articleCover" class="hidden" accept="image/*">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Konten Artikel</label>
                                <textarea name="content" rows="7" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all resize-none" placeholder="Tulis konten artikel di sini...">{{ old('content', $isEditing ? $editing->content : '') }}</textarea>
                            </div>
                            <div class="flex items-center">
                                <input id="publish" type="checkbox" class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500" {{ $isPublished ? 'checked' : '' }} onchange="document.getElementById('statusInput').value = this.checked ? 'published' : 'draft'">
                                <label for="publish" class="ml-2 block text-sm text-gray-700">Langsung Publish?</label>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                        <a href="/admin/sejarah" class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-lg font-medium transition-colors">Batal</a>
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
                window.location = '/admin/sejarah';
            }
        };
    </script>
</body>
</html>
