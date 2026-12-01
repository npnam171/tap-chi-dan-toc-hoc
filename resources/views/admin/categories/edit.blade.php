@extends('admin.layouts.app')

@section('title', 'Sửa chuyên mục')

@section('content')
    @include('admin.categories._form', ['action' => route('admin.categories.update', $category), 'method' => 'PUT'])
@endsection
