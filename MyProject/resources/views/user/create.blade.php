<h1>Create New User</h1>

<form action="{{ route('users.store') }}" method="POST">
    @csrf

    <label for="name">Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="adress">Address:</label>
    <input type="text" name="adress" required><br><br>

    <label for="tell">Phone:</label>
    <input type="text" name="tell" required><br><br>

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