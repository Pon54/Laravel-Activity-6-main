@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>{{ $post->title }}</h1>

    @if ($post->image)
        <img src="{{ asset('storage/uploads/' . $post->image) }}" alt="Blog image" class="img-fluid mb-3" style="max-height: 300px;">
    @endif

    <p>{{ $post->body }}</p>

    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>

    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Delete this post?')">Delete</button>
    </form>
</div>
@endsection
