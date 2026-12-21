@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Admin</h2>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>First Name:</label>
            <input type="text" name="first_name" class="form-control" 
                   value="{{ old('first_name', $user->first_name) }}"maxlength="255" 
                   placeholder="Enter first name" required>
        </div>

        <div class="mb-3">
            <label>Last Name:</label>
            <input type="text" name="last_name" class="form-control" 
                   value="{{ old('last_name', $user->last_name) }}" maxlength="255"
                   placeholder="Enter last name" required>
        </div>

        <div class="mb-3">
            <label>Phone (Optional):</label>
            <input type="text" name="phone" class="form-control" 
                   value="{{ old('phone', $user->phone) }}" maxlength="11"
                   placeholder="Enter phone number (optional)">
        </div>

        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" 
                   value="{{ old('email', $user->email) }}" maxlength="50"
                   placeholder="Enter email address" required>
        </div>

        <div class="mb-3">
            <label>New Password (Optional):</label>
            <input type="password" name="password" class="form-control" 
                   placeholder="Enter new password (leave blank to keep current)">
        </div>

        <div class="mb-3">
            <label>Confirm Password:</label>
            <input type="password" name="password_confirmation" class="form-control" 
                   placeholder="Confirm new password">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
