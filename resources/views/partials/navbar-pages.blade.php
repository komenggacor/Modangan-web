<!-- Navbar (Pages) -->
@php
  /** @var string|null $active */
  $active = $active ?? null;

  $linkBase = 'hover:text-teal-600 transition-colors px-3 py-2 rounded-md text-sm font-medium';
  $linkActive = 'text-teal-600 font-bold px-3 py-2 rounded-md text-sm';

  $mobileBase = 'block px-3 py-3 rounded-lg text-base font-medium hover:bg-teal-700 transition-colors';
  $mobileActive = 'block px-3 py-3 rounded-lg text-base font-medium bg-teal-900/50 text-teal-600';
@endphp

<nav class="fixed w-full z-50 transition-all duration-300 bg-white text-gray-800 shadow-md top-0 left-0">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-20">
      <div class="flex-shrink-0">
        <a href="{{ url('/') }}" class="font-bold text-2xl tracking-wider">
          MODANGAN<span class="text-teal-400">.</span>
        </a>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden md:block">
        <div class="ml-10 flex items-baseline space-x-8">
          <a href="{{ url('/') }}" class="{{ $active === 'home' ? $linkActive : $linkBase }}">Home</a>
          <a href="{{ url('pages/karcis.html') }}" class="{{ $active === 'karcis' ? $linkActive : $linkBase }}">Karcis</a>
          <a href="{{ url('pages/sejarah.html') }}" class="{{ $active === 'sejarah' ? $linkActive : $linkBase }}">Sejarah</a>
          <a href="{{ url('pages/sewa-tenda/index.html') }}" class="{{ $active === 'tenda' ? $linkActive : $linkBase }}">Sewa Tenda</a>
          <a href="{{ url('pages/galeri.html') }}" class="{{ $active === 'galeri' ? $linkActive : $linkBase }}">Galeri</a>
          <a href="{{ url('pages/wisata-sekitar.html') }}" class="{{ $active === 'wisata' ? $linkActive : $linkBase }}">Paralayang</a>
          <a
            href="{{ url('pages/lokasi.html') }}"
            class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-full text-sm font-medium transition-all shadow-lg hover:shadow-teal-500/30"
          >
            Lokasi
          </a>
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
  <div id="nav-menu" class="hidden md:hidden bg-teal-800 text-white absolute w-full left-0 border-t border-teal-700">
    <div class="px-4 pt-2 pb-6 space-y-2">
      <a href="{{ url('/') }}" class="{{ $active === 'home' ? $mobileActive : $mobileBase }}">Home</a>
      <a href="{{ url('pages/karcis.html') }}" class="{{ $active === 'karcis' ? $mobileActive : $mobileBase }}">Karcis</a>
      <a href="{{ url('pages/sejarah.html') }}" class="{{ $active === 'sejarah' ? $mobileActive : $mobileBase }}">Sejarah</a>
      <a href="{{ url('pages/sewa-tenda/index.html') }}" class="{{ $active === 'tenda' ? $mobileActive : $mobileBase }}">Sewa Tenda</a>
      <a href="{{ url('pages/galeri.html') }}" class="{{ $active === 'galeri' ? $mobileActive : $mobileBase }}">Galeri</a>
      <a href="{{ url('pages/wisata-sekitar.html') }}" class="{{ $active === 'wisata' ? $mobileActive : $mobileBase }}">Paralayang</a>
      <a href="{{ url('pages/lokasi.html') }}" class="{{ $active === 'lokasi' ? $mobileActive : $mobileBase }}">Lokasi</a>
    </div>
  </div>
</nav>
