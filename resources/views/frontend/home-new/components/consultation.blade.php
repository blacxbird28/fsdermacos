<div class="home__consultation relative py-[25px] lg:py-[80px]" id="consultation">
  <div class="container">
    <div class="row justify-center">
      <div class="col-md-7 col-sm-12 col-lg-8 col-xl-7">
        <div class="home__consultation-box relative flex align-items-center space-x-3 bg-primary-orange-100 p-2 rounded-lg flex-col lg:flex-row">
          <img src="{{asset('/images/consult.png')}}" alt="">

          <div>
            <p class="text-primary-white text-[30px] font-bold leading-normal text-center
              lg:text-left
              lg:leading-[50px]
              lg:text-[42px]">
              {!! __("home.consult_title") !!}</p>  
            <p class="text-primary-white text-[16px] mb-[20px]">{!! __("home.consult_desc") !!}</p>
            <x-fs.package-button 
              btnColor="black"
              btnText="Click here"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</div>