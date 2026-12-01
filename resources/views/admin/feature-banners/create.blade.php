@extends('admin.layouts.app')

@section('title', 'Thêm banner')

@section('content')
    @include('admin.feature-banners._form', ['action' => route('admin.feature-banners.store'), 'method' => 'POST'])
@endsection
