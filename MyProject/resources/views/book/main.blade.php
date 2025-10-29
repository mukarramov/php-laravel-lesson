<h1>All Books</h1>

<a href="{{ route('books.create') }}">Add Book</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
    </tr>

    @foreach ($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->name }}</td>

            <!-- Edit Button -->
            <td>
                <a href="{{ route('books.edit', $book->id) }}">
                    <button>Edit</button>
                </a>
            </td>

            <!-- Delete Button -->
            <td>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>