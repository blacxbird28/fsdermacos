<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FS'Dermacos | Jasa Maklon Skincare</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link href="{{ asset('css/jquery-ui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/animate.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/@material-tailwind/html@latest/styles/material-tailwind.css"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    @section('meta_tag_default')
      @include('components.fs.meta-tag-default')
    @show

    @if (env('APP_ENV')!='prod')
      <!-- Scripts -->
      @vite(['resources/css/app.css', 'resources/sass/main-style.scss'])
    @else 
      <link href="{{ asset('css/style.css') }}" rel="stylesheet">
      <link href="{{ asset('build/dist/app.css') }}" rel="stylesheet">
      <link href="{{ asset('build/dist/main-style.css') }}" rel="stylesheet">
    @endif
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6R8EY8KBQ8"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-6R8EY8KBQ8');
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "WebPage",
          "@id": "https://fsdermacos.co.id/",
          "url": "https://fsdermacos.co.id/",
          "name": "FS'Dermacos | Jasa Maklon Skincare",
          "isPartOf": {
            "@id": "https://fsdermacos.co.id/#website"
          },
          "primaryImageOfPage": {
            "@id": "https://fsdermacos.co.id/#primaryimage"
          },
          "image": {
            "@id": "https://fsdermacos.co.id/#primaryimage"
          },
          "thumbnailUrl": "https://fsdermacos.co.id/public/images/main-image.png",
          "datePublished": "2024-04-28T08:04:37+00:00",
          "dateModified": "2024-11-20T02:03:32+00:00",
          "description": "FS Dermacos menawarkan jasa maklon skincare terpercaya dengan legalitas lengkap dan bahan baku berkualitas tinggi.",
          "breadcrumb": {
            "@id": "https://fsdermacos.co.id/#breadcrumb"
          },
          "inLanguage": "en-US",
          "potentialAction": [
            {
              "@type": "ReadAction",
              "target": [
                "https://fsdermacos.co.id/"
              ]
            }
          ]
        },
        {
          "@type": "ImageObject",
          "inLanguage": "en-US",
          "@id": "https://fsdermacos.co.id/#primaryimage",
          "url": "https://fsdermacos.co.id/public/images/main-image.png",
          "contentUrl": "https://fsdermacos.co.id/public/images/main-image.png",
          "width": 800,
          "height": 640,
          "caption": "FS'Dermacos | Jasa Maklon Skincare"
        },
        {
          "@type": "BreadcrumbList",
          "@id": "https://fsdermacos.co.id/#breadcrumb",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Home"
            }
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://fsdermacos.co.id/#website",
          "url": "https://fsdermacos.co.id/",
          "name": "FS'Dermacos",
          "description": "FS Dermacos menawarkan jasa maklon skincare terpercaya dengan legalitas lengkap dan bahan baku berkualitas tinggi.",
          "potentialAction": [
            {
              "@type": "SearchAction",
              "target": {
                "@type": "EntryPoint",
                "urlTemplate": "https://fsdermacos.co.id/article/search?keyword={search_term_string}"
              },
              "query-input": {
                "@type": "PropertyValueSpecification",
                "valueRequired": true,
                "valueName": "search_term_string"
              }
            }
          ],
          "inLanguage": "en-US"
        }
      ]
    }
  </script>
  
  </head>
  <body class="font-sans antialiased">
    <div class="min-h-screen">
      @include('layouts.frontend.header')

      <!-- Page Content -->
      <main>
          @yield('content')
      </main>

      @include('layouts.frontend.footer')

      <div class="popup__overlay JS__popup-close"></div>
      
        <a href="https://wa.me/6285954346054?&amp;text=Halo, Saya tertarik dengan maklon FS Dermacos" target="_blank" rel="noreferrer" class="whatsapp__chat fixed w-[100px] top-[50%] right-2 z-9 transition-all w-[40px] hover:scale-[1.1] hover:right-[10px] lg:w-[100px]">
          <img src="{{asset('images/chat.png')}}" alt="">
        </a>

    </div>
  </body>

  <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
  <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
  <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('js/wow.min.js') }}"></script>
  <script src="{{ asset('js/jquery.zoom.js') }}"></script>
  <script src="https://unpkg.com/@material-tailwind/html@latest/scripts/collapse.js"></script>

  @if (env('APP_ENV')!='prod')
    <!-- Scripts -->
    @vite(['resources/js/app.js', 'resources/js/main-script.js'])
  @else 
    <script src="{{ asset('build/dist/main-script.js') }}"></script>
    <script src="{{ asset('build/dist/app2.js') }}"></script>
  @endif

  @yield('customscript')
  
  <script>
    // new WOW().init();
    
      $(document).ready(function(){
        $('#history-map').zoom();
      });
  </script>
</html>
