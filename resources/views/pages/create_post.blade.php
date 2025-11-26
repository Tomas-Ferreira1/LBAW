@extends('layouts.app')

@section('title', 'Create Post')

@section('content')

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card shadow-lg border-0 rounded-4 p-4 container mt-5">
  <h1 class="fw-bold mb-4">Create Post</h1>
  <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" class="form-control" id="title" name="title" placeholder="Title" required max="100">
    </div>
    <div class="mb-3">
      <label for="text" class="form-label">Description</label>
      <textarea rows=10 class="form-control" id="text" name="text" placeholder="Post description" required></textarea>
    </div>
    <div class="mb-3">
      <label for="image" class="form-label">Image</label>
      <input class="form-control" type="file" id="image" name="image" accept=".jpg, .jpeg, .png">
      <small class="form-text">Upload .jpg .jpeg or .png files up to 4MB.</small>
    </div>
    
    <div class="mb-3">
      <label for="tags" class="form-label">Tags</label>
      <details class="mb-0">
        <summary class="btn btn-outline-secondary">Select tags</summary>
        <div class="p-2">
          @isset($tags)
            @foreach($tags as $tag)
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="tags[]" id="tag_{{ $tag->id }}" value="{{ $tag->id }}">
                <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
              </div>
            @endforeach
          @endisset
        </div>
      </details>
      <small class="form-text">Select multiple checkboxes and submit the form.</small>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    <a class="btn btn-outline-secondary" href="{{ url()->previous() }}">Cancel</a>
  </form>
</div>

@endsection