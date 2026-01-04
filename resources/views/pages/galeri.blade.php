<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Galeri - Pantai Modangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              teal: {
                50: "#f0fdfa",
                100: "#ccfbf1",
                300: "#5eead4",
                400: "#2dd4bf",
                500: "#14b8a6",
                600: "#0d9488",
                900: "#134e4a",
              },
            },
            fontFamily: { sans: ["Outfit", "sans-serif"] },
          },
        },
      };
    </script>
    <link rel="stylesheet" href="../css/custom.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  </head>
  <body class="bg-gray-50 text-gray-800">
    @php
      use App\Models\GalleryPhoto;

      $photos = GalleryPhoto::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderByDesc('created_at')
        ->get();
    @endphp
    @include('partials.navbar-pages', ['active' => 'galeri'])

    <main class="pt-32 pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Galeri Momen</h1>
        <p class="text-gray-500">
          Abadikan setiap detik keindahan di Pantai Modangan.
        </p>
      </div>

      <div class="flex flex-wrap justify-center gap-4 mb-10">
        <button
          class="filter-btn active px-6 py-2 rounded-full border border-teal-500 bg-teal-500 text-white font-medium"
        >
          Semua
        </button>
      </div>

      <!-- Gallery Grid -->
      <div
        class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"
        id="gallery-container"
      >
        @forelse($photos as $photo)
          <div
            class="gallery-item group relative aspect-square rounded-xl overflow-hidden cursor-pointer"
            data-category="all"
          >
            <img
              src="{{ asset($photo->path) }}"
              alt="{{ $photo->alt_text ?: 'Galeri' }}"
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
            />
            <div
              class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center"
            >
              <i
                class="fas fa-search-plus text-white text-3xl transform scale-50 group-hover:scale-100 transition-transform"
              ></i>
            </div>
          </div>
        @empty
          <div class="col-span-1 sm:col-span-2 md:col-span-3 lg:col-span-4 text-center text-gray-500">
            Belum ada foto di galeri.
          </div>
        @endforelse
      </div>
    </main>

    @include('partials.footer')

    <script src="../js/navbar.js"></script>
  </body>
</html>
