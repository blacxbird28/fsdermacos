@php
  $mainImages = json_decode($antiaging_main, true);
@endphp

<x-fs.section-product
  productName="anti-aging"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="right"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA<br class='desktop-only'/> AGING<br class='desktop-only'/> SERIES</p>"
  titleSize="medium"
  txtDesc="<b>DFA ANTI AGING</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$antiaging_main}}
  productList={{$antiaging_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="anti-aging"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA ANTI AGING<br/> SPF 50 Beige"
/>