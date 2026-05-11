<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // use this to activate DB class

class EmployeesController extends Controller
{
    public function index()
    {
        // --- Aggregate Methods ---
        
        // 1. Get the total number of employees
        $count = DB::table('employees')->count();

        // 2. Get the sum of all employee rates/salaries
        $totalSalary = DB::table('employees')->sum('salary');

        // 3. Get the average rate
        $averageRate = DB::table('employees')->avg('salary');

        // 4. Get the highest salary
        $maxSalary = DB::table('employees')->max('salary');

        // 5. Get the lowest salary
        $minSalary = DB::table('employees')->min('salary');

        // Return a specific result as JSON to view in browser
        return response()->json([
            'total_count' => $count,
            'average_rate' => $averageRate,
            'highest_salary' => $maxSalary
        ], 200, [], JSON_PRETTY_PRINT);
    }
}