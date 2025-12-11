<h1>Create New User</h1>

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <label for="name">Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="discription">Discription:</label>
    <input type="text" name="discription" required><br><br>

    <button type="submit">Save</button>
</form>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif