<div class="home__package-group {{$packBg}} rounded-lg p-3 transition duration-300 mb-[20px]
            lg:mb-0
            hover:bg-slate-300 
            hover:translate-y-[-5px] 
            hover:shadow-lg">
  
  <img src="{{asset('/images/products/'.$packImage)}}" alt="" class="mx-auto mt-[30px] mb-[30px]">

  <div class="home__package-text bg-white py-3 px-4 rounded-lg">
    <div class="pb-3 flex justify-center align-items-center space-x-3">

      <img src="{{asset('/images/'.$packIcon)}}" alt="">

      <p class="text-primary-grey-300 text-[28px] font-bold leading-[32px]">{{$packTitle}}</p>
    </div>
    
    {{$packList}}
  </div>
</div>