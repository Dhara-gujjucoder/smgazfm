@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('courses.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label>Select CSV File</label>
        <input type="file" name="file" required>
    </div>

    <button type="submit">Import Courses</button>
</form>

@endsection
