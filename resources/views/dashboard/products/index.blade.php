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
              <h6>Products</h6>
            </div>

            <div class="col-md-3">
              <div class="d-sm-flex justify-content-end">
                <a href="/admin/products/create" class="btn btn-icon btn-3 btn-primary">
                  <span class="btn-inner--icon"><i class="ni ni-fat-add"></i></span>
                  <span class="btn-inner--text">Create new</span>
                </a>
              </div>
              <!-- <button type="button" class="btn btn-icon bg-gradient-info" data-bs-toggle="modal" data-bs-target="#exampleModal2">                
                <span class="btn-inner--icon"><i class="ni ni-fat-add"></i></span>
                <span class="btn-inner--text">Create new</span>
              </button> -->
            </div>
          </div>
        </div>

        <div class="card-body pt-0 pb-2">
          <div class="row">
            <div class="col-md-12">

              <form action="{{ route('products.search') }}" method="GET" role="search">
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <input class="form-control" type="text" id="keyword" name="keyword" placeholder="Search Products">
                  </div>
                  
                  <div class="col-md-4 mb-3">
                    <select class="form-control" name="category" id="category">
                      <option value selected>-- Choose Category --</option>
                      @foreach($category as $items)
                        <option value="{{ $items }}">{{ $items }} </option>
                      @endforeach  
                    </select>  
                  </div>
                  <div class="col-md-4">
                    <div class="d-sm-flex justify-content-end gap-1">
                      <button type="submit" class="btn bg-gradient-primary">Search</button>
    
                      <a href="/admin/products" class="btn bg-gradient-success">Reset</a>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="table-responsive py-4">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">No</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Title</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">Category</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">Description</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">Status</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center" width="20%">Action</th>
                </tr>
              </thead>
              <tbody>
                
              @if(count($products_list) > 0)
                @foreach($products_list as $index => $item)
                <tr>
                  <td>
                    <p class="text-center text-md mb-0">{{$products_list->firstItem() + $index}}.</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{strip_tags($item['title'])}} @if($item['is_highlight'] == 1)<span class="text-md mb-0 badge badge-xs bg-gradient-warning">Main</span>@endif </p>
                  </td>
                  <td>
                    <p class="text-center text-md mb-0">{{$item['category']}}</p>
                  </td>
                  <td>
                    <p class="text-center text-md mb-0">{{strip_tags(Str::limit($item['description_id'], 50))}}</p>
                  </td>
                  <td class="text-center">
                    <span class="text-center text-md mb-0 badge badge-xs {{$item['status'] == 1 ? 'bg-gradient-success' : 'bg-gradient-danger'}} ">{{$item['status'] == 1 ? 'Show' : 'Hide'}}</span>
                  </td>
                  <td class="text-center">
                    <div class="dropdown">
                      <a href="#" class="btn btn-xs bg-gradient-primary dropdown-toggle mb-0" data-bs-toggle="dropdown" id="action-products">Action</a>
                      <ul class="dropdown-menu" aria-labelledby="action-products  ">
                        <li>
                          <a class="dropdown-item JS__show-product" href="javascript:void(0)" data-id="{{$item['id']}}" data-bs-toggle="modal" data-bs-target="#modal-show-products"><i class="fas fa-eye"></i> <span class="ms-1">View</span></a>
                        </li>
                        <li>
                          <a class="dropdown-item" href="{{route('products.edit', ['product' => $item['id'] ])}}"><i class="fa-regular fa-pen-to-square"></i> <span class="ms-1">Update</span></a>

                          {{--<a class="dropdown-item JS__update-product" href="javascript:void(0)" data-id="{{$item['id']}}" data-bs-toggle="modal" data-bs-target="#modal-update-products">Update</a>--}}
                        </li>
                        <li>
                          <form id="delete-form-{{$item['id']}}" method="POST" action="{{route('products.destroy', ['product' => $item['id'] ])}}">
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

                  {{ $products_list->links() }}
      
                  {{ "Showing from " .  $products_list->firstItem() . " to " . $products_list->lastItem() . " of " . $products_list->total() }}

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @include('dashboard.products.modal-show')

  @include('dashboard.products.modal-create')

  @include('dashboard.products.modal-update')

  @section('customscript')
    <script>
      const trigger = document.getElementsByClassName('JS__show-product');

      if(trigger) {
        for (let i = 0; i < trigger.length; i++) {
          const element       = trigger[i];
          element.addEventListener('click', function(e) {
            const id = this.getAttribute('data-id');

            //fetch detail post with ajax
            $.ajax({
              url: `/admin/products/${id}`,
              type: "GET",
              cache: false,
              success:function(response){
                // //fill data to modal
                document.getElementById("products__show-images").setAttribute('src', '/content_file_upload/products/'+response.data.photo);
                document.getElementById("products__show-title").innerHTML = response.data.title;
                document.getElementById("products__show-category").innerHTML = response.data.category;
                document.getElementById("products__show-description").innerHTML = response.data.description_id;
              }
            })
          });

        }
      }
    </script>
  @endsection
@endsection