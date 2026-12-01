@extends('admin.layouts.app')

@section('title', 'Sửa bài viết')

@section('content')
    @include('admin.posts._form', [
        'action' => route('admin.posts.update', $post),
        'method' => 'PUT',
    ])
@endsection
