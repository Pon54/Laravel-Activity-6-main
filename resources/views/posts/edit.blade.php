@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>Edit Post</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('posts.update', $post->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" id="title"
                   value="{{ old('title', $post->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Content</label>
            <textarea name="body" class="form-control" id="body" rows="5" required>{{ old('body', $post->body) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label><br>
            @if ($post->image)
                <img src="{{ asset('storage/uploads/' . $post->image) }}" alt="Current image" class="img-fluid mb-2" style="max-height: 300px;">
            @endif
            <input type="file" name="image" class="form-control" id="image" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
