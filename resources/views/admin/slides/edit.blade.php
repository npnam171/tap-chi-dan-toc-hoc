@extends('admin.layouts.app')

@section('title', 'Sửa slide')

@section('content')
    @include('admin.slides._form', ['action' => route('admin.slides.update', $slide), 'method' => 'PUT'])
@endsection
