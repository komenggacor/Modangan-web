<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Info Tiket - Pantai Modangan</title>
    <!-- Tailwind CSS -->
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
            fontFamily: {
              sans: ["Outfit", "sans-serif"],
            },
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
      $entry = (int) (\App\Models\SiteSetting::getValue('ticket.entry_price', '10000') ?? '10000');
      $motor = (int) (\App\Models\SiteSetting::getValue('ticket.parking_motor_price', '5000') ?? '5000');
      $car = (int) (\App\Models\SiteSetting::getValue('ticket.parking_car_price', '10000') ?? '10000');
    @endphp
    @include('partials.navbar-pages', ['active' => 'karcis'])

    <!-- Main Content -->
    <main class="flex-grow pt-28 pb-20">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h1 class="text-3xl md:text-5xl font-bold text-gray-900 mb-4">
            Informasi Tiket & Retribusi
          </h1>
          <p class="text-gray-500 text-lg">
            Transparan dan terjangkau untuk pengalaman wisata terbaik.
          </p>
        </div>

        <!-- Tabs/Selector -->
        <div class="flex justify-center mb-10" id="ticket-tabs">
          <button
            onclick="switchTab('modangan')"
            id="btn-modangan"
            class="px-8 py-3 rounded-l-full bg-teal-600 text-white font-semibold transition-all hover:bg-teal-700 focus:outline-none ring-2 ring-teal-600 ring-offset-2"
          >
            Pantai Modangan
          </button>
          <button
            onclick="switchTab('paralayang')"
            id="btn-paralayang"
            class="px-8 py-3 rounded-r-full bg-white text-gray-600 border border-gray-300 font-semibold transition-all hover:bg-gray-50 focus:outline-none hover:text-teal-600"
          >
            Paralayang Bukit Waung
          </button>
        </div>

        <!-- Content Area -->
        <div
          class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 min-h-[400px]"
        >
          <!-- TAB 1: MODANGAN -->
          <div id="content-modangan" class="p-8 md:p-12 animate-fadeIn">
            <div class="flex items-center gap-4 mb-8">
              <img
                src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                alt="Pantai"
                class="w-20 h-20 rounded-xl object-cover shadow-md"
              />
              <div>
                <h2 class="text-2xl font-bold text-gray-900">
                  Wisata Pantai Modangan
                </h2>
                <p class="text-teal-600 font-medium">Buka 24 Jam</p>
              </div>
            </div>

            <div class="space-y-6">
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-user-tag text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium"
                    >Tiket Masuk Pengunjung</span
                  >
                </div>
                <span class="text-gray-900 font-bold text-lg"
                  >Rp {{ number_format($entry, 0, ',', '.') }}
                  <span class="text-sm font-normal text-gray-500"
                    >/ orang</span
                  ></span
                >
              </div>
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-motorcycle text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium"
                    >Parkir Sepeda Motor</span
                  >
                </div>
                <span class="text-gray-900 font-bold text-lg">Rp {{ number_format($motor, 0, ',', '.') }}</span>
              </div>
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-car text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium">Parkir Mobil</span>
                </div>
                <span class="text-gray-900 font-bold text-lg">Rp {{ number_format($car, 0, ',', '.') }}</span>
              </div>
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-bus text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium"
                    >Parkir Elf / Bus Mini</span
                  >
                </div>
                <span class="text-gray-900 font-bold text-lg">Rp 20.000</span>
              </div>
            </div>

            <div
              class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg"
            >
              <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                <p class="text-sm text-blue-800">
                  <strong>Catatan:</strong> Tiket masuk sudah termasuk akses ke
                  toilet umum dan musholla. Untuk area camping ground dikenakan
                  biaya tambahan sewa lahan (jika membawa tenda sendiri).
                </p>
              </div>
            </div>
          </div>

          <!-- TAB 2: PARALAYANG -->
          <div
            id="content-paralayang"
            class="hidden p-8 md:p-12 animate-fadeIn"
          >
            <div class="flex items-center gap-4 mb-8">
              <img
                src="https://images.unsplash.com/photo-1533227268428-f9ed0900fb3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                alt="Paralayang"
                class="w-20 h-20 rounded-xl object-cover shadow-md"
              />
              <div>
                <h2 class="text-2xl font-bold text-gray-900">
                  Paralayang Bukit Waung
                </h2>
                <p class="text-teal-600 font-medium">Buka 08.00 - 17.00 WIB</p>
              </div>
            </div>

            <div class="space-y-6">
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-ticket-alt text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium"
                    >Tiket Masuk Spot Foto</span
                  >
                </div>
                <span class="text-gray-900 font-bold text-lg">Gratis*</span>
              </div>
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-parachute-box text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium"
                    >Paket Tandem Paralayang</span
                  >
                </div>
                <span class="text-gray-900 font-bold text-lg"
                  >Rp 350.000
                  <span class="text-sm font-normal text-gray-500"
                    >/ flight</span
                  ></span
                >
              </div>
              <div
                class="flex justify-between items-center py-4 border-b border-gray-200 hover:bg-gray-50 transition-colors px-2 rounded-lg"
              >
                <div class="flex items-center gap-3">
                  <i class="fas fa-camera text-teal-500 w-6"></i>
                  <span class="text-gray-700 font-medium"
                    >Jasa Dokumentasi GoPro</span
                  >
                </div>
                <span class="text-gray-900 font-bold text-lg">Rp 50.000</span>
              </div>
            </div>

            <div
              class="mt-8 bg-orange-50 border-l-4 border-orange-500 p-4 rounded-r-lg"
            >
              <div class="flex items-start">
                <i
                  class="fas fa-exclamation-triangle text-orange-500 mt-1 mr-3"
                ></i>
                <p class="text-sm text-orange-800">
                  <strong>Penting:</strong> *Gratis tiket masuk spot foto jika
                  sudah membayar tiket masuk utama di gerbang bawah. Aktivitas
                  terbang bergantung pada kondisi angin dan cuaca. Hubungi admin
                  untuk reservasi terbang.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    @include('partials.footer')

    <!-- Simple Tab Script -->
    <script>
      function switchTab(tabName) {
        const btnModangan = document.getElementById("btn-modangan");
        const btnParalayang = document.getElementById("btn-paralayang");
        const contentModangan = document.getElementById("content-modangan");
        const contentParalayang = document.getElementById("content-paralayang");

        if (tabName === "modangan") {
          btnModangan.className =
            "px-8 py-3 rounded-l-full bg-teal-600 text-white font-semibold transition-all shadow-md z-10";
          btnParalayang.className =
            "px-8 py-3 rounded-r-full bg-white text-gray-600 border border-gray-300 font-semibold transition-all hover:bg-gray-50";

          contentModangan.classList.remove("hidden");
          contentParalayang.classList.add("hidden");
        } else {
          btnModangan.className =
            "px-8 py-3 rounded-l-full bg-white text-gray-600 border border-gray-300 font-semibold transition-all hover:bg-gray-50";
          btnParalayang.className =
            "px-8 py-3 rounded-r-full bg-teal-600 text-white font-semibold transition-all shadow-md z-10";

          contentModangan.classList.add("hidden");
          contentParalayang.classList.remove("hidden");
        }
      }
    </script>
    <script src="../js/navbar.js"></script>
  </body>
</html>
