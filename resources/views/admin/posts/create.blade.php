@extends('admin.layouts.app')

@section('title', 'Thêm bài viết')

@section('content')
    @include('admin.posts._form', [
        'action' => route('admin.posts.store'),
        'method' => 'POST',
    ])
@endsection
