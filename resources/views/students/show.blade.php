@extends('layouts.app')

@section('title', $student->first_name . ' ' . $student->last_name . ' — Student Profile')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="flash flash-success">
            <span class="flash-icon">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="profile-card">
        <div class="profile-banner"></div>
        <div class="profile-body">
            <img src="{{ asset('storage/' . $student->profile_picture) }}" alt="{{ $student->first_name }}" class="profile-avatar">
            <h2>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</h2>
            <p class="profile-id mono">{{ $student->student_id }}</p>

            <div class="profile-grid">
                <div class="profile-field">
                    <p class="label">Email</p>
                    <p class="value">{{ $student->email }}</p>
                </div>
                <div class="profile-field">
                    <p class="label">Mobile Number</p>
                    <p class="value">{{ $student->mobile_number }}</p>
                </div>
                <div class="profile-field">
                    <p class="label">Gender</p>
                    <p class="value">{{ $student->gender }}</p>
                </div>
                <div class="profile-field">
                    <p class="label">Date of Birth</p>
                    <p class="value">{{ \Carbon\Carbon::parse($student->date_of_birth)->format('F d, Y') }}</p>
                </div>
                <div class="profile-field">
                    <p class="label">Program</p>
                    <p class="value">{{ $student->program }}</p>
                </div>
                <div class="profile-field">
                    <p class="label">Year Level</p>
                    <p class="value">{{ $student->year_level }}</p>
                </div>
                <div class="profile-field" style="grid-column:span 2;">
                    <p class="label">Address</p>
                    <p class="value">{{ $student->address }}</p>
                </div>
            </div>
        </div>
    </div>

    <div style="text-align:center; margin-top:24px;">
        <a href="{{ route('students.create') }}" class="btn-secondary">Register Another Student</a>
    </div>
</div>
@endsection