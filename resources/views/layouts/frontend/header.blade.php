<div class="header py-3 shadow-sm shadow-gray-600 bg-primary-white fixed w-full h-[62px] z-[12]
  lg:h-auto">  
  <div class="container">
    <div class="row">
      <div class="col-md-5 col-sm-12">
        <div class="row justify-end md:justify-center lg:justify-center">
          <div class="col-md-12 col-11">
            <div class="nav-menu__left relative">
              <ul class="flex space-x-0 justify-center align-items-center
                lg:space-x-8 
                lg:justify-start">
                <li>
                  <a href="https://www.dionfarmaabadi.com" target="_blank">
                    <img src="{{asset('/images/DFA Logo Down Type.png')}}" alt="" class="mx-auto w-[90%] md:w-full lg:w-full">
                  </a>
                </li>
                <li>
                {{-- <a href="/" class="block fixed left-[50%] translate-x-[-50%]
                      lg:relative
                      lg:left-0
                      lg:translate-x-0"><img src="{{asset('/images/logo-fsdermacos.png')}}" alt="">
                  </a>--}}
                  <a href="/" class=" relative left-0 translate-x-0">
                    <img src="{{asset('/images/logo-fsdermacos.png')}}" alt="" class="mx-auto w-[90%] md:w-full lg:w-full">
                  </a>
                </li>
                <li>
                  <a href="https://www.pesonabintangutama.com" target="_blank">
                    <img src="{{asset('/images/Logo PBU Transparan.png')}}" alt="" class="mx-auto w-[90%] md:w-full lg:w-full">
                  </a>
                </li>
                <li class="hidden lg:block">
                  <form action="{{ route('article.search') }}" method="get">
                    <input type="text" name="keyword" class="nav-menu__search px-[10px] py-[5px] rounded-full">
                  </form>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-7">
        <div class="nav-menu__right menu-toggle fixed top-[15px] left-[25px]
          lg:relative
          lg:top-0
          lg:left-0">
          <input type="checkbox" class="menu-toggle__input absolute block cursor-pointer w-[40px] h-[30px] z-2 
          lg:hidden">
          <span></span>
          <span></span>
          <span></span>
          <ul class="block fixed space-x-0 p-1 bg-primary-white w-full h-full top-[63px] justify-end
            lg:relative 
            lg:flex 
            lg:top-0
            lg:space-x-8 ">
            <li class="py-[10px] px-[20px] lg:p-0"><a href="/" class="text-gray-600 no-underline {{ Route::is('home') ? 'font-bold text-orange-300' : '' }} hover:text-orange-300">{{ __("navbar.home") }}</a></li>
            <li class="py-[10px] px-[20px] lg:p-0"><a href="/company" class="text-gray-600 no-underline {{ Route::is('company') ? 'font-bold text-orange-300' : '' }} hover:text-orange-300">{{ __("navbar.company") }}</a></li>
            <li class="py-[10px] px-[20px] lg:p-0"><a href="/product" class="text-gray-600 no-underline {{ Route::is('product') ? 'font-bold text-orange-300' : '' }} hover:text-orange-300">{{ __("navbar.product") }}</a></li>
            <li class="py-[10px] px-[20px] lg:p-0"><a href="/service" class="text-gray-600 no-underline {{ Route::is('service') ? 'font-bold text-orange-300' : '' }} hover:text-orange-300">{{ __("navbar.service") }}</a></li>
            <li class="py-[10px] px-[20px] lg:p-0"><a href="/article" class="text-gray-600 no-underline {{ Route::is('article') ? 'font-bold text-orange-300' : '' }} hover:text-orange-300">{{ __("navbar.article") }}</a></li>
            <li class="py-[10px] px-[20px] lg:p-0"><a href="/contact-us" class="text-gray-600 no-underline {{ Route::is('contact-us') ? 'font-bold text-orange-300' : '' }} hover:text-orange-300">{{ __("navbar.help") }}</a></li>
            <li class="desktop-only">
              <div class="menu-dropdown">
                <a href="javascript:void(0)" class="flex menu-dropdown__icon language no-underline">
                  <p class="text-gray-600 {{ session('locale') == 'en' ? 'text-orange-300' : '' }}">EN</p> <div class="mx-2">|</div> <p class="text-gray-600 {{ session('locale') == 'id' ? 'text-orange-300' : '' }}">ID</p>
                </a>
                <div class="menu-dropdown__list w-[230px]">
                  <p>{{ __("navbar.translate") }}</p>
                  <ul class="flex justify-between">
                    <li><a href="{{ route('locale', 'en') }}" class="text-gray-600 no-underline hover:text-orange-300 {{ session('locale') == 'en' ? 'text-orange-300' : '' }}">English</a></li>
                    <li><a href="{{ route('locale', 'id') }}" class="text-gray-600 no-underline hover:text-orange-300 {{ session('locale') == 'id' ? 'text-orange-300' : '' }}">Indonesia</a></li>
                  </ul>
                </div>
              </div>
            </li>
            <li class="language__mobile-container">
              <div class="language__mobile">
                <p>{{ __("navbar.translate") }}</p>
                <ul>
                  <li><a href="{{ route('locale', 'en') }}" class="text-gray-600 no-underline hover:text-orange-300">English</a></li>
                  <li><a href="{{ route('locale', 'id') }}" class="text-gray-600 no-underline hover:text-orange-300">Indonesia</a></li>
                </ul>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>