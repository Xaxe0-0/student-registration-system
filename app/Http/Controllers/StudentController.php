<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Student::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|unique:students,student_id',
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:students,email',
            'course'     => 'required',
            'year_level' => 'required|integer',
        ]);

        $student = Student::create($data);

        return response()->json([
            'message' => 'Student registered successfully',
            'student' => $student,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return response()->json($student);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_id' => ['required', Rule::unique('students', 'student_id')->ignore($student->id)],
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => ['required', 'email', Rule::unique('students', 'email')->ignore($student->id)],
            'course'     => 'required',
            'year_level' => 'required|integer',
        ]);

        $student->update($data);

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully',
        ]);
    }
}