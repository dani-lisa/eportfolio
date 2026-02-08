@extends('layouts.app')

@section('content')
<h1>Add New CV Item</h1>

<form action="{{ route('admin.cv_items.store') }}" method="POST">
    @csrf

    <!-- Section Dropdown -->
    <label>Section:</label><br>
    <select name="section" required>
        <option value="" disabled selected>Select section</option>
        <option value="objective">Objective</option>
        <option value="education">Education</option>
        <option value="experience">Work / Experience</option>
        <option value="awards">Awards / Honours</option>
        <option value="skills">Skills</option>
        <option value="references">References</option>
    </select>
    <br><br>

    <!-- Title -->
    <label>Title:</label><br>
    <input type="text" name="title"><br><br>

    <!-- Content -->
    <label>Content:</label><br>
    <textarea name="content" required></textarea><br><br>

    <button type="submit">Save</button>
</form>
@endsection

