<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FS Dermacos</title>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/main-script.js', 'resources/sass/main-style.scss'])

    @section('meta_tag_default')
      @include('components.fs.meta-tag-default')
    @show

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6R8EY8KBQ8"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-6R8EY8KBQ8');
    </script>

  </head>

  <body class="font-sans antialiased">
    <div class="min-h-screen">
      <div class="fixed w-full h-full bg-primary-grey-50 flex flex-col align-items-center justify-center">
        <img src="{{asset('/images/logo-fsdermacos.png')}}" alt="" class="mx-auto">
        <p class="text-center text-[40px] text-primary-orange-100 font-default">UNDER CONSTRUCTION</p>
      </div>
    </div>
  </body>
</html>