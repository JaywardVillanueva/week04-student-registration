@extends('layouts.app')

@section('title', 'Register — Student Registration System')

@section('content')
<div class="page-hero">
    <p class="eyebrow"><span class="rule"></span>Digital Registration</p>
    <h1 class="heading">Student Registration</h1>
    <p>Fill out the form below to register. Fields marked with an asterisk are required.</p>
</div>

<div class="container">
    <div class="form-card">
        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <p class="form-section-title">Personal Information</p>

            <div class="form-row">
                <div class="form-group {{ $errors->has('student_id') ? 'has-error' : '' }}">
                    <label>Student ID <span class="req">*</span></label>
                    <input type="text" name="student_id" value="{{ old('student_id') }}" placeholder="e.g. 2026-00123">
                    @error('student_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                    <label>Email Address <span class="req">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-row thirds">
                <div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
                    <label>First Name <span class="req">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}">
                    @error('first_name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name') }}">
                </div>
                <div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
                    <label>Last Name <span class="req">*</span></label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}">
                    @error('last_name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group {{ $errors->has('mobile_number') ? 'has-error' : '' }}">
                    <label>Mobile Number <span class="req">*</span></label>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="09XXXXXXXXX">
                    @error('mobile_number') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="form-group {{ $errors->has('date_of_birth') ? 'has-error' : '' }}">
                    <label>Date of Birth <span class="req">*</span></label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
                    @error('date_of_birth') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group {{ $errors->has('gender') ? 'has-error' : '' }}">
                    <label>Gender <span class="req">*</span></label>
                    <select name="gender">
                        <option value="">Select gender</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="form-group {{ $errors->has('year_level') ? 'has-error' : '' }}">
                    <label>Year Level <span class="req">*</span></label>
                    <select name="year_level">
                        <option value="">Select year level</option>
                        <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                    @error('year_level') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <p class="form-section-title">Academic Information</p>

            <div class="form-group {{ $errors->has('program') ? 'has-error' : '' }}">
                <label>Program <span class="req">*</span></label>
                <select name="program">
                    <option value="">Select program</option>
                    <option value="BS Information Technology" {{ old('program') == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                    <option value="BS Computer Science" {{ old('program') == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                    <option value="BS Information Systems" {{ old('program') == 'BS Information Systems' ? 'selected' : '' }}>BS Information Systems</option>
                </select>
                @error('program') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">
                <label>Address <span class="req">*</span></label>
                <textarea name="address" placeholder="House No., Street, Barangay, City, Province">{{ old('address') }}</textarea>
                @error('address') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <p class="form-section-title">Profile Picture</p>

            <div class="form-group {{ $errors->has('profile_picture') ? 'has-error' : '' }}">
                <label class="upload-box" for="profile_picture">
                    <input type="file" name="profile_picture" id="profile_picture" accept="image/png, image/jpeg" onchange="previewImage(event)">
                    <div class="upload-icon">📷</div>
                    <p class="upload-text">Click to upload a photo</p>
                    <p class="upload-sub">JPG or PNG, max 2MB</p>
                </label>
                <div id="preview-wrap">
                    <img id="preview-img" src="" alt="Preview">
                </div>
                @error('profile_picture') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit Registration</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-wrap').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection