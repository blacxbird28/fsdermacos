@props(['images', 'text', 'number'])

<div class="col-md-3">
  <div class="home__flow-group flex flex-col justify-center align-items-center pb-[30px]
    md:block
    md:pb-[20px]">
    <img src="{{$images}}" alt="" class="pb-3">
    <div class="home__flow-text flex space-x-2">
      <p class="w-[30px] h-[30px] p-1 bg-primary-green-300 text-white text-center rounded-full">{{$number}}</p>
      <p class="w-[85%] text-black text-[16px] font-bold
        lg:text-[18px]
        lg:w-[75%]">{!!$text!!}</p>
    </div>
  </div>
</div>