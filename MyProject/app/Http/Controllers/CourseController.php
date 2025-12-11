<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses=Course::all();

        return view('course.main', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      return view('course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name'=>'required|string|max:255',
            'discription'=>'required|string|max:255'
        ]);
    Course::create([
        'name' => $request->name,
        'discription' => $request->discription,
    ]);

    return redirect('/courses')->with('success', 'Course created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      $course = Course::findOrFail($id);
     
     return view('course.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
        'name' => 'required|string|max:255',
        'age' => 'required|int',
    ]);

    $course = Course::findOrFail($id);
    $course->update($request->only(['name', 'discription']));

    return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $course = Course::findOrFail($id);
    $course->delete();

    return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    public function showUsers(Course $course)
    {
        $students = Student::all();
        return view('courses.students', compact('course', 'students'));
    }

    public function assignUser(Course $course, Student $students)
    {
        $students->courses()->syncWithoutDetaching([$course->id]);

        return redirect()->back()->with('success', 'Course assigned to student successfully!');
    }
}
