@extends('layouts.app-frontend')

@section('content')

  @include('frontend.home-new.components.top')

  @include('frontend.home-new.components.recipe')

  @include('frontend.home-new.components.flow')

  @include('frontend.home-new.components.package')

  @include('frontend.home-new.components.consultation')

  @include('frontend.home-new.components.popup')
@endsection

@section('customscript')
  <script>
    var swiper = new Swiper(".mySwiper", {
      loop: true,
      autoplay: {
        delay: 2500,
      },
    });
  </script>
@endsection