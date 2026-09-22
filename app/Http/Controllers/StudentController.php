<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('department');

        // Search by first name, last name, or email
        if ($request->has('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Pagination: 10 students per page
        return response()->json($query->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|unique:students,student_id',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:students,email',
            'phone_number' => 'required',
            'course' => 'required',
            'year_level' => 'required|integer',
            'department_id' => 'required|exists:departments,id',
        ]);

        $student = Student::create($data);

        return response()->json([
            'message' => 'Student registered successfully',
            'student' => $student,
        ], 201);
    }

    public function show(Student $student)
    {
        return response()->json(
            $student->load('department')
        );
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')
                    ->ignore($student->id),
            ],
            'course' => 'required',
            'year_level' => 'required|integer',
        ]);

        $student->update($data);

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student,
        ]);
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully',
        ]);
    }
}