@php
  $mainImages = json_decode($cleaner_main, true);
@endphp

<x-fs.section-product
  productName="cleaner"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="right"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA<br class='desktop-only'/> CLEANSER<br class='desktop-only'/> SERIES</p>"
  titleSize="default"
  txtDesc="<b>DFA CLEANSER</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$cleaner_main}}
  productList={{$cleaner_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="cleaner"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA<br /> CLEANSER"
/>