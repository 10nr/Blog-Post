@extends('layouts.app')

@section('title', 'Edit Post: ' . $post->title)

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <h1>Edit Post</h1>

        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label for="title" style="font-weight: bold; display: block; margin-bottom: 5px;">Post Title:</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" 
                       style="width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid {{ $errors->has('title') ? '#dc3545' : '#ccc' }}; border-radius: 4px;">
                
                @error('title')
                    <span style="color: #dc3545; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="category_id" style="font-weight: bold; display: block; margin-bottom: 5px;">Category:</label>
                <select id="category_id" name="category_id" style="width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid {{ $errors->has('category_id') ? '#dc3545' : '#ccc' }}; border-radius: 4px;">
                    <option value="">Choose a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>

                @error('category_id')
                    <span style="color: #dc3545; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="body" style="font-weight: bold; display: block; margin-bottom: 5px;">Content:</label>
                <textarea id="body" name="body" rows="8" 
                          style="width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid {{ $errors->has('body') ? '#dc3545' : '#ccc' }}; border-radius: 4px;">{{ old('body', $post->content) }}</textarea>
                
                @error('body')
                    <span style="color: #dc3545; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    Update Post
                </button>
                <a href="{{ route('posts.index', $post->id) }}" style="color: #6c757d; text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
