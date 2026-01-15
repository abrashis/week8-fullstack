@extends('layouts.master')

@section('content')
<h2>All Students</h2>
@if (count($students) === 0)
    <p>No students found. <a href="?page=create">Add one</a>.</p>
@else
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($students as $s)
            <tr>
                <td>{{ $s['id'] }}</td>
                <td>{{ $s['name'] }}</td>
                <td>{{ $s['email'] }}</td>
                <td>{{ $s['course'] }}</td>
                <td class="actions">
                    <a class="button" href="?page=edit&id={{ $s['id'] }}">Edit</a>
                    <a class="button secondary" href="?page=delete&id={{ $s['id'] }}" onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
@endsection