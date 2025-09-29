@php
  $mainImages = json_decode($sunscreen_main, true);
@endphp

<x-fs.section-product
  productName="sun-screen"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="left"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA<br class='desktop-only'/> SUNSCREEN<br class='desktop-only'/> SERIES</p>"
  titleSize="medium"
  txtDesc="<b>DFA SUNSCREEN</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$sunscreen_main}}
  productList={{$sunscreen_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="sun-screen"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA SUNSCREEN<br/> SPF 50 Beige"
/>