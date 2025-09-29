{{ csrf_field() }}
<div class="row">
  <div class="col-md-12">

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="category">Category</label>
    
        <select class="form-control" name="category" id="category">
          @foreach($category as $items)
            {{--<option value="{{ $items }}">{{ $items }} </option>--}}
            <option value="{{ $items }}"  @if($products_info['category'] == $items) selected @endif>{{ $items }} </option>
          @endforeach  
        </select>  
      </div>
    </div>

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" id="title" type="text" name="title" value="{{$products_info['title']}}">
        
        @error('title')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="description_id">Description ID</label>
    
        <textarea class="form-control" id="description_id" name="description_id" rows="3">{{$products_info['description_id']}}</textarea>
        
        @error('description_id')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="description_en">Description EN</label>
    
        <textarea class="form-control" id="description_en" name="description_en" rows="3">{{$products_info['description_en']}}</textarea>
        
        @error('description_en')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="ingredients">Ingredients</label>
    
        <textarea class="form-control" id="ingredients" name="ingredients" rows="3">{{$products_info['ingredients']}}</textarea>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <div class="form-group">
            <label class="form-label" for="packaging_size">Packaging Size</label>
        
            <input class="form-control" id="packaging_size" type="text" name="packaging_size" value="{{$products_info['packaging_size']}}">
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3">
          <div class="form-group">
            <label class="form-label" for="photo">Photo</label>
            <input class="form-control" id="photo" type="file" name="photo">
        
            @error('photo')
              <br />
              <div class="alert alert-danger error text-white">{{ $message }}</div>
            @enderror
          </div>
        </div>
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
                {{--<option value="{{ $stat }}" @if($jobs_content['status'] == $stat) selected @endif>{{ $stat == 1 ? 'Show' : 'Hide' }} </option>--}}
        
                <option value="{{ $stat }}" @if($products_info['status'] == $stat) selected @endif>{{ $stat == 1 ? 'Show' : 'Hide' }} </option>
              @endforeach  
            </select>  
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3">
          <div class="form-group">
            <label class="form-label" for="is_highlight">Set As Main Product</label>
            
            <select class="form-control" name="is_highlight" id="is_highlight">
              @php $st = Array(0, 1); @endphp
              @foreach($st as $stat)
                <option value="{{ $stat }}" @if($products_info['is_highlight'] == $stat) selected @endif>{{ $stat == 1 ? 'Yes' : 'No' }} </option>
              @endforeach  
            </select>  
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
