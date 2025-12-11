<h1>Edit Course</h1>

<form action="{{ route('course.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Name:</label>
    <input type="text" name="name" value="{{ $course->name }}" required><br><br>

    <label for="adress">Discription:</label>
    <input type="text" name="discription" value="{{ $course->discription }}" required><br><br>

    <button type="submit">Update</button>
</form>