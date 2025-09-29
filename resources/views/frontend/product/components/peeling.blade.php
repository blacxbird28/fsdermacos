@php
  $mainImages = json_decode($peeling_main, true);
@endphp

<x-fs.section-product
  productName="peeling"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="left"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA<br class='desktop-only'/> PEELING<br class='desktop-only'/> SERIES</p>"
  titleSize="default"
  txtDesc="<b>DFA PEELING</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$peeling_main}}
  productList={{$peeling_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="peeling"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA PEELING<br/> SPF 50 Beige"
/>