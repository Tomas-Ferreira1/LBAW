@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="card shadow-lg border-0 rounded-4 p-4 container mt-5 mb-5">
  <h1 class="fw-bold mb-4">Edit Post</h1>
  <form method="POST" action="{{ route('post.update', $post->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="title" class="form-label">Title (required)</label>
      <input 
        type="text" 
        class="form-control" 
        id="title" 
        name="title" 
        value="{{ old('title', $post->title) }}" 
        placeholder="Title (max 50 characters)"
        required
        max="50"
      >
    </div>

    <div class="mb-3">
      <label for="text" class="form-label">Description (required) </label>
      <textarea 
        rows="10" 
        class="form-control" 
        id="text" 
        name="text" 
        placeholder="Post description"
        required
      >{{ old('text', $post->text) }}</textarea>
    </div>

    <div class="mb-3">
      <label for="image" class="form-label">Image</label>
      <input class="form-control" type="file" id="image" name="image" accept=".jpg, .jpeg, .png">
      <small class="form-text">Upload a new image if you want to replace the current one. Use .jpg .jpeg or .png files up to 4MB.</small>
    </div>

    <div class="mb-3">
        <label for="tags" class="form-label">Tags</label>
        <select class="form-control" name="tags[]" id="tags-select" multiple>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}" {{ $post->tags->contains($tag) ? 'selected' : '' }}>{{ $tag->name }}</option>
            @endforeach
        </select>
        <small class="form-text">Select one or more tags for your post.</small>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a class="btn btn-outline-secondary" href="{{ url()->previous() }}">Cancel</a>
  </form>
</div>

@endsection
