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
              <h6>FAQ</h6>
            </div>

            <div class="col-md-2">
              <a href="/admin/faq/create" class="btn btn-icon btn-3 btn-primary">
                <span class="btn-inner--icon"><i class="ni ni-fat-add"></i></span>
                <span class="btn-inner--text">Create new</span>
              </a>
            </div>
          </div>
        </div>

        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">No</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Question</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Answer</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">Status</th>
                  <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center" width="20%">Action</th>
                </tr>
              </thead>
              <tbody>
                
              @if(count($faq_list) > 0)
                @foreach($faq_list as $index => $item)
                <tr>
                  <td>
                    <p class="text-center text-md mb-0">{{$faq_list->firstItem() + $index}}.</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{strip_tags(Str::limit($item['question_id'], 30))}}</p>
                  </td>
                  <td>
                    <p class="text-md mb-0">{{strip_tags(Str::limit($item['answer_id'], 30))}}</p>
                  </td>
                  <td class="text-center">
                    <span class="text-center text-md mb-0 badge badge-xs {{$item['status'] == 1 ? 'bg-gradient-success' : 'bg-gradient-danger'}} ">{{$item['status'] == 1 ? 'Show' : 'Hide'}}</span>
                  </td>
                  <td class="text-center">
                    <div class="dropdown">
                      <a href="#" class="btn btn-xs bg-gradient-primary dropdown-toggle mb-0" data-bs-toggle="dropdown" id="action-faq">Action</a>
                      <ul class="dropdown-menu" aria-labelledby="action-faq  ">
                        <li>
                          <a class="dropdown-item" href="{{route('faq.edit', ['faq' => $item['id'] ])}}"><i class="fa-regular fa-pen-to-square"></i> <span class="ms-1">Update</span></a>
                        </li>
                        <li>
                          <form id="delete-form-{{$item['id']}}" method="POST" action="{{route('faq.destroy', ['faq' => $item['id'] ])}}">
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

                  {{ $faq_list->links() }}
      
                  {{ "Showing from " .  $faq_list->firstItem() . " to " . $faq_list->lastItem() . " of " . $faq_list->total() }}

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
@endsection