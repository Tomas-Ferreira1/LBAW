@extends('layouts.app')

@section('title', 'Create Post')

@section('content')

@if ($errors->any())
    {{ dd($errors->all()) }}
@endif

<form method="POST" action="{{ route('post.store') }}">
  @csrf
  <div class="form-group">
    <label for="title">Title</label>
    <input type="text" class="form-control" id="title" placeholder="Title">
  </div>
  <div class="form-group">
    <label for="description">Description</label>
    <textarea rows=10 class="form-control" id="description" placeholder="Post description"></textarea>
  </div>
  <div class="form-group">
    <label for="image">Image</label>
    <input type="file" id="image">
    <p class="help-block">Example block-level help text here.</p>
  </div>
  <button type="submit" class="btn btn-default">Submit</button>
</form>

@endsection