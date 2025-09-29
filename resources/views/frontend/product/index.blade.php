@extends('layouts.app-frontend')

@section('content')

  @include('frontend.product.components.skincare')

  @include('frontend.product.components.bodycare')

  @include('frontend.product.components.cleaner')

  @include('frontend.product.components.whitening')

  @include('frontend.product.components.anti-aging')

  @include('frontend.product.components.sun-screen')

  @include('frontend.product.components.acne')

  @include('frontend.product.components.moisturizer')

  @include('frontend.product.components.body')

  @include('frontend.product.components.peeling')

  @include('frontend.product.components.hair')

@endsection

@section('customscript')
  <script>
    var carouselSwiper = new Swiper(".product__skincare-swiper, .product__cleaner-swiper", {
      // loop: true,
      spaceBetween: 10,
      slidesPerView: 2,
      resistanceRatio: 0,
      autoplay: {
        delay: 2000,
      },
      // navigation: {
      //   nextEl: ".swiper-button-next",
      //   prevEl: ".swiper-button-prev",
      // },
      breakpoints: {
        768: {
          spaceBetween: 15,
          slidesPerView: 5,
        },
        1024: {
          spaceBetween: 20,
          slidesPerView: 6,
        },
      },
    });
  </script>
@endsection