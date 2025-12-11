<h2>All Courses</h2>

<div style="margin-bottom: 15px;">
    <a href="{{ route('courses.create') }}">Add Course</a>
</div>

<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>
                    <a href="{{ route('courses.users', $course->id) }}">
                        {{ $course->name }}
                    </a>
                </td>
                <td>{{ $course->description }}</td>
                <td>
                    <a href="{{ route('courses.edit', $course->id) }}">
                        <button>Edit</button>
                    </a>

                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center;">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
