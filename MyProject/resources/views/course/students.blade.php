<h2>Assign "{{ $course->name }}" to Student</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr>
            <th>Id</th>
            <th>Student Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->name }}</td>
                <td>
                    <form action="{{ route('courses.assign', ['course' => $course->id, 'student' => $student->id]) }}" method="POST">
                        @csrf
                        <button type="submit">Assign</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" style="text-align: center;">No students found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
