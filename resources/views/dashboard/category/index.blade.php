@extends('layouts.app-dashboard')

@section('content')

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header pb-0">

          <div class="row justify-content-between">
            <div class="col-md-6">
              <h6>Create New Category</h6>
            </div>
          </div>
        </div>

        <div class="card-body px-0 pt-0 pb-2">
          <div class="container">
            <form action="{{ route('category.store') }}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }}
  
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
  
              <button type="submit" class="btn btn-primary">
                <span class="btn-inner--text">Submit</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="col-6">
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
              <h6>Category List</h6>
            </div>

            <!-- <div class="col-md-6">
              <div class="row justify-content-end">
                <div class="col-md-8">
                  <a href="/admin/category/create" class="btn btn-icon btn-3 btn-primary">
                    <span class="btn-inner--icon"><i class="ni ni-fat-add"></i></span>
                    <span class="btn-inner--text">Create new</span>
                  </a>
                </div>
              </div>
            </div> -->
          </div>
        </div>

        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">No</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Name</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center" width="20%">Action</th>
                </tr>
              </thead>
              <tbody>
                
              @if(count($category_list) > 0)
                @foreach($category_list as $index => $item)
                <tr>
                  <td width="50px">
                    <p class="text-center text-md mb-0">{{$category_list->firstItem() + $index}}.</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{strip_tags(Str::limit($item['name'], 30))}}</p>
                  </td>
                  <td class="text-center">
                    <div class="dropdown">
                      <a href="#" class="btn btn-xs bg-gradient-primary dropdown-toggle mb-0" data-bs-toggle="dropdown" id="action-category">Action</a>
                      <ul class="dropdown-menu" aria-labelledby="action-category  ">
                        <li>
                          <a class="dropdown-item" href="{{route('category.edit', ['category' => $item['id'] ])}}"><i class="fa-regular fa-pen-to-square"></i> <span class="ms-1">Update</span></a>
                        </li>
                        <li>
                          <form id="delete-form-{{$item['id']}}" method="POST" action="{{route('category.destroy', ['category' => $item['id'] ])}}">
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

                  {{ $category_list->links() }}
      
                  {{ "Showing from " .  $category_list->firstItem() . " to " . $category_list->lastItem() . " of " . $category_list->total() }}

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
@endsection