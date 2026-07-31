@extends('layouts.app')

@section('title', 'All Blog Posts')

@section('content')
    <h1>Blog Posts</h1>

    <form action="{{ route('posts.index') }}" method="GET" style="margin-bottom: 25px; display: flex; gap: 10px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts by title..." 
               style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 1em;">
        
        <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('posts.index') }}" style="background: #6c757d; color: white; padding: 10px 15px; border: none; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center; font-size: 0.9em;">
                Clear
            </a>
        @endif
    </form>

    @if($posts->count() > 0)
        <ul>
            @foreach ($posts as $post)
                <li style="margin-bottom: 20px;">
                    <h3>
                        <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                    </h3>
                    <p>{{ $post->content }}</p>
                </li>
            @endforeach
        </ul>

        <div style="margin-top: 30px; display: flex; justify-content: center;">
            {{ $posts->links('pagination::simple-default') }}
        </div>
    @else
        <p style="color: #6c757d; font-style: italic;">No posts match your search criteria.</p>
    @endif
@endsection
