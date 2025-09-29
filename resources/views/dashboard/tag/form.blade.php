{{ csrf_field() }}
<div class="row">
  <div class="col-md-12">

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" type="text" name="name" value="{{$tag_info['name']}}">
        
        @error('name')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
  </div>
</div>
