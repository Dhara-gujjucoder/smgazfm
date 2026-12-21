@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Create Admin</h2>
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>First Name:</label>
            <input type="text" name="first_name" class="form-control"  maxlength="255"
                   placeholder="Enter first name" required>
        </div>
        <div class="mb-3">
            <label>Last Name:</label>
            <input type="text" name="last_name" class="form-control"  maxlength="255"
                   placeholder="Enter last name" required>
        </div>
        <div class="mb-3">
            <label>Phone:</label>
            <input type="text" name="phone" class="form-control"  maxlength="11"
                   placeholder="Enter phone number">
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control"  maxlength="50"
                   placeholder="Enter email address" required autocomplete="off">
        </div>
        <div class="mb-3">
            <label>Group</label>
            <input type="password" name="password" class="form-control" 
                   placeholder="Enter password" required autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
