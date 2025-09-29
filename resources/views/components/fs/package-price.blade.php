<div class="home__package-price relative h-auto {{$packBg}} rounded-lg pt-3 transition duration-300 overflow-hidden mb-[20px] 
  lg:h-[300px]
  lg:mb-0">
  <div class="flex align-items-center space-x-3 px-[20px] pb-3 
    lg:px-[50px]">
    <img src="{{asset('/images/'.$packIcon)}}" alt="" class="w-[40px] lg:w-[70px]">

    <div class="home__package-price-title">
      <p class="text-white text-[18px] lg:text-[28px]">{{$packTitle}}</p>  
      <p class="text-white text-[30px] font-bold lg:text-[40px]">{{$packPrice}}</p>
    </div>
  </div>

  <div class="bg-primary-grey-100 h-full py-[30px] px-[40px] lg:px-[30px]">

    <div class="home__package-price-content">
      <div class="row justify-between">
        {{$content}}
      </div>
    </div>

    <!-- <div class="home__package-price-btn relative w-[90%] bottom-[30px] left-[50%] translate-x-[-50%] bg-primary-white lg:absolute">
      <div class="row justify-between">
        <div class="col-6">
          <x-fs.package-button 
            btnColor="white"
            btnText="Ask to team"
          />
        </div>
  
        <div class="col-6">
          <x-fs.package-button 
            btnColor="black"
            btnText="Shop now"
          />
        </div>
      </div>
    </div> -->
  </div>

</div>