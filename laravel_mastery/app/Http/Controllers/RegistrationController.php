<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function showForm() {
        return view('register');
    }

    public function handleRegistration(Request $request) {
    $request->validate([
        'first_name'     => 'required|alpha',
        'middle_initial' => 'nullable|alpha|max:1', 
        'last_name'      => 'required|alpha',
        'email'          => 'required|email',
        'password'       => 'required|min:6|confirmed',
        'contact_number' => 'required|numeric|digits:11|starts_with:09',
        'college'        => 'required',
        'program'        => 'required',
    ]);

    return redirect()->route('register.summary')->with('student_data', $request->all());
}

    public function showSummary() {
        if (!session()->has('student_data')) {
            return redirect()->route('register.form');
        }
        return view('summary');
    }
}
