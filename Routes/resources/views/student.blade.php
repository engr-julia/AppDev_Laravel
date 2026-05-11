@extends('layouts.app')

@section('content')
    <h2>Student Profile</h2>
    <p>Name: {{ $name }}</p>
    <p>Age: {{ $age }}</p>
    <p>Course: {{ $course }}</p>
@endsection