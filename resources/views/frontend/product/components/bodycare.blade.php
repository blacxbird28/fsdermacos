@php
  $mainImages = json_decode($bodycare_main, true);
@endphp

<div id="bodycare">
  <x-fs.section-product
    productName="bodycare"
    baseColor="primary-orange-75"
    bgSectionColor="primary-white"
    sparkle="{{asset('/images/icons/icon-sparkle-2.png')}}"
    sparklePos="left"
    mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
    txtTitle="PBU<br class='desktop-only'/> BODYCARE<br class='desktop-only'/> SERIES"
    titleSize="medium"
    txtDesc="<b>PBU BODYCARE</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
    colorTitle="text-primary-orange-75"
    productMain={{$bodycare_main}}
    productList={{$bodycare_all}}
    center="true"
  >
  </x-fs.section-product>
  
  <x-fs.popup-ingredients
    dataPopup="bodycare"
    baseColor="primary-white"
    mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
    txtTitle="PBU BODYCARE<br/> SPF 50 Beige"
  />
</div>