<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Paralayang - Bukit Waung</title>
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
  <body class="bg-white text-gray-800">
    @include('partials.navbar-pages', ['active' => 'wisata'])

    <!-- Content -->
    <div class="pt-28 pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div
        class="rounded-3xl overflow-hidden bg-gray-900 text-white shadow-2xl relative mb-12"
      >
        <img
          src="https://images.unsplash.com/photo-1516214104703-d870798883c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80"
          alt="Paralayang"
          class="w-full h-96 object-cover opacity-60"
        />
        <div
          class="absolute inset-0 flex flex-col items-center justify-center text-center p-6"
        >
          <span
            class="bg-teal-500 text-white px-4 py-1 rounded-full text-sm font-bold mb-4 uppercase tracking-widest"
            >Sport Tourism</span
          >
          <h1 class="text-4xl md:text-6xl font-bold mb-4">
            Paralayang Bukit Waung
          </h1>
          <p class="text-xl max-w-2xl text-gray-200">
            Terbang bebas di atas hamparan laut selatan dengan pemandangan yang
            tak terlupakan.
          </p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <div class="md:col-span-2 space-y-8">
          <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">
              Tentang Destinasi
            </h2>
            <p class="text-gray-600 leading-relaxed text-lg">
              Bukit Waung terletak tepat di sisi timur Pantai Modangan.
              Ketinggiannya yang ideal dan hembusan angin laut yang stabil
              menjadikannya salah satu spot paralayang terbaik di Jawa Timur.
              Anda bisa melihat garis pantai panjang yang memukau dari
              ketinggian.
            </p>
          </div>

          <div class="bg-teal-50 rounded-2xl p-8 border border-teal-100">
            <h3 class="text-2xl font-bold text-teal-800 mb-6">
              Aktivitas Tersedia
            </h3>
            <ul class="space-y-4">
              <li class="flex items-start">
                <span
                  class="w-8 h-8 rounded-full bg-teal-200 flex items-center justify-center text-teal-700 mr-4 mt-1"
                  ><i class="fas fa-check"></i
                ></span>
                <div>
                  <h4 class="font-bold text-gray-900">Tandem Flight</h4>
                  <p class="text-sm text-gray-600">
                    Terbang didampingi instruktur profesional bersertifikat.
                    Aman untuk pemula.
                  </p>
                </div>
              </li>
              <li class="flex items-start">
                <span
                  class="w-8 h-8 rounded-full bg-teal-200 flex items-center justify-center text-teal-700 mr-4 mt-1"
                  ><i class="fas fa-check"></i
                ></span>
                <div>
                  <h4 class="font-bold text-gray-900">Spot Foto Sunset</h4>
                  <p class="text-sm text-gray-600">
                    Nikmati pemandangan matahari terbenam terbaik tanpa harus
                    terbang.
                  </p>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <div class="space-y-6">
          <!-- Weather Widget (Dummy) -->
          <div
            class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6"
          >
            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
              <i class="fas fa-cloud-sun text-yellow-500"></i> Kondisi Cuaca
            </h3>
            <div class="text-center py-4">
              <span class="text-5xl font-bold text-gray-800">28°C</span>
              <p class="text-teal-500 font-medium">Cerah Berawan</p>
              <div class="mt-4 flex justify-center gap-4 text-sm text-gray-500">
                <span><i class="fas fa-wind"></i> 12 km/h</span>
                <span><i class="fas fa-tint"></i> 60%</span>
              </div>
            </div>
            <div
              class="mt-4 pt-4 border-t border-gray-100 text-xs text-gray-400 text-center"
            >
              *Update terakhir: Hari ini 12:00
            </div>
          </div>

          <!-- Info Box -->
          <div class="bg-gray-900 text-white rounded-2xl shadow-lg p-6">
            <h3 class="font-bold mb-4 text-teal-400">Jam Operasional</h3>
            <ul class="space-y-2 text-gray-300 text-sm">
              <li class="flex justify-between">
                <span>Senin - Jumat</span> <span>08:00 - 16:00</span>
              </li>
              <li class="flex justify-between">
                <span>Sabtu - Minggu</span> <span>07:00 - 17:00</span>
              </li>
            </ul>
            <a
              href="{{ url('pages/karcis.html') }}"
              class="block w-full mt-6 bg-teal-500 hover:bg-teal-600 text-white text-center py-2 rounded-lg transition-colors font-medium"
              >Cek Harga Tiket</a
            >
          </div>
        </div>
      </div>
    </div>

    @include('partials.footer')
    <script src="../js/navbar.js"></script>
  </body>
</html>
