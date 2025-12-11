<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
      public function edit(Student $student)
    {
        $courses = Course::all();
        return view('enrollments.edit', compact('student', 'courses'));
    }

    public function update(Request $request, Student $student)
    {
        $student->courses()->sync($request->courses); // attach/detach smartly
        return back()->with('success', 'Courses updated successfully!');
    }
}
