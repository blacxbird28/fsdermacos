<div class="home__package relative py-[25px] lg:py-[50px]" id="package">
  <div class="container">   
    <h2 class="home__package-title text-primary-orange-100 text-[40px] text-center font-botera pb-5 
      md:text-[45px] 
      lg:text-[50px] 
      lg:pb-3">{!! __("home.package_title") !!}</h2>

    <div class="home__package-items pb-4">
      <div class="row">
        <div class="col-lg-3">
          <x-fs.package-box 
            packBg="bg-primary-grey-100"
            packImage="Acne Package.png"
            packIcon="icon-package-1.png"
          >
          <x-slot name="packTitle">{!! __("home.package_title_1") !!}</x-slot>
            
            <x-slot name="packList">
              <ul class="list-disc text-primary-grey-300 text-[18px] pl-[20px]">
                <li><p>Face cleaner</p></li>
                <li><p>Toner essence</p></li>
                <li><p>Acne essence</p></li>
                <li><p>Acne cream</p></li>
              </ul>
            </x-slot>
          </x-fs.package-box>
        </div>
  
        <div class="col-lg-3">
          <x-fs.package-box 
            packBg="bg-primary-grey-100"
            packImage="Mosturizer Package.png"
            packIcon="icon-package-2.png"
          >
  
            <x-slot name="packTitle">{!! __("home.package_title_2") !!}</x-slot>
            
            <x-slot name="packList">
              <ul class="list-disc text-primary-grey-300 text-[18px] pl-[20px]">
                <li><p>Face cleaner</p></li>
                <li><p>Toner essence</p></li>
                <li><p>Skin barrier essence</p></li>
                <li><p>Skin barrier cream</p></li>
              </ul>
            </x-slot>
          </x-fs.package-box>
        </div>
  
        <div class="col-lg-3">
          <x-fs.package-box 
            packBg="bg-primary-grey-100"
            packImage="Glowing Package.png"
            packIcon="icon-package-3.png"
          >
  
            <x-slot name="packTitle">{!! __("home.package_title_3") !!}</x-slot>
            
            <x-slot name="packList">
              <ul class="list-disc text-primary-grey-300 text-[18px] pl-[20px]">
                <li><p>Face cleaner</p></li>
                <li><p>Toner essence</p></li>
                <li><p>Skin barrier essence</p></li>
                <li><p>Glow serum</p></li>
              </ul>
            </x-slot>
          </x-fs.package-box>
        </div>
  
        <div class="col-lg-3">
          <x-fs.package-box 
            packBg="bg-primary-grey-100"
            packImage="Renewal Package.png"
            packIcon="icon-package-4.png"
          >
  
            <x-slot name="packTitle">{!! __("home.package_title_4") !!}</x-slot>
            
            <x-slot name="packList">
              <ul class="list-disc text-primary-grey-300 text-[18px] pl-[20px]">
                <li><p>Face cleaner</p></li>
                <li><p>Toner essence</p></li>
                <li><p>Skin barrier essence</p></li>
                <li><p>Renewal serum</p></li>
              </ul>
            </x-slot>
          </x-fs.package-box>
        </div>
      </div>
    </div>

    <div class="home__package-price">
      <div class="row">
        <div class="col-lg-6">
          <x-fs.package-price 
            packBg="bg-primary-orange-100"
            packTitle='{!! __("home.package_title_5") !!}'
            packPrice="IDR 6,5 MIO"
            packIcon="icon-package-5.png"
          >
            <x-slot name="content">
              <div class="col-md-5">
                <ul>
                  <li class="icon-package-price"><p>4 SKU / 200 pcs</p></li>
                  <li class="icon-package-price"><p>Free designs</p></li>
                  <li class="icon-package-price"><p>Free labels</p></li>
                </ul>
              </div>
                
              <div class="col-md-6">
                <ul>
                  <li class="icon-package-price"><p>Free halal certificate</p></li>
                  <li class="icon-package-price"><p>Free microbiological test</p></li>
                  </li>
                </ul>
              </div>
            </x-slot>
          </x-fs.package-price>
        </div>

        
        <div class="col-lg-6">
          <x-fs.package-price 
            packBg="bg-primary-orange-100"
            packTitle='{!! __("home.package_title_6") !!}'
            packPrice="IDR 11 MIO"
            packIcon="icon-package-6.png"
          >
            <x-slot name="content">
              <div class="col-md-5">
                <ul>
                  <li class="icon-package-price"><p>4 SKU / 200 pcs</p></li>
                  <li class="icon-package-price"><p>Free designs</p></li>
                  <li class="icon-package-price"><p>Free labels</p></li>
                  <li class="icon-package-price"><p>Free halal certificate</p></li>
                </ul>
              </div>
                
              <div class="col-md-6">
                <ul>
                  <li class="icon-package-price"><p>Free microbiological test</p></li>
                  <li class="icon-package-price"><p>Free photo product</p></li>
                  <li class="icon-package-price"><p>Free BPOM notifications (3 packages)</p></li>
                </ul>
              </div>
            </x-slot>
          </x-fs.package-price>
        </div>
      </div>
    </div>
  </div>
</div>