<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){

        $student = Student::all();

        return response()->json([
            'status' => 'success',
            'message' => 'get_all_students',
            'data' => $student,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'contact' => ['nullable', 'string', 'max:255'],
            'course' => ['required', 'string', 'max:255'],
        ]);

        $student = Student::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'student_created',
            'data' => $student,
        ], 201);
    }
}
