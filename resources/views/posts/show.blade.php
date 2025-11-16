@extends('layouts.app')

@section('content')
    <h1>{{ $post->title }}</h1>
    <p style="white-space: pre-wrap;">{{ $post->body }}</p>
    <small>Created at: {{ $post->created_at->format('M j, Y \a\t g:i a') }}</small>
    <br>
    <small>Last updated: {{ $post->updated_at->diffForHumans() }}</small>

    <div style="margin-top: 20px;">
        <a href="{{ route('posts.edit', $post) }}" class="btn">Edit This Post</a>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to All Posts</a>
    </div>
@endsection