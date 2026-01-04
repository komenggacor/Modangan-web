<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sejarah - Pantai Modangan</title>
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
              serif: ["Merriweather", "serif"],
            },
          },
        },
      };
    </script>
    <link rel="stylesheet" href="../css/custom.css" />
    <!-- Common styles -->
    <link
      href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  </head>
  <body class="bg-stone-50 text-gray-800 font-serif">
    @php
      use App\Models\HistoryArticle;

      $articles = HistoryArticle::query()
        ->where('status', 'published')
        ->orderByDesc('published_at')
        ->orderByDesc('created_at')
        ->get();
    @endphp
    @include('partials.navbar-pages', ['active' => 'sejarah'])

    <!-- HEADER IMAGE -->
    <div class="relative h-[60vh] min-h-[400px]">
      <img
        src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80"
        alt="Sejarah Banner"
        class="w-full h-full object-cover"
      />
      <div
        class="absolute inset-0 bg-black/50 flex items-center justify-center"
      >
        <h1
          class="text-4xl md:text-6xl text-white font-bold font-sans tracking-wide"
        >
          Jejak Waktu Modangan
        </h1>
      </div>
    </div>

    <!-- MAIN CONTENT -->
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
      @forelse($articles as $article)
        @php
          $date = $article->published_at ?? $article->created_at;
        @endphp
        <article class="prose prose-lg prose-stone mx-auto">
          <span
            class="block text-center text-teal-600 font-sans font-bold tracking-widest text-sm uppercase mb-4"
            >Artikel</span
          >

          <h2
            class="text-3xl font-bold text-center text-gray-900 mb-2 font-sans"
          >
            {{ $article->title }}
          </h2>

          <p class="text-center text-sm text-gray-500 font-sans not-prose mb-10">
            Oleh: {{ $article->author_name ?: 'Admin' }}
            @if($date)
              • {{ $date->format('d M Y') }}
            @endif
          </p>

          @if($article->cover_path)
            <figure class="my-12">
              <img
                src="{{ asset($article->cover_path) }}"
                alt="Cover"
                class="w-full rounded-lg shadow-lg mb-3"
              />
            </figure>
          @endif

          @if($article->content)
            <div class="leading-relaxed">
              {!! nl2br(e($article->content)) !!}
            </div>
          @else
            <p class="text-gray-600">(Konten belum diisi.)</p>
          @endif
        </article>

        @if(!$loop->last)
          <div class="my-16 border-t border-gray-200"></div>
        @endif
      @empty
        <div class="text-center text-gray-600 font-sans">
          Belum ada artikel sejarah yang dipublikasikan.
        </div>
      @endforelse

      <!-- Navigation to Next -->
      <div class="mt-20 border-t border-gray-200 pt-10 text-center font-sans">
        <p class="text-gray-500 mb-4">Ingin melihat bukti keindahannya?</p>
        <a
          href="{{ url('pages/galeri.html') }}"
          class="inline-block px-8 py-3 bg-gray-900 text-white rounded-full hover:bg-teal-500 transition-colors font-medium"
          >Buka Galeri Foto</a
        >
      </div>
    </main>

    @include('partials.footer')

    <script src="../js/navbar.js"></script>
  </body>
</html>
