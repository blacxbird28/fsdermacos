@extends('layouts.app-frontend')

@php 
  $title = $content_detail['title_'.$locale];
@endphp

@section('title', 'FS Dermacos - '.$title)

@section('meta_tag_default')
  <meta name="author" content="FS Dermacos | fsdermacos.co.id" />
  <meta name="publisher" content="https://fsdermacos.co.id" />
  <meta name="keywords" content="{{$content_detail['keyword']}}" />
  <meta name="description" itemprop="description" content="{{ strip_tags($content_detail['desc_id']) }}" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:site" content="@fsdermacos" />
  <meta name="twitter:creator" content="@fsdermacos" />
  <meta name="twitter:url" content="https://fsdermacos.co.id/read/{{$content_detail['id']}}" />
  <meta name="twitter:title" content="{{ $content_detail['title_id'] }} | kpncorp.com" />
  <meta name="twitter:description" content="{{ strip_tags($content_detail['desc_id']) }}" />
  <meta name="twitter:image" content="{{ $content_detail['images'] }}" />
  <meta property="og:title" content="{{ $content_detail['title_id'] }} | fsdermacos.co.id" />
  <meta property="og:description" content="{{ strip_tags($content_detail['desc_id']) }}" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://fsdermacos.co.id/read/{{$content_detail['id']}}" />
  <meta property="og:image" content="{{ $content_detail['images'] }}" />
@stop

@section('content')

  <div class="relative py-[100px]">
    <div class="container">

      {{--<div class="banner news__hero-banner">
        @if(count($banner) > 1)
          <div class="swiper mySwiper">
            <div class="swiper-wrapper">
              @foreach($banner as $index => $item)
                <div class="swiper-slide">
                  <div class="swiper-slide__images">
                    <img src="{{asset('/content_file_upload/banner/'.$item['images'])}}" alt="">
                  </div>
                </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
        @elseif(count($banner) <= 1)
          <img src="{{asset('/content_file_upload/banner/'.$banner[0]['images'])}}" alt="">
        @endif
      </div>--}}
  
      <div class="news__detail">
          <div class="news-title"><a href="/news" class="news-title__back text-[18px] block"></a><p>ARTICLE</p></div>
          
          <div class="news__detail-inner">
            <div class="row">
              <div class="col-md-12">
                <div class="font-bold text-[20px]">
                  <h2 class="text-[26px] font-bold">
                    @if( $content_detail['title_en'] == null)
                      {!! $content_detail['title_id'] !!}
                    @else
                      {!! $content_detail['title_'.$locale] !!}
                    @endif
                  </h2>
                </div>
              </div>
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-auto">
                    <p class="d-flex align-items-center text-[14px]">
                      <img src="{{asset('/images/icons/user-regular.svg')}}" alt="" class="w-[12px] mr-[10px]"> Admin</p>
                  </div>
                  <div class="col-md-auto">
                    <p class="d-flex align-items-center text-[14px]">
                      <img src="{{asset('/images/icons/calendar-days-regular.svg')}}" alt="" class="w-[12px] mr-[10px]"> {{ \Carbon\Carbon::parse($content_detail['created_at'])->format('M d, Y')}}</p>
                  </div>
                </div>
              </div>
              <div class="col-md-2">
                {{--<div class="share-news">
                  <p>Share news</p>
                  {!! $shareButtons !!}
                </div>--}}
                
              </div>
            </div>
            
            <div class="relative w-full py-[20px]">
              <img src="{{asset('/content_file_upload/posts/'.$content_detail['images'])}}" alt="" class="w-full h-full object-cover object-top">
            </div>
    
            <div class="relative w-full font-default">
              @if( $content_detail['content_en'] == null)
                {!! $content_detail['content_id'] !!}
              @else
                {!! $content_detail['content_'.$locale] !!}
              @endif
            </div>
    
            <div style="float:none;clear:both;"></div>
    
          </div>
      </div>
  
      {{--<div class="news__other">
        <div class="news__other-inner">
  
          <div class="container">
            <div class="row">
              @foreach($other_news as $index => $item)
              @php 
                $time   = strtotime($item['publish_date']);
                $month  = date("M",$time);
                $date   = date("d",$time);
              @endphp
              <div class="col-md-4">
                <a href="/read/{{$item['slug']}}" class="card news" style="background: #fff url('/content_file_upload/posts/{{$item['images']}}') center/cover no-repeat;">
    
                  <div class="card__text">
                    <div class="card__text-date">
                      <p class="card__text-date-month">{{$month}}</p>
                      <p class="card__text-date-number">{{$date}}</p>
                    </div>
                    
                    <div class="card__text-detail">
                      <div class="card__text-title"><p>{{$item['title_'.$locale]}}</p></div>
                      <p class="card__text-desc">{!! strip_tags(Str::limit($item['content_'.$locale], 50)) !!}</p>
                    </div>
                  </div>
                </a>
              </div>
              @endforeach
            </div>
          </div>
          
          <div class="news__other-view-more">
            <div class="row justify-content-center">
              <div class="col-md-4">
                <a href="/news" class="btn red">Selengkapnya</a>
              </div>
            </div>
          </div>
        </div>
      </div>--}}
    </div>
  </div>

@endsection

@section('customscript')

@endsection