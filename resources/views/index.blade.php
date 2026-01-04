<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pantai Modangan - Pesona Selatan Malang</title>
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
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css" />
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  </head>
  <body class="bg-gray-50 text-gray-800">
    @php
      $entry = (int) (\App\Models\SiteSetting::getValue('ticket.entry_price', '10000') ?? '10000');
      $motor = (int) (\App\Models\SiteSetting::getValue('ticket.parking_motor_price', '5000') ?? '5000');
      $car = (int) (\App\Models\SiteSetting::getValue('ticket.parking_car_price', '10000') ?? '10000');
      $youtube = \App\Models\SiteSetting::getValue('promo.youtube_embed_url', 'https://www.youtube.com/embed/ScMzIvxBSi4');
      $ytQueryJoin = (is_string($youtube) && str_contains($youtube, '?')) ? '&' : '?';
    @endphp
    <!-- NAVBAR (Direct Paste for Static File Compatibility) -->
    <nav
      class="fixed w-full z-50 transition-all duration-300 bg-transparent text-white top-0 left-0 navbar-scroll-effect"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
          <div class="flex-shrink-0">
            <a href="#" class="font-bold text-2xl tracking-wider">
              MODANGAN<span class="text-teal-400">.</span>
            </a>
          </div>
          <!-- Desktop Menu -->
          <div class="hidden md:block">
            <div class="ml-10 flex items-baseline space-x-8">
              <a
                href="#"
                class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
                >Home</a
              >
              <a
                href="#karcis-section"
                class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
                >Karcis</a
              >
              <a
                href="#sejarah-section"
                class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
                >Sejarah</a
              >
              <a
                href="#sewa-tenda-section"
                class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
                >Sewa Tenda</a
              >
              <a
                href="#galeri-section"
                class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
                >Galeri</a
              >
              <a
                href="#wisata-sekitar-section"
                class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
                >Paralayang</a
              >
              <a
                href="#footer-section"
                class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-full text-sm font-medium transition-all shadow-lg hover:shadow-teal-500/30"
                >Lokasi</a
              >
            </div>
          </div>
          <!-- Mobile Button -->
          <div class="md:hidden">
            <button
              id="nav-toggle"
              type="button"
              class="inline-flex items-center justify-center p-2 rounded-md hover:text-white hover:bg-white/10 focus:outline-none transition-colors"
            >
              <i class="fas fa-bars text-2xl"></i>
            </button>
          </div>
        </div>
      </div>
      <!-- Mobile Menu -->
      <div
        id="nav-menu"
        class="hidden md:hidden bg-white/95 backdrop-blur-md text-gray-800 shadow-xl absolute w-full left-0 border-b border-gray-100"
      >
        <div class="px-4 pt-2 pb-6 space-y-2">
          <a
            href="#"
            class="block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-50 hover:text-teal-600 transition-colors"
            >Home</a
          >
          <a
            href="#karcis-section"
            class="block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-50 hover:text-teal-600 transition-colors"
            >Karcis</a
          >
          <a
            href="#sejarah-section"
            class="block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-50 hover:text-teal-600 transition-colors"
            >Sejarah</a
          >
          <a
            href="#sewa-tenda-section"
            class="block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-50 hover:text-teal-600 transition-colors"
            >Sewa Tenda</a
          >
          <a
            href="#galeri-section"
            class="block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-50 hover:text-teal-600 transition-colors"
            >Galeri</a
          >
          <a
            href="#wisata-sekitar-section"
            class="block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-50 hover:text-teal-600 transition-colors"
            >Wisata Sekitar</a
          >
          <a
            href="#footer-section"
            class="block px-3 py-3 rounded-lg text-base font-medium bg-teal-500 text-white text-center mt-4"
            >Lokasi</a
          >
        </div>
      </div>
    </nav>

    <!-- HERO SECTION -->
    <header
      class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden"
    >
      <!-- Background Image with Overlay -->
      <div class="absolute inset-0 z-0">
        <img
          src="https://images.unsplash.com/photo-1505228395891-9a51e7e86bf6?q=80&w=1933&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
          alt="Pantai Modangan Hero"
          class="w-full h-full object-cover parallax-bg scale-110"
        />
        <div
          class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/30 to-gray-50"
        ></div>
      </div>

      <div
        class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto mt-16"
      >
        <span
          class="inline-block py-1 px-3 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-white text-sm font-medium mb-6 uppercase tracking-wider animate-fadeIn"
        >
          Hidden Gem Malang Selatan
        </span>
        <h1
          class="text-4xl sm:text-6xl md:text-7xl font-bold text-white mb-6 leading-tight text-shadow"
        >
          Jelajahi Keindahan <br class="hidden md:block" />
          <span
            class="text-transparent bg-clip-text bg-gradient-to-r from-teal-200 to-teal-500"
            >Pantai Modangan</span
          >
        </h1>
        <p
          class="text-lg sm:text-xl text-gray-200 mb-10 max-w-2xl mx-auto leading-relaxed"
        >
          Perpaduan harmonis antara deburan ombak laut selatan, hutan pinus yang
          asri, dan bukit paralayang yang menantang adrenalin.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a
            href="#karcis-section"
            class="px-8 py-4 bg-teal-500 hover:bg-teal-600 text-white rounded-full font-semibold transition-all shadow-lg hover:shadow-teal-500/40 flex items-center justify-center gap-2 group"
          >
            <i
              class="fas fa-play text-sm group-hover:scale-110 transition-transform"
            ></i>
            Tonton Video
          </a>
          <a
            href="pages/sewa-tenda/index.html"
            class="px-8 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-full font-semibold transition-all flex items-center justify-center gap-2"
          >
            <i class="fas fa-campground"></i>
            Camping Sekarang
          </a>
        </div>
      </div>

      <!-- Scroll Down Indicator -->
      <div
        class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce"
      >
        <a
          href="#karcis-section"
          class="text-white/70 hover:text-white transition-colors"
        >
          <i class="fas fa-chevron-down text-2xl"></i>
        </a>
      </div>
    </header>

    <!-- SECTION 1: VIDEO WISATA & KARCIS (WAJIB ADA) -->
    <section id="karcis-section" class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll fade-in">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            Rasakan Suasananya
          </h2>
          <div class="w-20 h-1 bg-teal-500 mx-auto rounded-full"></div>
          <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
            Intip keseruan yang menanti Anda. Dari sunrise yang memukau hingga
            adrenalin paralayang di langit Modangan.
          </p>
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center">
          <!-- Video Column -->
          <div
            class="relative group rounded-2xl overflow-hidden shadow-2xl bg-black aspect-video animate-on-scroll slide-left delay-100"
          >
            <iframe
              class="w-full h-full absolute inset-0"
              src="{{ $youtube }}{{ $ytQueryJoin }}controls=1&rel=0"
              title="Video Wisata Pantai Modangan"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen
            >
            </iframe>
          </div>

          <!-- Karcis Info Column -->
          <div
            class="bg-gray-50 rounded-2xl p-8 md:p-10 border border-gray-100 shadow-lg animate-on-scroll slide-right delay-200"
          >
            <div class="flex items-center gap-3 mb-6">
              <div
                class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center text-teal-600"
              >
                <i class="fas fa-ticket-alt text-xl"></i>
              </div>
              <h3 class="text-2xl font-bold text-gray-900">Tiket Masuk</h3>
            </div>

            <p class="text-gray-600 mb-8 leading-relaxed">
              Nikmati akses penuh ke area Pantai Modangan dan spot foto ikonik
              di Bukit Waung dengan harga yang sangat terjangkau.
            </p>

            <div class="space-y-4 mb-8">
              <div
                class="flex justify-between items-center border-b border-gray-200 pb-3"
              >
                <span class="text-gray-700 font-medium"
                  >Tiket Masuk (Per Orang)</span
                >
                <span class="text-teal-600 font-bold">Rp {{ number_format($entry, 0, ',', '.') }}</span>
              </div>
              <div
                class="flex justify-between items-center border-b border-gray-200 pb-3"
              >
                <span class="text-gray-700 font-medium">Parkir Motor</span>
                <span class="text-teal-600 font-bold">Rp {{ number_format($motor, 0, ',', '.') }}</span>
              </div>
              <div class="flex justify-between items-center pb-3">
                <span class="text-gray-700 font-medium">Parkir Mobil</span>
                <span class="text-teal-600 font-bold">Rp {{ number_format($car, 0, ',', '.') }}</span>
              </div>
            </div>

            <a
              href="pages/karcis.html"
              class="w-full block text-center bg-teal-500 hover:bg-teal-600 text-white font-semibold py-3 px-6 rounded-xl transition-all shadow-md hover:shadow-lg"
            >
              Lihat Detail Harga Lengkap <i class="fas fa-arrow-right ml-2"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: DISCOVER (Sejarah & Paralayang) -->
    <section
      id="sejarah-section"
      class="py-20 bg-gray-50 relative overflow-hidden"
    >
      <div id="wisata-sekitar-section" class="absolute top-0"></div>
      <!-- Decoration -->
      <div
        class="absolute top-0 right-0 w-64 h-64 bg-teal-100/50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"
      ></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="order-2 lg:order-1 animate-on-scroll slide-up">
            <div class="relative">
              <img
                src="https://images.unsplash.com/photo-1506477331477-33d5d8b3dc85?q=80&w=734&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                alt="Pantai Modangan History"
                class="rounded-3xl shadow-2xl w-full object-cover h-[500px]"
              />
              <!-- Floating Card -->
              <div
                class="absolute -bottom-6 -right-6 md:bottom-10 md:-right-10 bg-white p-6 rounded-2xl shadow-xl max-w-xs animate-bounce"
                style="animation-duration: 3s"
              >
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-star text-yellow-400"></i>
                  <span class="font-bold text-gray-900">Est. 1000+ Tahun</span>
                </div>
                <p class="text-sm text-gray-600">
                  Situs bersejarah yang menyimpan legenda masyarakat setempat.
                </p>
              </div>
            </div>
          </div>

          <div class="order-1 lg:order-2 animate-on-scroll slide-up delay-100">
            <span
              class="text-teal-600 font-bold text-sm tracking-widest uppercase mb-2 block"
              >Tentang Destinasi</span
            >
            <h2
              class="text-3xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight"
            >
              Lebih Dari Sekadar <span class="text-teal-500">Pantai Biasa</span>
            </h2>
            @php
              $latestHistory = \App\Models\HistoryArticle::query()
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->first();
            @endphp
            <p class="text-gray-600 mb-6 text-lg leading-relaxed">
              @if($latestHistory && $latestHistory->content)
                {{ \Illuminate\Support\Str::limit($latestHistory->content, 220) }}
              @else
                Pantai Modangan bukan hanya tentang pasir putih. Di sini, sejarah
                kuno bertemu dengan petualangan modern. Temukan cerita di balik
                batuan karang dan rasakan sensasi terbang di Bukit Waung.
              @endif
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
              <a
                href="pages/sejarah.html"
                class="group p-5 bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100 transition-all cursor-pointer"
              >
                <div
                  class="w-10 h-10 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"
                >
                  <i class="fas fa-history"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Jejak Sejarah</h4>
                <p
                  class="text-sm text-gray-500 group-hover:text-orange-600 transition-colors"
                >
                  Telusuri asal-usul legenda →
                </p>
              </a>
              <a
                href="pages/wisata-sekitar.html"
                class="group p-5 bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-100 transition-all cursor-pointer"
              >
                <div
                  class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"
                >
                  <i class="fas fa-cloud-sun"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Paralayang</h4>
                <p
                  class="text-sm text-gray-500 group-hover:text-blue-600 transition-colors"
                >
                  Spot terbang terbaik →
                </p>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 3: CAMPING & SEWA TENDA -->
    <section
      id="sewa-tenda-section"
      class="py-20 bg-gray-900 text-white relative"
    >
      <div class="absolute inset-0 z-0 opacity-30 overflow-hidden">
        <img
          src="https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80"
          alt="Camping Background"
          class="w-full h-full object-cover grayscale parallax-bg scale-110"
        />
      </div>

      <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center animate-on-scroll fade-in"
      >
        @php
          $tentPackages = \App\Models\TentPackage::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(2)
            ->get();
        @endphp
        <span
          class="inline-block py-1 px-3 rounded-full bg-teal-500/20 border border-teal-500 text-teal-300 text-xs font-bold uppercase tracking-wider mb-6"
          >Mulai Petualanganmu</span
        >
        <h2 class="text-3xl md:text-5xl font-bold mb-6">
          Camping di Tepi Pantai?
        </h2>
        <p class="text-gray-300 max-w-2xl mx-auto mb-10 text-lg">
          Tidak perlu repot bawa alat sendiri. Kami menyediakan paket sewa tenda
          lengkap dengan matras dan perlengkapan lainnya. Langsung siap huni!
        </p>

        <div class="flex flex-wrap justify-center gap-6">
          @php
            $card1 = $tentPackages[0] ?? null;
            $card2 = $tentPackages[1] ?? null;
          @endphp

          <!-- Card 1 -->
          <div
            class="bg-gray-800 p-6 rounded-2xl w-full sm:w-80 border border-gray-700 hover:border-teal-500 transition-colors text-left transform hover:-translate-y-2 duration-300 animate-on-scroll slide-left"
          >
            <div class="h-40 bg-gray-700 rounded-xl mb-4 overflow-hidden">
              <img
                src="{{ $card1 && $card1->image_path ? asset($card1->image_path) : 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                alt="Tenda"
                class="w-full h-full object-cover"
              />
            </div>
            <h3 class="text-xl font-bold mb-2">{{ $card1 ? $card1->name : 'Paket Camping' }}</h3>
            <p class="text-teal-400 font-bold text-lg mb-4">
              Rp {{ $card1 ? number_format((int) $card1->price, 0, ',', '.') : '0' }}
              <span class="text-sm text-gray-500 font-normal">{{ $card1 ? $card1->unit : '' }}</span>
            </p>
            <a
              href="pages/sewa-tenda/detail.html{{ $card1 ? ('?slug=' . $card1->slug) : '' }}"
              class="block w-full py-2 rounded-lg border border-gray-600 hover:bg-teal-500 hover:border-teal-500 hover:text-white text-center transition-all"
              >Sewanya Detail</a
            >
          </div>

          <!-- Card 2 -->
          <div
            class="bg-gray-800 p-6 rounded-2xl w-full sm:w-80 border-2 border-teal-600 relative text-left transform hover:-translate-y-2 duration-300 shadow-teal-500/20 shadow-lg animate-on-scroll slide-right"
          >
            <div
              class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-teal-600 text-white px-3 py-1 rounded-full text-xs font-bold"
            >
              TERLARIS
            </div>
            <div class="h-40 bg-gray-700 rounded-xl mb-4 overflow-hidden">
              <img
                src="{{ $card2 && $card2->image_path ? asset($card2->image_path) : 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                alt="Tenda"
                class="w-full h-full object-cover"
              />
            </div>
            <h3 class="text-xl font-bold mb-2">{{ $card2 ? $card2->name : 'Paket Camping' }}</h3>
            <p class="text-teal-400 font-bold text-lg mb-4">
              Rp {{ $card2 ? number_format((int) $card2->price, 0, ',', '.') : '0' }}
              <span class="text-sm text-gray-500 font-normal">{{ $card2 ? $card2->unit : '' }}</span>
            </p>
            <a
              href="pages/sewa-tenda/detail.html{{ $card2 ? ('?slug=' . $card2->slug) : '' }}"
              class="block w-full py-2 rounded-lg bg-teal-500 hover:bg-teal-600 text-white text-center transition-all"
              >Pesan Sekarang</a
            >
          </div>
        </div>

        <div class="mt-12">
          <a
            href="pages/sewa-tenda/index.html"
            class="inline-flex items-center text-teal-300 hover:text-white transition-colors font-medium"
          >
            Lihat Semua Paket Sewa <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>
      </div>
    </section>

    <!-- SECTION 4: GALLERY PREVIEW -->
    <section
      id="galeri-section"
      class="py-20 bg-white animate-on-scroll fade-in"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
          $galleryPhotos = \App\Models\GalleryPhoto::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

          $g1 = $galleryPhotos[0] ?? null;
          $g2 = $galleryPhotos[1] ?? null;
          $g3 = $galleryPhotos[2] ?? null;
          $g4 = $galleryPhotos[3] ?? null;
          $g5 = $galleryPhotos[4] ?? null;
        @endphp
        <div class="flex justify-between items-end mb-10">
          <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Galeri Momen</h2>
            <p class="text-gray-500">
              Kumpulan kenangan terbaik pengunjung Pantai Modangan
            </p>
          </div>
          <a
            href="pages/galeri.html"
            class="hidden sm:inline-block px-5 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 font-medium transition-colors"
          >
            Lihat Semua
          </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 h-96">
          <!-- Masonry-like grid using helper classes -->
          <div
            class="col-span-2 md:col-span-2 row-span-2 rounded-2xl overflow-hidden relative group"
          >
            <img
              src="{{ $g1 ? asset($g1->path) : 'https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80' }}"
              alt="Pantai Sunset"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            />
            <div
              class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors"
            ></div>
          </div>
          <div class="col-span-1 rounded-2xl overflow-hidden relative group">
            <img
              src="{{ $g2 ? asset($g2->path) : 'https://images.unsplash.com/photo-1533227268428-f9ed0900fb3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
              alt="Paralayang"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            />
          </div>
          <div class="col-span-1 rounded-2xl overflow-hidden relative group">
            <img
              src="{{ $g3 ? asset($g3->path) : 'https://images.unsplash.com/photo-1471922694854-ff1b63b20054?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
              alt="Camping"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            />
          </div>
          <div
            class="col-span-2 md:col-span-2 rounded-2xl overflow-hidden relative group"
          >
            <img
              src="{{ $g4 ? asset($g4->path) : 'https://images.unsplash.com/photo-1506477331477-33d5d8b3dc85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80' }}"
              alt="Hutan Pinus"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            />
          </div>
        </div>

        <div class="mt-8 text-center sm:hidden">
          <a
            href="pages/galeri.html"
            class="inline-block px-6 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 font-medium transition-colors w-full"
          >
            Lihat Semua Galeri
          </a>
        </div>
      </div>
    </section>

    <div id="footer-section">
      @include('partials.footer')
    </div>

    <!-- Scripts -->
    <script src="js/navbar.js"></script>
    <script src="js/animations.js"></script>
  </body>
</html>
