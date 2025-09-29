@props(['productName', 'baseColor', 'bgSectionColor', 'mainImages', 'txtTitle', 'colorTitle', 'titleSize', 'txtDesc', 'sparkle', 'sparklePos', 'center', 'productMain', 'productList' ])

@php

  $newProductMain = str_replace('&quot;', '"', $productMain);
  $productMain    = json_decode($newProductMain, true);
//dd($productMain['title']);
  $newProductList = str_replace('&quot;', '"', $productList);
  $product        = json_decode($newProductList, true);
  $centerSlide    = $center == 'true' ? 'justify-center' : '';

  switch ($titleSize) {
    case 'small':
      $txtSize = 'sm:text-[60px] sm:leading-[60px] lg:text-[50px] xl:text-[60px]';
      break;
    case 'medium':
      $txtSize = 'sm:text-[70px] sm:leading-[70px] lg:text-[70px] xl:text-[75px]';
      break;
    default:
      $txtSize = 'sm:text-[70px] sm:leading-[70px] lg:text-[70px] xl:text-[75px]';
      break;
  }

  $bgColor = '';
  switch($baseColor) {
    case 'primary-orange-100':
      $bgColor = 'bg-primary-orange-100';
      $txtColor = 'text-primary-orange-100';
      break;
    case 'primary-orange-300':
      $bgColor = 'bg-primary-orange-300';
      $txtColor = 'text-primary-orange-300';
      break;
    case 'primary-orange-400':
      $bgColor = 'bg-primary-orange-400';
      $txtColor = 'text-primary-orange-400';
      break;
    case 'primary-green-200':
      $bgColor = 'bg-primary-green-200';
      $txtColor = 'text-primary-green-200';
      break;
    case 'primary-green-300':
      $bgColor = 'bg-primary-green-300';
      $txtColor = 'text-primary-green-300';
      break;
    case 'primary-green-400':
      $bgColor = 'bg-primary-green-400';
      $txtColor = 'text-primary-green-400';
      break;
    default:
      $bgColor = 'bg-primary-orange-75';
      $txtColor = 'text-primary-orange-75';
      break;
  }

  $sparklePosition = '';
  switch($sparklePos) {
    case 'left':
      $sparklePosition = 'absolute top-[30px] left-[-30px]';
      break;
    case 'right':
      $sparklePosition = 'absolute top-[30px] right-[-30px]';
      break;
    default:
      $sparklePosition = 'absolute top-[30px] left-[-30px]';
      break;
  }  

@endphp

