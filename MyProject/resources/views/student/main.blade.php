<h1>All Students</h1>

<a href="{{ route('students.create') }}">Add Student</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Courses</th>
        <th>Actions</th>
    </tr>

    @foreach ($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->age }}</td>

            <td>
                @if($student->courses->isEmpty())
                    No Courses
                @else
                    @foreach ($student->courses as $course)
                        {{ $course->name }}<br>
                    @endforeach
                @endif
            </td>

            <td>
                <a href="{{ route('students.edit', $student->id) }}">
                    <button>Edit</button>
                </a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block"
                    onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
