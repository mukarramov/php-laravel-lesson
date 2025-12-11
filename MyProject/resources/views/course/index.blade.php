<h2>Courses</h2>

<ul>
@foreach ($courses as $course)
    <li>
        <a href="{{ route('courses.users', $course->id) }}">
            {{ $course->name }}
        </a>
    </li>
@endforeach
</ul>
