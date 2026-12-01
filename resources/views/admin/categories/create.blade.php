@extends('admin.layouts.app')

@section('title', 'Thêm chuyên mục')

@section('content')
    @include('admin.categories._form', ['action' => route('admin.categories.store'), 'method' => 'POST'])
@endsection
