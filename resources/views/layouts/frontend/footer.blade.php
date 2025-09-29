<div class="footer relative py-[50px]">
  <div class="container">
    <div class="row justify-between">
      <div class="col-lg-3">
        <div class="footer__container flex justify-between lg:justify-around lg:block">
          <div class="footer__group w-[150px] pb-3">
            <p class="footer__title font-bold">Company</p>
            <ul>
              <li><a href="/company#about-us" class="text-gray-600 no-underline">About Us</a></li>
              <li><a href="/company#vision-mission" class="text-gray-600 no-underline">Vision &amp; Mission</a></li>
              <li><a href="/company#history" class="text-gray-600 no-underline">Company History</a></li>
              <li><a href="/company#certificated" class="text-gray-600 no-underline">Certificated</a></li>
              <li><a href="/company#contact" class="text-gray-600 no-underline">Contact &amp; Maps</a></li>
            </ul>
          </div>
  
          <div class="footer__group w-[150px] pb-3">
            <p class="footer__title font-bold">Product</p>
            <ul>
              <li><a href="/product#skincare" class="text-gray-600 no-underline">Skincare</a></li>
              <li><a href="/product#bodycare" class="text-gray-600 no-underline">Bodycare</a></li>
              <li><a href="/product#haircare" class="text-gray-600 no-underline">Haircare</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="footer__container flex justify-between lg:justify-around lg:block">
          <div class="footer__group w-[150px] pb-3">
            <p class="footer__title font-bold">Service</p>
            <ul>
              <li><a href="/#technology" class="text-gray-600 no-underline">Teknology Maklon</a></li>
              <li><a href="/#package" class="text-gray-600 no-underline">Package</a></li>
              <li><a href="/#consultation" class="text-gray-600 no-underline">Consultation</a></li>
            </ul>
          </div>

          <div class="footer__group w-[150px] pb-3">
            <p class="footer__title font-bold">Help</p>
            <ul>
              <li><a href="/article" class="text-gray-600 no-underline">Forum</a></li>
              <li><a href="/article" class="text-gray-600 no-underline">Blog</a></li>
              <li><a href="/contact-us#faq" class="text-gray-600 no-underline">FAQ</a></li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-5">
        <div class="footer__container flex flex-col align-items-center justify-around lg:block">
          <div class="footer__group">
            <div class="row align-items-center mb-3">
              <div class="col"><img src="{{asset('/images/logo/halal.png')}}" alt=""></div>
              <div class="col"><img src="{{asset('/images/logo/iso-1.png')}}" alt=""></div>
              <div class="col"><img src="{{asset('/images/logo/iso-2.png')}}" alt=""></div>
              <div class="col"><img src="{{asset('/images/logo/pom.png')}}" alt=""></div>
              <div class="col"><img src="{{asset('/images/logo/sertifikat.png')}}" alt=""></div>
            </div>

            <div class="footer__sosmed px-4">
              <div class="row justify-center md:justify-start">
                @if($contactUs['status_facebook'] == 1)
                  <div class="col-auto"><a href="{{$contactUs['facebook']}}"><img src="{{asset('/images/icons/Facebook.svg')}}" alt=""></a></div>
                @endif
                @if($contactUs['status_instagram'] == 1)
                <div class="col-auto"><a href="{{$contactUs['instagram']}}"><img src="{{asset('/images/icons/Instagram.svg')}}" alt=""></a></div>
                @endif
                @if($contactUs['status_youtube'] == 1)
                <div class="col-auto"><a href="{{$contactUs['youtube']}}"><img src="{{asset('/images/icons/YouTube.svg')}}" alt=""></a></div>
                @endif
                @if($contactUs['status_tiktok'] == 1)
                <div class="col-auto"><a href="{{$contactUs['tiktok']}}"><img src="{{asset('/images/icons/TikTok.svg')}}" alt=""></a></div>
                @endif
                @if($contactUs['status_linkedin'] == 1)
                <div class="col-auto"><a href="{{$contactUs['linkedin']}}"><img src="{{asset('/images/icons/Linkedin.svg')}}" alt=""></a></div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>