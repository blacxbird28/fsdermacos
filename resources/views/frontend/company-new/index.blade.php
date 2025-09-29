@extends('layouts.app-frontend')

@section('content')

  @include('frontend.company-new.components.top')

  {{--@include('frontend.company-new.components.vision-mission')--}}

  @include('frontend.company-new.components.history')

  @include('frontend.company-new.components.certification')

  @include('frontend.company-new.components.maps')
  
@endsection