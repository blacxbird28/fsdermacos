@php
  $mainImages = json_decode($skincare_main, true);
@endphp

<div id="skincare" class="pt-[63px] lg:pt-0">
  <x-fs.section-product
    productName="skincare"
    baseColor="primary-orange-100"
    bgSectionColor="primary-white"
    sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
    sparklePos="right"
    mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
    txtTitle="PBU<br class='desktop-only'/> SKINCARE<br class='desktop-only'/> SERIES"
    titleSize="default"
    txtDesc="<b>PBU Facial Wash for Acne</b><br /> <p>PBU Skincare fokus memproduksi skincare dengan bahan berkualitas dan teruji</p>"
    colorTitle="text-primary-orange-100"
    productMain={{$skincare_main}}
    productList={{$skincare_all}}
    center="false"
  >
  </x-fs.section-product>
  
  <x-fs.popup-ingredients
    dataPopup="skincare"
    baseColor="primary-white"
    mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
    txtTitle="PBU Facial Wash for Acne<br/> SPF 50 Beige"
  />
</div>