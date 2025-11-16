@extends('layouts.app')

@section('content')
    <h1>Create New Post</h1>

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

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf {{-- CSRF Token is required for security --}}

        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
        </div>

        <div class="form-group">
            <label for="body">Body:</label>
            <textarea id="body" name="body" rows="10">{{ old('body') }}</textarea>
        </div>

        <button type="submit" class="btn">Save Post</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection