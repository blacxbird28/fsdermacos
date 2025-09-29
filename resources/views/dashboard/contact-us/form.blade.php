{{ csrf_field() }}
<div class="mb-3">
  <label class="form-label" for="title_id">Title ID</label>
  <input class="form-control" id="title_id" type="text" name="title_id" value="{{$contact_content['title_id']}}">
  
  @error('title_id')
    <br /><div class="alert alert-danger text-white">{{ $message }}</div>
  @enderror
</div>
<div class="mb-3">
  <label class="form-label" for="title_en">Title EN</label>
  <input class="form-control" id="title_en" type="text" name="title_en" value="{{$contact_content['title_en']}}">
</div>
<div class="mb-3">
  <label class="form-label" for="myeditorinstance">Content ID</label>
  <textarea class="form-control" id="myeditorinstance" name="content_id" rows="3">{{$contact_content['content_id']}}</textarea>
  
  @error('content_id')
    <br /><div class="alert alert-danger text-white">{{ $message }}</div>
  @enderror
</div>
<div class="mb-3">
  <label class="form-label" for="myeditorinstance">Content EN</label>
  <textarea class="form-control" id="myeditorinstance" name="content_en" rows="3">{{$contact_content['content_en']}}</textarea>
</div>
<div class="mb-3">
  <label class="form-label" for="email">Email</label>
  <input class="form-control" id="email" type="text" name="email" value="{{$contact_content['email']}}">
</div>
<div class="mb-3">
  <label class="form-label" for="phone">Phone</label>
  <input class="form-control" id="phone" type="text" name="phone" value="{{$contact_content['phone']}}">
</div>
<div class="mb-3">
  <label class="form-label" for="whatsapp">Whatsapp</label>
  <input class="form-control" id="whatsapp" type="text" name="whatsapp" value="{{$contact_content['whatsapp']}}">
</div>
<div class="mb-3">
  <label class="form-label" for="fax">Fax</label>
  <input class="form-control" id="fax" type="text" name="fax" value="{{$contact_content['fax']}}">
</div>
<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label class="form-label" for="twitter">Twitter</label>
      <input class="form-control" id="twitter" type="text" name="twitter" value="{{$contact_content['twitter']}}">
    </div>
  </div>
  <div class="col-md-2">
    <div class="mb-3">
      <label class="form-label" for="status_twitter">Status Twitter</label>
      <select name="status_twitter" id="status_twitter" class="form-control">
        <option value="0" {{$contact_content['status_twitter'] == 0 ? 'selected' : '' }}>Hide</option>
        <option value="1" {{$contact_content['status_twitter'] == 1 ? 'selected' : '' }}>Show</option>
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label class="form-label" for="instagram">Instagram</label>
      <input class="form-control" id="instagram" type="text" name="instagram" value="{{$contact_content['instagram']}}">
    </div>
  </div>
  <div class="col-md-2">
    <div class="mb-3">
      <label class="form-label" for="status_instagram">Status Instagram</label>
      <select name="status_instagram" id="status_instagram" class="form-control">
        <option value="0" {{$contact_content['status_instagram'] == 0 ? 'selected' : '' }}>Hide</option>
        <option value="1" {{$contact_content['status_instagram'] == 1 ? 'selected' : '' }}>Show</option>
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label class="form-label" for="facebook">Facebook</label>
      <input class="form-control" id="facebook" type="text" name="facebook" value="{{$contact_content['facebook']}}">
    </div>
  </div>
  <div class="col-md-2">
    <div class="mb-3">
      <label class="form-label" for="status_facebook">Status Facebook</label>
      <select name="status_facebook" id="status_facebook" class="form-control">
        <option value="0" {{$contact_content['status_facebook'] == 0 ? 'selected' : '' }}>Hide</option>
        <option value="1" {{$contact_content['status_facebook'] == 1 ? 'selected' : '' }}>Show</option>
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label class="form-label" for="linkedin">Linkedin</label>
      <input class="form-control" id="linkedin" type="text" name="linkedin" value="{{$contact_content['linkedin']}}">
    </div>
  </div>
  <div class="col-md-2">
    <div class="mb-3">
      <label class="form-label" for="status_linkedin">Status Linkedin</label>
      <select name="status_linkedin" id="status_linkedin" class="form-control">
        <option value="0" {{$contact_content['status_linkedin'] == 0 ? 'selected' : '' }}>Hide</option>
        <option value="1" {{$contact_content['status_linkedin'] == 1 ? 'selected' : '' }}>Show</option>
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label class="form-label" for="youtube">Youtube</label>
      <input class="form-control" id="youtube" type="text" name="youtube" value="{{$contact_content['youtube']}}">
    </div>
  </div>
  <div class="col-md-2">
    <div class="mb-3">
      <label class="form-label" for="status_youtube">Status Youtube</label>
      <select name="status_youtube" id="status_youtube" class="form-control">
        <option value="0" {{$contact_content['status_youtube'] == 0 ? 'selected' : '' }}>Hide</option>
        <option value="1" {{$contact_content['status_youtube'] == 1 ? 'selected' : '' }}>Show</option>
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label class="form-label" for="tiktok">Tiktok</label>
      <input class="form-control" id="tiktok" type="text" name="tiktok" value="{{$contact_content['tiktok']}}">
    </div>
  </div>
  <div class="col-md-2">
    <div class="mb-3">
      <label class="form-label" for="status_tiktok">Status Tiktok</label>
      <select name="status_tiktok" id="status_tiktok" class="form-control">
        <option value="0" {{$contact_content['status_tiktok'] == 0 ? 'selected' : '' }}>Hide</option>
        <option value="1" {{$contact_content['status_tiktok'] == 1 ? 'selected' : '' }}>Show</option>
      </select>
    </div>
  </div>
</div>
<div class="mb-3">
  <label class="form-label" for="maps">Maps</label>
  <input class="form-control" id="maps" type="text" name="maps" value="{{$contact_content['maps']}}">
</div>

<div class="mb-3">
  <label class="form-label" for="address">Address</label>
  <textarea class="form-control" id="address" name="address" rows="3">{{$contact_content['address']}}</textarea>
</div>
<!-- <div class="mb-3">
  <label class="form-label" for="logo">Logo</label>
  <input class="form-control" id="logo" type="file" name="logo">
</div> -->