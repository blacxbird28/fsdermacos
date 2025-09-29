@php
  $mainImages = json_decode($moisturizer_main, true);
@endphp

<x-fs.section-product
  productName="moisturizer"
  baseColor="primary-orange-100"
  bgSectionColor="primary-white"
  sparkle="{{asset('/images/icons/icon-sparkle-1.png')}}"
  sparklePos="left"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="<p>DFA<br class='desktop-only'/> MOISTURIZER<br class='desktop-only'/> SERIES</p>"
  titleSize="small"
  txtDesc="<b>DFA MOISTURIZER</b> <p>Lorem ipsum dolor sit amet consectetur. A turpis et ipsum mattis sociis quisque id.</p>"
  colorTitle="text-primary-orange-100"
  productMain={{$moisturizer_main}}
  productList={{$moisturizer_all}}
  center="true"
>
</x-fs.section-product>

<x-fs.popup-ingredients
  dataPopup="moisturizer"
  baseColor="primary-white"
  mainImages="{{asset('/content_file_upload/products/'.$mainImages['photo'])}}"
  txtTitle="DFA Moisturizer<br/> SPF 50 Beige"
/>