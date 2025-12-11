<h4>Courses:</h4>
<ul>
@foreach($student->courses as $course)
    <li>{{ $course->name }}</li>
@endforeach
</ul>
<a href="{{ route('students.courses.edit', $student) }}">Edit Courses</a>
