<h2>Assign "{{ $course->name }}" to Student</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<ul>
    @foreach ($students as $student)
        <li>
            {{ $student->name }}
            <form action="{{ route('courses.assign', ['course' => $course->id, 'student' => $student->id]) }}" method="POST"
                style="display:inline;">
                @csrf
                <button type="submit">Assign</button>
            </form>
        </li>
    @endforeach
</ul>