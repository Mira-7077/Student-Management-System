<h2>Edit Student</h2>

<form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    Name:
    <input type="text" name="student_name" value="{{ $student->student_name }}"><br><br>

    Course:
   
    <select name="student_course">
    <option value="BSc CSIT" {{ $student->student_course == 'BSc CSIT' ? 'selected' : '' }}>BSc CSIT</option>
    <option value="BCA" {{ $student->student_course == 'BCA' ? 'selected' : '' }}>BCA</option>
    <option value="BIT" {{ $student->student_course == 'BIT' ? 'selected' : '' }}>BIT</option>
</select><br>


    Phone:
    <input type="text" name="phone" value="{{ $student->phone }}"><br><br>

    <button type="submit">Update</button>
</form>

<a href="{{ route('students.index') }}">Back</a>
