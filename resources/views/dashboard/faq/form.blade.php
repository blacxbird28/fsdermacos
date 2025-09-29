{{ csrf_field() }}
<div class="row">
  <div class="col-md-12">

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="question_id">Question ID</label>
        <input class="form-control" id="question_id" type="text" name="question_id" value="{{$faq_info['question_id']}}">
        
        @error('question_id')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="question_en">Question EN</label>
        <input class="form-control" id="question_en" type="text" name="question_en" value="{{$faq_info['question_en']}}">
      </div>
    </div>

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="answer_id">Answer ID</label>
    
        <textarea class="form-control" id="answer_id" name="answer_id" rows="3">{{$faq_info['answer_id']}}</textarea>
        
        @error('answer_id')
          <br /
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="answer_en">Answer EN</label>
    
        <textarea class="form-control" id="answer_en" name="answer_en" rows="3">{{$faq_info['answer_en']}}</textarea>
      </div>
    </div>
    
    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <div class="form-group">
            <label class="form-label" for="status">Status</label>
        
            <select class="form-control" name="status" id="status">
              @php $st = Array(1,0); @endphp
              @foreach($st as $stat)
                <option value="{{ $stat }}" @if($faq_info['status'] == $stat) selected @endif>{{ $stat == 1 ? 'Show' : 'Hide' }} </option>
              @endforeach  
            </select>  
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
