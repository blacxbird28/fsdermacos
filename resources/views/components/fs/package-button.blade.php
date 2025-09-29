@props(['btnColor' => 'white', 'btnText'])

@php
  $defaultClass       = 'relative block w-full text-[16px] text-center font-bold p-1 rounded-full no-underline border-[1px] border-black transition duration-300 lg:text-[20px]';

  switch ($btnColor) {
    case 'white':
      $alignmentClass = 'bg-primary-white text-primary-black';
      $hoverClass     = 'hover:bg-primary-black hover:text-primary-white';
      break;
    case 'black':
      $alignmentClass = 'bg-primary-black text-primary-white';
      $hoverClass     = 'hover:bg-primary-white hover:text-primary-black';
      break;
    default:
      $alignmentClass = 'bg-primary-white text-primary-black';
      break;
  }
@endphp

<a href="#" class="{{$defaultClass}} {{$alignmentClass}} {{$hoverClass}}">{{$btnText}}</a>