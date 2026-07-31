@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article style="max-width: 760px; margin: 0 auto; padding: 20px;">
        <h1>{{ $post->title }}</h1>
        <p style="color: gray;">Published on {{ $post->created_at->format('M d, Y') }}</p>
        <p style="color: gray;">
            Category: <strong>{{ $post->category?->name ?? 'Uncategorized' }}</strong>
        </p>
        <div style="margin-top: 1.5rem; line-height: 1.75;">
            {{ $post->content }}
        </div>

        <hr style="margin: 2rem 0;">

        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <a href="{{ route('posts.edit', $post->id) }}" style="color: #007bff; text-decoration: none;">Edit Post</a>
            <a href="{{ route('posts.index') }}" style="color: #6c757d; text-decoration: none;">Back to All Posts</a>
        </div>

        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');" style="margin-top: 1rem;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background: transparent; border: 1px solid #dc3545; color: #dc3545; padding: 8px 12px; border-radius: 4px; cursor: pointer;">Delete This Post</button>
        </form>
    </article>
@endsection
