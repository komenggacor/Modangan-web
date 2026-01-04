<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Paket - Sewa Tenda</title>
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
  <body class="bg-gray-50 text-gray-800">
    @php
      use App\Models\TentPackage;

      $slug = request('slug');

      $package = null;
      if ($slug) {
        $package = TentPackage::query()->where('slug', $slug)->first();
      }

      if (!$package) {
        $package = TentPackage::query()
          ->where('is_active', true)
          ->orderBy('sort_order')
          ->first();
      }

      $imageSrc = $package && $package->image_path
        ? asset($package->image_path)
        : 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80';

      $facilityLines = $package && $package->facilities ? preg_split('/\r?\n/', $package->facilities) : [];
      $facilityLines = array_values(array_filter(array_map('trim', $facilityLines)));
    @endphp
    @include('partials.navbar-pages', ['active' => 'tenda'])

    <main class="pt-32 pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Breadcrumb -->
      <nav class="flex mb-8 text-sm text-gray-500">
        <a href="{{ url('pages/sewa-tenda/index.html') }}" class="hover:text-teal-600">Sewa Tenda</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $package ? $package->name : 'Detail Paket' }}</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Image Gallery -->
        <div class="space-y-4">
          <div class="rounded-2xl overflow-hidden shadow-lg h-[400px]">
            <img
              src="{{ $imageSrc }}"
              alt="Main Image"
              class="w-full h-full object-cover"
            />
          </div>
          <div class="grid grid-cols-3 gap-4">
            <img
              src="{{ $imageSrc }}"
              class="rounded-xl h-24 w-full object-cover cursor-pointer hover:opacity-80"
            />
            <img
              src="{{ $imageSrc }}"
              class="rounded-xl h-24 w-full object-cover cursor-pointer hover:opacity-80"
            />
            <img
              src="{{ $imageSrc }}"
              class="rounded-xl h-24 w-full object-cover cursor-pointer hover:opacity-80"
            />
          </div>
        </div>

        <!-- Detail Info -->
        <div>
          <h1 class="text-3xl font-bold text-gray-900 mb-2">
            {{ $package ? $package->name : 'Paket Tidak Ditemukan' }}
          </h1>

          @if($package)
            <div class="text-4xl font-bold text-teal-600 mb-6 font-sans">
              Rp {{ number_format((int) $package->price, 0, ',', '.') }}
              <span class="text-lg text-gray-500 font-normal">{{ $package->unit }}</span>
            </div>

            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8">
              <h3 class="font-bold text-gray-900 mb-4">Fasilitas Termasuk:</h3>
              @if(count($facilityLines) > 0)
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-700">
                  @foreach($facilityLines as $line)
                    <li>
                      <i class="fas fa-check-circle text-teal-500 mr-2"></i>
                      {{ $line }}
                    </li>
                  @endforeach
                </ul>
              @else
                <div class="text-sm text-gray-500">(Belum ada fasilitas.)</div>
              @endif
            </div>
          @else
            <p class="text-gray-600">Paket belum tersedia.</p>
          @endif

          <div class="flex gap-4">
            <a
              href="https://infokhs.umm.ac.id/"
              target="_blank"
              class="flex-1 bg-teal-500 hover:bg-teal-600 text-white text-center py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-teal-500/30 transition-all transform hover:-translate-y-1"
            >
              Booking Sekarang
            </a>
          </div>

          <div class="mt-6 text-xs text-gray-400 flex items-center gap-2">
            <i class="fas fa-shield-alt"></i> Jaminan Unit Ready jika Booking
            H-1
          </div>
        </div>
      </div>
    </main>

    @include('partials.footer')

    <script src="../../js/navbar.js"></script>
  </body>
</html>
