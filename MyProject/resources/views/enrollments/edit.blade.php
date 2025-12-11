@extends('layouts.app')

@section('content')
<h2>Enroll {{ $student->name }} in Courses</h2>

<form action="{{ route('students.courses.update', $student) }}" method="POST">
    @csrf

    <select name="courses[]" multiple size="8">
        @foreach($courses as $course)
            <option value="{{ $course->id }}"
                @if($student->courses->contains($course->id)) selected @endif>
                {{ $course->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Save</button>
</form>
@endsection
