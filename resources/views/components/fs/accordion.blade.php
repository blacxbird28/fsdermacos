@props(['titleAccordion', 'contentAccordion', 'number'])

<div class="relative mb-3">
  <button
    class="relative w-full text-[18px] font-bold text-left transition-all ease-in cursor-pointer bg-primary-white text-primary-black rounded-lg group border-solid border-primary-orange-400
    lg:text-[20px]"
    data-collapse-target="collapse-{{$number}}"
  >
    <span class="block w-full p-[18px] border-t border-r border-l border-b border-solid border-primary-orange-400 rounded-lg overflow-hidden
      group-open:rounded-bl-none 
      group-open:rounded-br-none 
      group-open:font-normal
      group-open:border-b-0">{{$titleAccordion}}</span>

    <div class="accordion__icons absolute top-[10px] right-[10px]">
      <img src="{{asset('/images/icons/icon-plus-faq.png')}}" alt="" class="relative w-[20px] top-[11px] group-open:opacity-0 
        lg:top-0
        lg:w-full">
      <img src="{{asset('/images/icons/icon-minus-faq.png')}}" alt="" class="absolute w-[20px] top-[11px] opacity-[0] group-open:opacity-100 
        lg:top-0
        lg:w-full">
    </div>


    <div
      data-collapse="collapse-{{$number}}"
      class="accordion__content h-0 overflow-hidden transition-all duration-300 ease-in-out border-r border-l border-solid border-primary-orange-400 rounded-bl-lg rounded-br-lg overflow-hidden
      group-open:border-b-[1px]"
    >
      <div class="pt-0 p-[18px] text-[20px] text-primary-black">
        {!! html_entity_decode($contentAccordion) !!}
      </div>
    </div>
  </button>
</div>