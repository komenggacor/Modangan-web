<!-- Navbar Component -->
<nav
  class="fixed w-full z-50 transition-all duration-300 bg-transparent text-white top-0 left-0"
>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-20">
      <!-- Logo -->
      <div class="flex-shrink-0">
        <a href="{{ url('/') }}" class="font-bold text-2xl tracking-wider">
          MODANGAN<span class="text-teal-400">.</span>
        </a>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden md:block">
        <div class="ml-10 flex items-baseline space-x-8">
          <a
            href="{{ url('/') }}"
            class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
            >Home</a
          >
          <a
            href="{{ url('pages/karcis.html') }}"
            class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
            >Karcis</a
          >
          <a
            href="{{ url('pages/sejarah.html') }}"
            class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
            >Sejarah</a
          >
          <a
            href="{{ url('pages/sewa-tenda/index.html') }}"
            class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
            >Sewa Tenda</a
          >
          <a
            href="{{ url('pages/galeri.html') }}"
            class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
            >Galeri</a
          >
          <a
            href="{{ url('pages/wisata-sekitar.html') }}"
            class="hover:text-teal-300 transition-colors px-3 py-2 rounded-md text-sm font-medium"
            >Wisata Sekitar</a
          >
          <a
            href="{{ url('pages/lokasi.html') }}"
            class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-full text-sm font-medium transition-all shadow-lg hover:shadow-teal-500/30"
            >Lokasi</a
          >
        </div>
      </div>

      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button
          id="nav-toggle"
          type="button"
          class="inline-flex items-center justify-center p-2 rounded-md hover:text-white hover:bg-gray-700/50 focus:outline-none transition-colors"
        >
          <svg
            class="h-6 w-6"
            stroke="currentColor"
            fill="none"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"
            />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div
    id="nav-menu"
    class="hidden md:hidden bg-white/95 backdrop-blur-md text-gray-800 shadow-xl absolute w-full left-0"
  >
    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
      <a
        href="{{ url('/') }}"
        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-teal-50 hover:text-teal-600"
        >Home</a
      >
      <a
        href="{{ url('pages/karcis.html') }}"
        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-teal-50 hover:text-teal-600"
        >Karcis</a
      >
      <a
        href="{{ url('pages/sejarah.html') }}"
        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-teal-50 hover:text-teal-600"
        >Sejarah</a
      >
      <a
        href="{{ url('pages/sewa-tenda/index.html') }}"
        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-teal-50 hover:text-teal-600"
        >Sewa Tenda</a
      >
      <a
        href="{{ url('pages/galeri.html') }}"
        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-teal-50 hover:text-teal-600"
        >Galeri</a
      >
      <a
        href="{{ url('pages/wisata-sekitar.html') }}"
        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-teal-50 hover:text-teal-600"
        >Paralayang</a
      >
      <a
        href="{{ url('pages/lokasi.html') }}"
        class="block px-3 py-2 rounded-md text-base font-medium bg-teal-500 text-white mt-4 text-center"
        >Lokasi</a
      >
    </div>
  </div>
</nav>
