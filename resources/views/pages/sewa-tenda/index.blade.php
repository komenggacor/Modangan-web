<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sewa Tenda - Pantai Modangan</title>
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
    <link rel="stylesheet" href="../../css/custom.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  </head>
  <body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">
    @php
      use App\Models\TentPackage;

      $packages = TentPackage::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();
    @endphp

    @include('partials.navbar-pages', ['active' => 'tenda'])

    <main class="flex-grow pt-32 pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Sewa Tenda</h1>
        <p class="text-gray-500">Pilih paket tenda sesuai kebutuhan campingmu.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($packages as $idx => $package)
          @php
            $isFeatured = $idx === 1;
            $imageSrc = $package->image_path
              ? asset($package->image_path)
              : 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';

            $desc = $package->facilities ? trim(preg_replace('/\s+/', ' ', $package->facilities)) : '';
            $desc = $desc ? mb_substr($desc, 0, 140) . (mb_strlen($desc) > 140 ? '...' : '') : 'Paket camping nyaman untuk pengunjung Pantai Modangan.';
          @endphp

          <div
            class="bg-white rounded-2xl shadow-lg overflow-hidden {{ $isFeatured ? 'border-2 border-teal-500 relative transform md:-translate-y-4' : 'border border-gray-100 hover:shadow-xl transition-shadow group' }}"
          >
            @if($isFeatured)
              <div
                class="absolute top-0 left-1/2 -translate-x-1/2 bg-teal-500 text-white px-4 py-1 rounded-b-lg text-xs font-bold uppercase tracking-wider z-10"
              >
                Paling Laris
              </div>
            @endif

            <div class="relative h-56 overflow-hidden group">
              <img
                src="{{ $imageSrc }}"
                alt="{{ $package->name }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
              />
            </div>

            <div class="p-6 flex flex-col h-full">
              <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $package->name }}</h3>
              <p class="text-gray-600 text-sm mb-6">{{ $desc }}</p>

              <div class="flex items-center justify-between mt-auto">
                <div>
                  <span class="text-xs text-gray-400 block">Harga</span>
                  <span class="text-xl font-bold text-teal-600">Rp {{ number_format((int) $package->price, 0, ',', '.') }}</span>
                </div>
                <a
                  href="{{ url('pages/sewa-tenda/detail.html') }}?slug={{ $package->slug }}"
                  class="px-6 py-2 {{ $isFeatured ? 'bg-teal-500 text-white hover:bg-teal-600 shadow-lg shadow-teal-500/30' : 'bg-gray-900 text-white hover:bg-teal-600' }} rounded-lg transition-colors font-medium"
                >
                  {{ $isFeatured ? 'Pesan' : 'Detail' }}
                </a>
              </div>
            </div>
          </div>
        @empty
          <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center text-gray-500">
            Belum ada paket tenda yang aktif.
          </div>
        @endforelse
      </div>
    </main>

    @include('partials.footer')

    <script src="../../js/navbar.js"></script>
  </body>
</html>
