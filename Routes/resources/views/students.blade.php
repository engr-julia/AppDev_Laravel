@extends('layouts.app')

@section('content')
    <h2>Student List</h2>
    @foreach ($students as $student)
        <p>- {{ $student['name'] }} - {{ $student['course'] }}</p>
    @endforeach
@endsection