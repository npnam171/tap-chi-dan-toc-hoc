@extends('admin.layouts.app')

@section('title', 'Thêm slide')

@section('content')
    @include('admin.slides._form', ['action' => route('admin.slides.store'), 'method' => 'POST'])
@endsection
