<div class="article__top relative pt-[80px] pb-[80px] bg-primary-white
  lg:pt-[100px]">
  <div class="container">
    <p class="text-primary-orange-100 font-botera text-[40px] mb-[20px]">Innovation</p>

    <div class="row justify-center">
      
      @foreach($posts_recent_big as $index => $item)
        <div class="col-md-7">
          <a href="/read/{{$item['slug']}}" class="article__top-main relative block no-underline transition ease-out duration-300 hover:translate-y-[-5px] mb-[20px]
            lg:mb-0">
            <div class="article__top-main-images h-[400px] mb-[20px]">
              <img src="{{asset('./content_file_upload/posts/'.$item['images'])}}" alt="" class="w-full h-full mb-[25px] object-cover rounded-lg
                lg:mb-[20px]">
            </div>
    
            <div class="article__top-main-text">
              <p class="text-primary-black font-default text-[20px] font-bold mb-[10px]
                lg:text-[24px]">{{$item['title_id']}}</p>
      
              <div class="text-primary-black font-default text-[16px]">{!! strip_tags(Str::words($item['content_id'], 23, '')) !!} <b>read more</b></div>
            </div>
          </a>
        </div>
      @endforeach

      <div class="col-md-5">
        <div class="article__top-recent">
          <p class="text-primary-black font-default text-[24px] font-bold mb-[10px]">Recent Article</p>

          
          @foreach($posts_recent as $index => $item)
          <a href="/read/{{$item['slug']}}" class="article__top-recent-group relative block mb-[20px] no-underline transition ease-out duration-300 hover:translate-y-[-5px]">
            <div class="row">
              <div class="col-md-5">
                <div class="article__top-recent-images h-[110px] mb-[10px] lg:mb-0">
                  <img src="{{asset('./content_file_upload/posts/'.$item['images'])}}" alt="" class="w-full h-full object-cover rounded-lg">
                </div>
              </div>
  
              <div class="col-md-7">
                <div class="article__top-recent-text">
                  <p class="text-primary-black font-default text-[16px] font-bold
                    lg:text-[18px]">{{$item['title_id']}}</p>
                </div>
              </div>
            </div>
          </a> 
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>