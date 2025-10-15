<h1>Edit User</h1>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Name:</label>
    <input type="text" name="name" value="{{ $user->name }}" required><br><br>

    <label for="adress">Address:</label>
    <input type="text" name="adress" value="{{ $user->adress }}" required><br><br>

    <label for="tell">Phone:</label>
    <input type="text" name="tell" value="{{ $user->tell }}" required><br><br>

    <button type="submit">Update</button>
</form>