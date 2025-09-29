{{ csrf_field() }}
<div class="row">
  <div class="col-md-12">

    <div class="mb-3">
      <label class="form-label" for="title_id">Title ID</label>
      <input class="form-control" id="title_id" type="text" name="title_id" value="{{$posts_info['title_id']}}">
      
      @error('title_id')
        <br />
        <div class="alert alert-danger error text-white">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label class="form-label" for="title_en">Title EN</label>
      <input class="form-control" id="title_en" type="text" name="title_en" value="{{$posts_info['title_en']}}">
    </div>

    <div class="mb-3">
      <label class="form-label" for="slug">Slug</label>
      <input class="form-control" id="slug" type="text" name="slug" value="{{$posts_info['slug']}}">
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="short_desc_id">Short Description ID</label>
          <input class="form-control" id="short_desc_id" type="text" name="short_desc_id" value="{{$posts_info['short_desc_id']}}">
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="short_desc_en">Short Description EN</label>
          <input class="form-control" id="short_desc_en" type="text" name="short_desc_en" value="{{$posts_info['short_desc_en']}}">
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="desc_id">Description ID</label>
          <input class="form-control" id="desc_id" type="text" name="desc_id" value="{{$posts_info['desc_id']}}">
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="desc_en">Description EN</label>
          <input class="form-control" id="desc_en" type="text" name="desc_en" value="{{$posts_info['desc_en']}}">
        </div>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label" for="myeditorinstance">Content ID</label>
      <textarea class="form-control" id="myeditorinstance" name="content_id" rows="3">{{$posts_info['content_id']}}</textarea>
      
      @error('content_id')
        <br />
        <div class="alert alert-danger erro text-whiter">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label class="form-label" for="myeditorinstance">Content EN</label>
      <textarea class="form-control" id="myeditorinstance" name="content_en" rows="3">{{$posts_info['content_en']}}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label" for="keyword">Keyword </label>
      <input class="form-control" id="keyword" type="text" name="keyword" value="{{$posts_info['keyword']}}">
    </div>

    <div class="mb-3">
      <div class="row">
        <div class="col-md-6">
          <label class="form-label" for="id_category">Category</label>
          <select id="id_category" name="id_category" class="form-select">
            @foreach($category as $item)
              <option value="{{ $item['id'] }}" @if($selectedCategory ==  $item['id']) selected  @endif>{{ $item['name'] }} </option>
            @endforeach  
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label" for="tag">Tag</label>
          <select id="tag" name="tag[]" class="form-select select2" multiple>
            @foreach($tag as $item)
              <option value="{{ $item['name'] }}"
              >{{ $item['name'] }} </option>
            @endforeach  
          </select>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="images">Images</label>
          <input class="form-control" id="images" type="file" name="images">
          
          @error('images')
            <br />
            <div class="alert alert-danger erro text-whiter">{{ $message }}</div>
          @enderror
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="alt_images">Alt Images</label>
          <input class="form-control" id="alt_images" type="text" name="alt_images" value="{{$posts_info['alt_images']}}">
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <div class="mb-3">
            <label class="form-label" for="page_id">Publish Date</label>

            <input class="form-control datepicker" id="publish_date" type="text" name="publish_date" value="{{ $posts_info['publish_date'] }}">
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label" for="page_id">Status</label>

          <select class="form-control" name="status" id="status">
            @php $st = Array(1,0); @endphp
            @foreach($st as $stat)
              <option value="{{ $stat }}" @if($posts_info['status'] == $stat) selected  @endif>{{ $stat == 1 ? 'Publish' : 'Draft' }} </option>
            @endforeach  
          </select>  
        </div>
      </div>
    </div>
  </div>
</div>

@section('customscript')
  <script>

    $(document).ready(function () {
      $('.select2').select2();
      $('.select2').val(JSON.parse('{!!$selectedTag!!}')).trigger("change");
    });
  </script>
@endsection