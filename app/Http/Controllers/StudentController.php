<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StudentRequest;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(5);
        $trashedStudents = Student::onlyTrashed()->latest()->get();

        return view('students.index', compact('students', 'trashedStudents'));
    }

    public function create()
    {
        // Show create form
        return view('students.create');
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        // Photo upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['photo'] = $filename;
        }

        Student::create($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    public function show(string $id)
    {
        $student = Student::findOrFail($id);

        return view('students.show', compact('student'));
    }

    public function edit(string $id)
    {
        // Show edit form
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    public function update(StudentRequest $request, string $id)
    {
        // Update student data
        $student = Student::findOrFail($id);
        $data = $request->validated();

        // Photo update
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['photo'] = $filename;
        }

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(string $id)
    {
        // Soft delete
        $student = Student::findOrFail($id);

        if ($student->photo && file_exists(public_path('uploads/' . $student->photo))) {
            unlink(public_path('uploads/' . $student->photo));
        }

        $student->delete();//soft delete

        return redirect()
            ->route('students.index')
            ->with('success', 'Student soft deleted successfully!');
    }

    // Permanently delete
    public function trash($id)
    {
        $student = Student::withTrashed()->findOrFail($id);
        $student->forceDelete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student permanently deleted!');
    }

    public function restore($id)
    {
        Student::withTrashed()->findOrFail($id)->restore();
         //we can also use onlyTrashed it retrive only trashed record
        return redirect()
            ->route('students.index')
            ->with('success', 'Student restored successfully!');
    }
}

