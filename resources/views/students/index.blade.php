@extends('layouts.app')

@section('content')

    <h2 class="mb-3">Students List</h2>

    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
        Add New Student
    </a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>S.N</th>
                <th>Name</th>
                <th>Course</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $index => $student)
                <tr>
                    <td>{{ $students->firstItem() + $index }}</td>
                    <td>{{ $student->student_name }}</td>
                    <td>{{ $student->student_course }}</td>
                    <td>{{ $student->phone ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $students->links() }}
    </div>

    <!-- TRASHED STUDENTS TABLE -->

    @if (isset($trashedStudents) && $trashedStudents->count())
        <hr>

        <h2 class="mb-3 text-danger">Trashed Students</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>S.N</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($trashedStudents as $index => $student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $student->student_name }}</td>
                        <td>{{ $student->student_course }}</td>
                        <td>{{ $student->phone ?? 'N/A' }}</td>
                        <td>
                            <!-- Restore -->
                            <form action="{{ route('students.restore', $student->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                <button class="btn btn-sm btn-success" onclick="return confirm('Restore this student?')">
                                    Restore
                                </button>
                            </form>

                            <!-- Permanent Delete -->
                            <form action="{{ route('students.trash', $student->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('This will permanently delete the student!')">
                                    Delete Permanently
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endsection
