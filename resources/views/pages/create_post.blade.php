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

<form method="POST" action="{{ route('post.store') }}">
  @csrf
  <div class="form-group">
    <label for="title">Title</label>
    <input type="text" class="form-control" id="title" name="title" placeholder="Title">
  </div>
  <div class="form-group">
    <label for="text">Description</label>
    <textarea rows=10 class="form-control" id="text" name="text" placeholder="Post description"></textarea>
  </div>
  <div class="form-group">
    <label for="image">Image</label>
    <input type="file" id="image" name="image">
    <p class="help-block">Example block-level help text here.</p>
  </div>
  
  <div class="form-group">
    <label for="tags">Tags</label>
    <details class="mb-2">
      <summary class="btn btn-outline-secondary w-100 text-start">Select tags</summary>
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
    <small class="form-text text-muted">Select multiple checkboxes and submit the form.</small>
  </div>
  <button type="submit" class="btn btn-default">Submit</button>
</form>

@endsection