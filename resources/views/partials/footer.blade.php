<!-- Footer Component -->
@php
  $contactAddress = \App\Models\SiteSetting::getValue('contact.address', 'Dusun Kalitekuk, Desa Sumberoto, Kec. Donomulyo, Kab. Malang, Jawa Timur');
  $contactPhone = \App\Models\SiteSetting::getValue('contact.phone', '+62 812-3456-7890');
  $contactEmail = \App\Models\SiteSetting::getValue('contact.email', 'info@pantaimodangan.com');
  $instagramUrl = \App\Models\SiteSetting::getValue('social.instagram_url', '#');
  $facebookUrl = \App\Models\SiteSetting::getValue('social.facebook_url', '#');
  $youtubeUrl = \App\Models\SiteSetting::getValue('social.youtube_url', '#');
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
<footer class="bg-gray-900 text-white pt-16 pb-8 border-t border-gray-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
      <!-- Brand -->
      <div>
        <h3 class="text-2xl font-bold mb-6">
          MODANGAN<span class="text-teal-500">.</span>
        </h3>
        <p class="text-gray-400 leading-relaxed mb-6">
          Nikmati keindahan alam selatan Malang dengan pesona pantai pasir
          putih, hutan pinus yang asri, dan paralayang yang memacu adrenalin.
        </p>
        <div class="flex space-x-4">
          <a
            href="{{ $instagramUrl ?: '#' }}"
            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-teal-500 hover:text-white transition-all"
          >
            <i class="fab fa-instagram"></i>
          </a>
          <a
            href="{{ $facebookUrl ?: '#' }}"
            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-teal-500 hover:text-white transition-all"
          >
            <i class="fab fa-facebook-f"></i>
          </a>
          <a
            href="{{ $youtubeUrl ?: '#' }}"
            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-teal-500 hover:text-white transition-all"
          >
            <i class="fab fa-youtube"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="text-lg font-semibold mb-6 text-teal-400">Jelajahi</h4>
        <ul class="space-y-4 text-gray-400">
          <li>
            <a href="{{ url('/') }}" class="hover:text-white transition-colors"
              >Beranda</a
            >
          </li>
          <li>
            <a
              href="{{ url('pages/karcis.html') }}"
              class="hover:text-white transition-colors"
              >Info Tiket</a
            >
          </li>
          <li>
            <a
              href="{{ url('pages/sewa-tenda/index.html') }}"
              class="hover:text-white transition-colors"
              >Camping Ground</a
            >
          </li>
          <li>
            <a
              href="{{ url('pages/wisata-sekitar.html') }}"
              class="hover:text-white transition-colors"
              >Paralayang</a
            >
          </li>
          <li>
            <a
              href="{{ url('pages/lokasi.html') }}"
              class="hover:text-white transition-colors"
              >Peta Lokasi</a
            >
          </li>
        </ul>
      </div>
      
      <!-- Contact -->
      <div>
        <h4 class="text-lg font-semibold mb-6 text-teal-400">Kontak Kami</h4>
        <ul class="space-y-4 text-gray-400">
          <li class="flex items-start">
            <i class="fas fa-map-marker-alt mt-1.5 mr-3 text-teal-500"></i>
            <span>{{ $contactAddress }}</span>
          </li>
          <li class="flex items-center">
            <i class="fas fa-phone mt-0.5 mr-3 text-teal-500"></i>
            <span>{{ $contactPhone }}</span>
          </li>
          <li class="flex items-center">
            <i class="fas fa-envelope mt-0.5 mr-3 text-teal-500"></i>
            <span>{{ $contactEmail }}</span>
          </li>
        </ul>
      </div>

      <!-- Maps Preview -->
      <div>
        <h4 class="text-lg font-semibold mb-6 text-teal-400">Lokasi</h4>
        <div
          class="rounded-lg overflow-hidden h-48 w-full bg-gray-800 relative group"
        >
          <!-- Placeholder Map Image using Generate Image later or via placeholder -->
          @if($isValidMapsEmbed)
            <iframe
              src="{{ trim($mapsEmbedSrc) }}"
              width="100%"
              height="100%"
              style="border: 0; filter: grayscale(100%) invert(92%) contrast(83%)"
              allowfullscreen=""
              loading="lazy"
              class="group-hover:filter-none transition-all duration-500"
            >
            </iframe>
          @else
            <div class="w-full h-full flex items-center justify-center text-center px-4">
              <p class="text-gray-400 text-sm">Peta belum tersedia.</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div
      class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center"
    >
      <p class="text-gray-500 text-sm">
        © 2025 Pantai Modangan. All rights reserved.
      </p>
      <div class="flex space-x-6 mt-4 md:mt-0 text-gray-500 text-sm">
        <a href="#" class="hover:text-white">Privacy Policy</a>
        <a href="#" class="hover:text-white">Terms of Service</a>
      </div>
    </div>
  </div>
</footer>
