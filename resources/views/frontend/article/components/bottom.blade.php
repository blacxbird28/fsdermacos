<div class="article__bottom relative py-[80px] bg-primary-orange-100/20">
  <div class="container">
    <div class="row">
    @foreach($posts_latest as $index => $item)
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
                <p class="text-primary-black font-default text-[14px] font-bold mb-[20px] lg:mb-[7px]">{{$item['title_id']}}</p>
    
                <div class="relative bottom-0 text-primary-orange-300 font-default text-[14px] lg:absolute lg:bottom-[10px]">{!! strip_tags(Str::words($item['content_id'], 9, ' ')) !!}<b>read more</b></div>
              </div>
            </div>
          </div>
        </a>
      </div>
    @endforeach
    </div>
    
    <div class="row">
      <div class="col-12">

        {{ $posts_latest->links() }}

      </div>
    </div>
  </div>
</div>