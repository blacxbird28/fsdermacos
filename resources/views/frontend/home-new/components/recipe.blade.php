<div class="home__recipe relative pb-[25px] pt-0 lg:pt-[50px]" id="technology">
  <div class="container">
    <div class="row justify-center align-items-center">
      <div class="col-lg-10">
        <div class="home__recipe-text relative py-[20px] border-b-2 md:p-0">
          <div class="row justify-center align-items-center">
            <div class="col-md-12">
              <p class="home__recipe-title text-primary-orange-100 text-[30px] text-center font-botera pb-[20px]
                lg:text-[80px]">
                {{ __("home.recipe_title") }}
              </p>
            </div>

            <div class="col-md-12">
              <div class="mb-[30px] rounded-lg overflow-hidden">
                <img src="{{asset('/images/banner/banner-lab.jpg')}}" alt="" class="w-full mx-auto">
              </div>
            </div>
          </div>
        
          <div class="row justify-center align-items-center">
            <div class="col-md-8">
              <p class="home__recipe-desc text-primary-grey-300 text-[14px] text-left font-default pb-4 pl-0 border-r-2
                lg:pl-4
                lg:pb-5
                lg:text-start 
                lg:text-[16px]">
                {!! __("home.recipe_desc") !!}
              </p>
            </div>
            
            <div class="col-md-4">
              <a href="#" class="block home__recipe-link text-primary-grey-300 text-[14px] text-center font-default font-bold underline
                lg:text-start
                lg:text-[16px]">{{ __("home.recipe_discover") }}</a>
            </div>
          </div>
        </div>
  
      </div>
      
    </div>
  </div>
</div>