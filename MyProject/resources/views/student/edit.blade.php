<h1>Edit Student</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Name:</label>
    <input type="text" name="name" value="{{ $student->name }}" required><br><br>

    <label for="age">Age:</label>
    <input type="number" name="age" value="{{ $student->age }}" required><br><br>

    <button type="submit">Update</button>
</form>