{{ csrf_field() }}
<div class="row">
  <div class="col-md-12">

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="product-category">Category</label>
    
        <select class="form-control" name="category" id="product-category">
          @foreach($category as $items)
            <option value="{{ $items }}">{{ $items }} </option>
          @endforeach  
        </select>  
      </div>
    </div>

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="product-title">Title</label>
        <input class="form-control" id="product-title" type="text" name="title" value="">
        
        @error('title')
          <div class="alert alert-danger error">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="product-description-id">Description ID</label>
    
        <textarea class="form-control" id="product-description-id" name="description_id" rows="3"></textarea>
        
        @error('description_id')
          <div class="alert alert-danger error">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="product-description-en">Description EN</label>
    
        <textarea class="form-control" id="product-description-en" name="description_en" rows="3"></textarea>
        
        @error('description_en')
          <div class="alert alert-danger error">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="product-photo">Photo</label>
        <input class="form-control" id="product-photo" type="file" name="photo">
    
        @error('photo')
          <div class="alert alert-danger error">{{ $message }}</div>
        @enderror
      </div>
    </div>
    
    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <div class="form-group">
            <label class="form-label" for="product-status">Status</label>
        
            <select class="form-control" name="product-status" id="status">
              @php $st = Array(1,0); @endphp
              @foreach($st as $stat)
                <option value="{{ $stat }}">{{ $stat == 1 ? 'Show' : 'Hide' }} </option>
              @endforeach  
            </select>  
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3">
          <div class="form-group">
            <label class="form-label" for="product-is-highlight">Set As Main Product</label>
            
            <select class="form-control" name="product-is-highlight" id="is_highlight">
              @php $st = Array(0, 1); @endphp
              @foreach($st as $stat)
                <option value="{{ $stat }}">{{ $stat == 1 ? 'Yes' : 'No' }} </option>
              @endforeach  
            </select>  
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
