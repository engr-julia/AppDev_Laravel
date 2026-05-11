<?php

use Illuminate\Support\Facades\Route;

Route::get('/student', function () {
    return view('student', [
        'name' => 'John Doe',
        'age' => 21,
        'course' => 'BS Computer Science',
    ]);
});

Route::get('/students', function () {
    $students = [
        ['name' => 'Alice', 'course' => 'IT'],
        ['name' => 'Bob', 'course' => 'CS'],
        ['name' => 'Charlie', 'course' => 'IS'],
    ];
    return view('students', ['students' => $students]);
});

Route::get('/grades', function () {
    $students = [
        ['name' => 'Alice', 'score' => 85],
        ['name' => 'Bob', 'score' => 55],
        ['name' => 'Charlie', 'score' => 92],
    ];
    return view('grades', ['students' => $students]);
});