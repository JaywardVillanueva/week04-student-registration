@extends('layouts.app')

@section('title', 'All Students')

@section('content')
<div class="container-wide">
    <div class="list-head">
        <h1 class="heading">Registered Students</h1>
        <a href="{{ route('students.create') }}" class="btn-primary">+ New Registration</a>
    </div>

    @if ($students->isEmpty())
        <div class="empty-state">
            <p>No students registered yet.</p>
        </div>
    @else
        <table class="student-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>Program</th>
                    <th>Year Level</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $student->profile_picture) }}" class="table-avatar" alt="">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </td>
                        <td class="mono">{{ $student->student_id }}</td>
                        <td>{{ $student->program }}</td>
                        <td>{{ $student->year_level }}</td>
                        <td><a href="{{ route('students.show', $student->id) }}">View →</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection