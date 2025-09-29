@php
  $mainImages = json_decode($acne_main, true);
@endphp

<x-fs.section-product
  productName="acne"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="right"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA<br class='desktop-only'/> ACNE<br class='desktop-only'/> SERIES</p>"
  titleSize="default"
  txtDesc="<b>DFA ACNE</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$acne_main}}
  productList={{$acne_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="acne"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA ACNE<br/> SPF 50 Beige"
/>