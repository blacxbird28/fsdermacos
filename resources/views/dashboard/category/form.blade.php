{{ csrf_field() }}
<div class="row">
  <div class="col-md-12">

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" type="text" name="name" value="{{$category_info['name']}}">
        
        @error('name')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="slug">Slug</label>
        <input class="form-control" id="slug" type="text" name="slug" value="{{$category_info['slug']}}">
        
        @error('slug')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="mb-3">
      <div class="form-group">
        <label class="form-label" for="description">Description</label>
        <input class="form-control" id="description" type="text" name="description" value="{{$category_info['description']}}">
        
        @error('description')
          <br />
          <div class="alert alert-danger error text-white">{{ $message }}</div>
        @enderror
      </div>
    </div>
  </div>
</div>
