<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('course.main', compact('courses'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255'
        ]);

        Course::create($request->only(['name', 'description']));

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        return view('course.edit', compact('course'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        $course = Course::findOrFail($id);
        $course->update($request->only(['name', 'description']));

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    // 🟢 Show all students for a specific course
    public function showUsers(Course $course)
    {
        $students = Student::all();
        return view('course.students', compact('course', 'students'));
    }

    // 🟢 Assign the course to a student
    public function assignStudent(Course $course, Student $student)
    {
        $student->courses()->syncWithoutDetaching([$course->id]);
        return redirect()->back()->with('success', 'Course assigned to student successfully!');
    }
}
