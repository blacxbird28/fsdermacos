@extends('layouts.app-frontend')

@section('content')

  @include('frontend.service-new.components.pros')

  @include('frontend.service-new.components.flow')

@endsection

@section('customscript')
  <script>
    var carouselSwiper = new Swiper(".flow-swiper", {
      loop: false,
      slidesPerView: 1,
      // autoplay: false,
      autoplay: {
        delay: 2000,
      },
      // navigation: {
      //   nextEl: ".swiper-button-next",
      //   prevEl: ".swiper-button-prev",
      // },
    });
  </script>
@endsection