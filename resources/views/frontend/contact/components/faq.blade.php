<div class="contact__faq relative py-[60px] bg-primary-orange-100/20" id="faq">
  <div class="container">
    <div class="contact__faq-group">

      @foreach($faq_list as $index => $item)
        <x-fs.accordion 
          titleAccordion="{{$item['question_id']}}" 
          contentAccordion="{{$item['answer_id']}}"
          number="{{$index}}"
        />
      @endforeach

    </div>
  </div>
</div>