@extends('layouts.app')

@section('content')
    <h2>Student Grades</h2>
    @foreach ($students as $student)
        <p>
            - {{ $student['name'] }} - {{ $student['score'] }} 
            ({{ $student['score'] >= 75 ? 'Passed' : 'Failed' }})
        </p>
    @endforeach
@endsection