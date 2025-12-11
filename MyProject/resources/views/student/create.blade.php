<h1>Create New Student</h1>

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <label for="name">Name:</label>
    <input type="text" name="name" required><br><br>
    <label for="age">Age:</label>
    <input type="number" name="age" required><br><br>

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