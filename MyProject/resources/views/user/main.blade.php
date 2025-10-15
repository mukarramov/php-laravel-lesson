<h1>All Students</h1>

<a href="{{ route('users.create') }}">Add User</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Tell</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

    @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->tell }}</td>

            <!-- Edit Button -->
            <td>
                <a href="{{ route('users.edit', $user->id) }}">
                    <button>Edit</button>
                </a>
            </td>

            <!-- Delete Button -->
            <td>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>