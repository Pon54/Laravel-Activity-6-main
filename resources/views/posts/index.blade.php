@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>Blog List</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach ($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h3>{{ $post->title }}</h3>

                @if ($post->image)
                    <img src="{{ asset('storage/uploads/' . $post->image) }}" alt="Blog image" class="img-fluid" style="max-height: 300px;">
                @endif

                <p>{{ $post->body }}</p>

                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
