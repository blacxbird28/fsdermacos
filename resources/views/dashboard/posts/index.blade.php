@extends('layouts.app-dashboard')

@section('content')

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header pb-0">
          @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <span class="alert-icon text-white"><i class="ni ni-like-2"></i></span>
              <span class="alert-text text-white"><strong>{{ session('status') }}</strong></span>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          
          <div class="row justify-content-between">
            <div class="col-md-6">
              <h6>Posts</h6>
            </div>

            <div class="col-md-3">
              <div class="d-sm-flex justify-content-end">
                <a href="/admin/posts/create" class="btn btn-icon btn-3 btn-primary">
                  <span class="btn-inner--icon"><i class="ni ni-fat-add"></i></span>
                  <span class="btn-inner--text">Create new posts</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="card-body pt-0 pb-2">
          <div class="row">
            <div class="col-md-12">

              <form action="{{ route('posts.search') }}" method="GET" role="search">
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <input class="form-control" type="text" id="keyword" name="keyword" placeholder="Search Post">
                  </div>

                  <div class="col-md-4">
                    <div class="d-sm-flex gap-1">
                      <button type="submit" class="btn bg-gradient-primary">Search</button>
    
                      <a href="/admin/posts" class="btn bg-gradient-success">Reset</a>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="table-responsive overflow-x py-4">

            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">No</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Title</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Category</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Content ID</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Images</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">Status</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center" width="20%">Action</th>
                </tr>
              </thead>
              <tbody>
                
              @if(count($posts) > 0)
                @foreach($posts as $index => $item)
                <tr>
                  <td>
                    <p class="text-center text-md mb-0">{{$posts->firstItem() + $index}}.</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{strip_tags(Str::limit($item['title_id'], 30))}}</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{$item['category']}}</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{strip_tags(Str::limit($item['content_id'], 30))}}</p>
                  </td>
                  <td>
                    <div class="dashboard__images">@if($item['images'])<img width="100px" src="{{ asset('/content_file_upload/posts/'.$item['images']) }}">@endif</div>
                  </td>
                  <td class="text-center">
                    <span class="text-center text-md mb-0 badge badge-xs {{$item['status'] == 1 ? 'bg-gradient-success' : 'bg-gradient-danger'}} ">{{$item['status'] == 1 ? 'Show' : 'Hide'}}</span>
                  </td>
                  <td class="text-center">
                    <div class="dropdown">
                      <a href="#" class="btn btn-xs bg-gradient-primary dropdown-toggle mb-0" data-bs-toggle="dropdown" id="action-faq">Action</a>
                      <ul class="dropdown-menu" aria-labelledby="action-faq  ">
                        <li>
                          <a class="dropdown-item" href="{{route('posts.edit', ['post' => $item['id'] ])}}"><i class="fa-regular fa-pen-to-square"></i> <span class="ms-1">Update</span></a>
                        </li>
                        <li>
                          <form id="delete-form-{{$item['id']}}" method="POST" action="{{route('posts.destroy', ['post' => $item['id'] ])}}">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button type="submit"  class="dropdown-item" onclick="return confirm('Are you sure to delete?')"><i class="fa-regular fa-file-excel"></i> <span class="ms-1">Delete</span></button>
                          </form>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
                
                @endforeach
              @else 

                <tr class="align-middle">
                  <td colspan="7">
                    <p class="text-md text-center my-sm-4">No Result Found</p>
                  </td>
                </tr>

              @endif
              </tbody>
            </table>
            <br />

            <div class="container">
              <div class="row">
                <div class="col-12">

                  {{ $posts->links() }}
      
                  {{   "Showing from " .  $posts->firstItem() . " to " . $posts->lastItem() . " of " . $posts->total() }}

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection