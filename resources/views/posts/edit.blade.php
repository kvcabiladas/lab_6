@extends('layouts.app')

@section('content')
    <h1>Edit Post</h1>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <strong>Whoops! Something went wrong.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf {{-- CSRF Token --}}
        @method('PUT') {{-- Method Spoofing for UPDATE --}}

        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}">
        </div>

        <div class="form-group">
            <label for="body">Body:</label>
            <textarea id="body" name="body" rows="10">{{ old('body', $post->body) }}</textarea>
        </div>

        <button type="submit" class="btn">Update Post</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection