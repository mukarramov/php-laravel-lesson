<h1>All Courses</h1>

<a href="{{ route('courses.create') }}">Add Course</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Discription</th>
    </tr>

    @foreach ($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->discription }}</td>

            <!-- Edit Button -->
            <td>
                <a href="{{ route('courses.edit', $course->id) }}">
                    <button>Edit</button>
                </a>
            </td>

            <!-- Delete Button -->
            <td>
                <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>