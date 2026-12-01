@extends('admin.layouts.app')

@section('title', 'Sửa banner')

@section('content')
    @include('admin.feature-banners._form', ['action' => route('admin.feature-banners.update', $banner), 'method' => 'PUT'])
@endsection
