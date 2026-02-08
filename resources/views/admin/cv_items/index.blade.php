@extends('layouts.admin')

@section('title', 'Admin - Manage CV Items')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Manage CV Items</h2>
    <a href="{{ route('admin.cv_items.create') }}" class="btn btn-success">
        + Add New Item
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-responsive bg-white p-3 shadow-sm">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Section</th>
                <th>Title</th>
                <th>Content</th>
                <th width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ ucfirst($item->section) }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ Str::limit($item->content, 50) }}</td>
                <td>
                    <a href="{{ route('admin.cv_items.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('admin.cv_items.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this item?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
