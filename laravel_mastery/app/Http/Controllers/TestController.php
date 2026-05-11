<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    // Exercise 1: Basic Method
    public function showMessage() {
        return "Hello, this is a basic controller!";
    }

    // Exercise 1 Challenge: Method with parameter
    public function showName($name) {
        return "Hello, $name!";
    }
}