<div class="product__skincare relative pt-[50px] md:pt-[250px] pb-[50px] bg-{{$bgSectionColor}}">
  <div class="container">
    <div class="product__skincare-group relative mb-[50px] md:mb-[100px]">
      <div class="row justify-between">
        <div class="col-md-6">
          <div class="text-primary-orange-100 text-[35px] {{$txtSize}} font-botera text-center sm:text-left mb-[10px] leading-none
            lg:space-x-0
            lg:justify-evenly
            lg:mb-[30px]">{!!$txtTitle!!}</div>
        </div>

        <div class="col-md-4">
          <div class="text-primary-black text-[16px] sm:text-[23px] font-default mb-[30px] md:mb-0">{!! html_entity_decode($productMain['description_id']) !!}</div>
        </div>
      </div>

      @if( (new Jenssegers\Agent\Agent)->isDesktop())
      <div class="border-x-black border-t-[3px] border-b-[1px] py-[15px] mb-[30px] lg:mb-0">
        <div class="row justify-between">
          <div class="col-md-4">
            <div class="text-primary-black text-[16px] sm:text-[18px] font-default">{!! html_entity_decode($productMain['title']) !!}</div>
          </div>
  
          <div class="col-md-4">
            <a href="javascript:void(0)" class="flex space-x-2 sm:space-x-0 align-items-center JS__popup no-underline" 
              data-first="false"
              data-popup="{{$productName}}" 
              data-name="{{$productMain['title']}}" 
              data-ingredient="{!!$productMain['ingredients']!!}"
              data-packaging="{{$productMain['packaging_size']}}"
              data-images="{{$mainImages}}">
              <p class="text-primary-black text-[18px] font-default text-center mr-[10px]">Ingredients product </p>
              <img src="{{asset('/images/icons/icon-plus.png')}}" alt="" class="w-[25px] h-[25px]">
            </a>
          </div>
        </div>
      </div>
      @endif

      <div class="row">
        <div class="col-md-4">
          <div class="product__skincare-images relative md:absolute bottom-0 sm:bottom-[-20%] left-[47%] translate-x-[-50%] h-[250px] md:h-auto lg:h-auto">
            {{--<div class="{{$sparklePosition}}">
              <img src="{{$sparkle}}" alt="">
            </div>--}}

            <img src="{{$mainImages}}" alt="" class="w-[40%] sm:w-[50%] lg:w-full h-full object-contain mb-[30px] md:mb-0 mx-auto">
          </div>
        </div>
      </div>

      @if( (new Jenssegers\Agent\Agent)->isMobile())
        <div class="row justify-between">
          <div class="col-md-4">
            <div class="text-primary-black text-[16px] font-default text-center md:text-left">{!! html_entity_decode($productMain['title']) !!}</div>
          </div>
  
          <div class="col-md-4">
            <a href="javascript:void(0)" class="flex justify-center md:justify-start space-x-2 sm:space-x-0 align-items-center JS__popup no-underline"
              data-first="false" 
              data-popup="{{$productName}}" 
              data-name="{{$productMain['title']}}" 
              data-ingredient="{!!$productMain['ingredients']!!}"
              data-packaging="{{$productMain['packaging_size']}}"
              data-images="{{$mainImages}}">
              <p class="text-primary-black text-[16px] font-default text-center mr-[10px]">Ingredient product </p>
              <img src="{{asset('/images/icons/icon-plus.png')}}" alt="" class="w-[25px] h-[25px]">
            </a>
          </div>
        </div>
      @endif
    </div>

    <div class="product__skincare-swiper-container rounded-[10px] bg-white drop-shadow-md py-[20px] pl-[10px]">
      
      <div class="swiper product__skincare-swiper">
        @if( (new Jenssegers\Agent\Agent)->isDesktop())
          <div class="swiper-wrapper {{$centerSlide}}">
        @else
          @if(count($product) > 3)
            <div class="swiper-wrapper">
          @else
            <div class="swiper-wrapper {{$centerSlide}}">
          @endif
        @endif

          @if(count($product) > 0)
      
            @foreach($product as $item)
              <div class="swiper-slide">
                <a href="javascript:void(0)" class="JS__popup" 
                  data-first="false"
                  data-popup="{{$productName}}" 
                  data-name="{!!strip_tags($item['title'])!!}"
                  data-ingredient="{!!strip_tags($item['ingredients'])!!}"
                  data-packaging="{!!strip_tags($item['packaging_size'])!!}"
                  data-images="{{asset('./content_file_upload/products/'.$item['photo'])}}">

                  <div class="swiper-slide-products__images bg-white transition-all py-[10px] rounded-lg mb-[15px] shadow-lg hover:scale-125">
                    <img src="{{asset('./content_file_upload/products/'.$item['photo'])}}" alt="" class="mx-auto">
                  </div>

                  <p class="swiper-slide__text text-center">{!! html_entity_decode($item['title']) !!}</p>
                </a>
              </div>
            @endforeach
          @else
            @for($i=0; $i<10; $i++)
              <div class="swiper-slide">
                <div class="swiper-slide-products__images py-[10px] rounded-lg {{$bgColor}} mb-[15px]">
                  <img src="{{asset('/images/bottle-1.png')}}" alt="" class="mx-auto">
                </div>

                <p class="swiper-slide__text text-center">
                  PBU Facial Wash for Normal to Dry Skin
                </p>
              </div>
            @endfor
          @endif
        </div>
      </div>

    </div>
  </div>
</div>