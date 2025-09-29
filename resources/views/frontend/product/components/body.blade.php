@php
  $mainImages = json_decode($body_main, true);
@endphp

<x-fs.section-product
  productName="body"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="right"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA BODY<br class='desktop-only'/> SERIES</p>"
  titleSize="default"
  txtDesc="<b>DFA BODY</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$body_main}}
  productList={{$body_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="body"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA BODY<br/> SPF 50 Beige"
/>