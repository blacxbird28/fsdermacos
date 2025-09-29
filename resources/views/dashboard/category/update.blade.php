@extends('layouts.app-dashboard')

@section('content')

  <div class="container-fluid py-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <div class="row justify-content-between">
              <div class="col-md-6">
                <h5 class="font-weight-bolder text-info text-gradient">Update Category</h5>
              </div>
            </div>
          </div>

          <div class="card-body px-0 pt-0 pb-2">
            <div class="container">
              <form action="{{ route('category.update', ['category' => $category_info['id']]) }}" method="post" enctype="multipart/form-data">
                {{ method_field('PUT') }}

                @include('dashboard.category.form')

                <button type="submit" class="btn btn-primary">
                  <span class="btn-inner--text">Submit</span>
                </button>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
@endsection