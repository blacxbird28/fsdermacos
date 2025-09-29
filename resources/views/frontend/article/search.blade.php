@extends('layouts.app-frontend')

@section('content')
  <div class="article__bottom relative pt-[140px] pb-[80px] bg-primary-orange-100/20">
    <div class="container">
      <div class="row">
      @if(count($search_post)> 0)
      
        <h2 class="font-bold text-[20px] mb-[20px] lg:text-[40px]">Here are the results</h2>

        @foreach($search_post as $index => $item)
          <div class="col-md-4">
            <a href="/read/{{$item['slug']}}" class="article__botton-group relative block bg-primary-white rounded-lg no-underline transition ease-out duration-300 hover:translate-y-[-5px] overflow-hidden mb-[20px]">
              <div class="article__botton-images w-full h-[200px]">
                <img src="{{asset('./content_file_upload/posts/'.$item['images'])}}" alt="" class="w-full h-full object-cover">
              </div>

              <div class="article__botton-text py-[10px] pl-[20px] pr-[10px] min-h-[135px]">
                <div class="flex">
                  <div class="article__bottom-date pr-[20px]">
                    @php
                      $time   = strtotime($item['publish_date']);
                      $month  = date("M",$time);
                      $date   = date("d",$time);
                    @endphp 
                    <p class="text-primary-black font-default text-[16px]">{{$month}}</p>
          
                    <p class="text-primary-black font-default text-[24px] font-bold">{{$date}}</p>
                  </div>

                  <div class="article__bottom-content">
                    <p class="text-primary-black font-default text-[15px] font-bold mb-[7px]">{{$item['title_id']}}</p>
        
                    <div class="text-primary-black font-default text-[14px]">{!! strip_tags(Str::words($item['content_id'], 9, ' ')) !!}<b>read more</b></div>
                  </div>
                </div>
              </div>
            </a>
          </div>
        @endforeach
      @else 
        <h2 class="font-bold text-[20px] lg:text-[40px]">Oops! No Results Found</h2>
        <p class="text-[16px] lg:text-[20px]">We couldn't find any results matching your search. Please try adjusting your filters or search terms.  </p>
      @endif
      </div>
      
      <div class="row">
        <div class="col-12">

          {{ $search_post->links() }}

        </div>
      </div>
    </div>
  </div>
@endsection