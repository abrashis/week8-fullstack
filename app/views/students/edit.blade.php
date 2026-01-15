@extends('layouts.master')

@section('content')
<h2>Edit Student</h2>
@if (!$student)
    <p>Student not found.</p>
@else
<form method="post" action="?page=update&id={{ $student['id'] }}">
    <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ $student['name'] }}" required>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ $student['email'] }}" required>
    </div>
    <div class="field">
        <label for="course">Course</label>
        <input id="course" name="course" value="{{ $student['course'] }}" required>
    </div>
    <button type="submit">Update</button>
    <a href="?page=index" class="button secondary">Cancel</a>
</form>
@endif
@endsection