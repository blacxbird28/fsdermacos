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
                <h5 class="font-weight-bolder text-info text-gradient">Update Contact Us</h5>
              </div>
            </div>
          </div>

          <div class="card-body px-0 pt-0 pb-2">
            <div class="container">

              <form action="{{ route('contact-us.update', 1) }}" method="post">
                {{ method_field('PUT') }}

                @include('dashboard.contact-us.form')

                <button type="submit" class="btn btn-primary">Update</button>

              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection