@php
  $mainImages = json_decode($whitening_main, true);
@endphp

<x-fs.section-product
  productName="whitening"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="left"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA<br class='desktop-only'/> WHITENING<br class='desktop-only'/> SERIES"
  titleSize="medium"
  txtDesc="<b>DFA WHITENING</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$whitening_main}}
  productList={{$whitening_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="whitening"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA WHITENING<br/> SPF 50 Beige"
/>