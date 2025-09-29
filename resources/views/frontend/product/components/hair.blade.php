@php
  $mainImages = json_decode($hair_main, true);
@endphp

<div id="haircare">
  <x-fs.section-product
    productName="hair"
    baseColor="primary-orange-100"
    bgSectionColor="primary-white"
    sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
    sparklePos="right"
    mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
    txtTitle="<p>DFA HAIR<br class='desktop-only'/> SERIES</p>"
    titleSize="default"
    txtDesc="<b>DFA HAIR</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
    colorTitle="text-primary-orange-100"
    productMain={{$hair_main}}
    productList={{$hair_all}}
    center="true"
  >
  </x-fs.section-product>
  
  <x-fs.popup-ingredients
    dataPopup="hair"
    baseColor="primary-white"
    mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
    txtTitle="DFA HAIR<br/> SPF 50 Beige"
  />
</div>