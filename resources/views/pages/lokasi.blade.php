<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lokasi - Pantai Modangan</title>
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
  <body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">
    @php
      $contactAddress = \App\Models\SiteSetting::getValue('contact.address', 'Dusun Kalitekuk, Desa Sumberoto, Kec. Donomulyo, Kab. Malang, Jawa Timur');
      $mapsEmbedSrc = \App\Models\SiteSetting::getValue('maps.embed_src', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15786.123456789!2d112.123456!3d-8.456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwMjcnMjQuNCJTIDExMsKwMjQnNTYuNyJF!5e0!3m2!1sen!2sid!4v1600000000000!5m2!1sen!2sid');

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
    @include('partials.navbar-pages', ['active' => 'lokasi'])

    <!-- Content -->
    <main class="flex-grow pt-28 pb-10">
      <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col md:flex-row gap-8"
      >
        <!-- Sidebar Info -->
        <div class="w-full md:w-1/3 space-y-6">
          <div
            class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100"
          >
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Temukan Kami</h1>

            <div class="space-y-6">
              <div class="flex items-start">
                <div
                  class="w-10 h-10 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center flex-shrink-0 mt-1"
                >
                  <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="ml-4">
                  <h3 class="font-bold text-gray-900">Alamat</h3>
                  <p class="text-gray-600 text-sm mt-1">
                    {{ $contactAddress }}
                  </p>
                </div>
              </div>

              <div class="flex items-start">
                <div
                  class="w-10 h-10 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center flex-shrink-0 mt-1"
                >
                  <i class="fas fa-route"></i>
                </div>
                <div class="ml-4">
                  <h3 class="font-bold text-gray-900">Rute Perjalanan</h3>
                  <p class="text-gray-600 text-sm mt-1">
                    Sekitar 2.5 jam dari pusat Kota Malang. Akses jalan sudah
                    beraspal namun berkelok-kelok.
                  </p>
                </div>
              </div>
            </div>

            <a
              href="https://goo.gl/maps/dummy"
              target="_blank"
              class="block w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-center transition-colors shadow-blue-600/30 shadow-lg"
            >
              <i class="fas fa-directions mr-2"></i> Buka Google Maps
            </a>
          </div>
        </div>

        <!-- Map Frame -->
        <div
          class="w-full md:w-2/3 h-[500px] md:h-auto bg-gray-200 rounded-2xl overflow-hidden shadow-inner"
        >
          @if($isValidMapsEmbed)
            <iframe
              src="{{ trim($mapsEmbedSrc) }}"
              width="100%"
              height="100%"
              style="border: 0"
              allowfullscreen=""
              loading="lazy"
            >
            </iframe>
          @else
            <div class="w-full h-full flex items-center justify-center text-center px-6">
              <div>
                <div class="text-base font-semibold text-gray-800">Peta tidak dapat ditampilkan</div>
                <div class="text-sm text-gray-600 mt-2">Silakan perbarui Google Maps Embed di Admin → Maps & Footer.</div>
              </div>
            </div>
          @endif
        </div>
      </div>
    </main>

    @include('partials.footer')

    <script src="../js/navbar.js"></script>
  </body>
</html>
