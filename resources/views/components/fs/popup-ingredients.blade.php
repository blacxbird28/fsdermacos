@props(['dataPopup', 'baseColor', 'mainImages', 'txtTitle'])

<div class="popup popup__{{$dataPopup}}">
  <div class="popup__content bg-{{$baseColor}}">
    <a href="javascript:void(0)" class="popup__close JS__popup-close absolute top-[10px] right-[10px]
      lg:top-[30px] 
      lg:right-[30px]">
      <img src="{{asset('/images/icons/icon-close.png')}}" alt="">
    </a>

    <div class="row">
      <div class="col-md-5">
        <div class="row justify-center align-items-center h-full">
          <div class="col-md-7">
            <img src="" alt="" class="popup__images w-[40%] mx-auto mb-[20px] lg:mx-0 lg:mb-0 lg:w-auto">
          </div>
        </div>
      </div>

      <div class="col-md-7">
        <div class="popup__{{$dataPopup}}-title popup__title text-center text-primary-orange-100 text-[20px] mb-[12px] pb-[12px] border-b-[1px] border-b-primary-black font-botera
          lg:text-[40px] leading-[1] lg:text-left"></div>

        <div class="popup__{{$dataPopup}}}-lists popup__lists">
          <div class="popup__ingredient-lists text-[16px] px-[30px] my-[20px] lg:px-[50px]"></div>
          <div class="popup__packaging py-[10px] font-bold text-[20px] px-[30px] mb-[50px] border-y-2"></div>
        </div>

        {{--<x-fs.package-button 
          btnColor="black"
          btnText="Add to bucket"
        />--}}
      </div>
    </div>
  </div>
</div>