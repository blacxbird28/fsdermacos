@extends('layouts.app-frontend')

@section('content')

  @include('frontend.home.components.top')

  @include('frontend.home.components.recipe')

  @include('frontend.home.components.flow')

  @include('frontend.home.components.package')

  @include('frontend.home.components.consultation')

@endsection