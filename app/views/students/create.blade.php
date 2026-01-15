@extends('layouts.master')

@section('content')
<h2>Add Student</h2>
<form method="post" action="?page=store">
    <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" required>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
    </div>
    <div class="field">
        <label for="course">Course</label>
        <input id="course" name="course" required>
    </div>
    <button type="submit">Save</button>
    <a href="?page=index" class="button secondary">Cancel</a>
</form>
@endsection