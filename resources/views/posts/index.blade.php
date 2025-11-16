@extends('layouts.app')

@section('content')
    <h1>All Posts</h1>
    <a href="{{ route('posts.create') }}" class="btn" style="margin-bottom: 20px;">Create New Post</a>

    @forelse ($posts as $post)
        <div class="post-item">
            <h2>
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h2>
            <p>{{ \Illuminate\Support\Str::limit($post->body, 150) }}</p>
            <div class="post-actions">
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary">Edit</a>
                
                {{-- The inline style has been removed from this form --}}
                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p>No posts found.</p>
    @endforelse
@endsection