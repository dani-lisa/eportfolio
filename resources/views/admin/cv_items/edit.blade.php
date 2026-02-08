@extends('layouts.app')

@section('content')
<h1>Edit CV Item</h1>

<form action="{{ route('admin.cv_items.update', $cvItem->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Section:</label><br>
    <input type="text" name="section" value="{{ $cvItem->section }}" required><br>
    <label>Title:</label><br>
    <input type="text" name="title" value="{{ $cvItem->title }}"><br>
    <label>Content:</label><br>
    <textarea name="content" required>{{ $cvItem->content }}</textarea><br>
    <button type="submit">Update</button>
</form>
@endsection
