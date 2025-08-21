<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // Sorting logic
        $sortBy = $request->get('sort_by', 'sid');
        $sortOrder = $request->get('sort_order', 'asc');

        // Search logic for multiple fields
        $searchFname = $request->get('search_fname');
        $searchLname = $request->get('search_lname');
        $searchBirthplace = $request->get('search_birthplace');
        $searchBirthDate = $request->get('search_birthDate');

        $query = Student::orderBy($sortBy, $sortOrder);

        $query->where(function ($query) use ($searchFname, $searchLname, $searchBirthplace, $searchBirthDate) {
            if ($searchFname) {
                $query->orWhere('fname', 'like', '%' . $searchFname . '%');
            }
            if ($searchLname) {
                $query->orWhere('lname', 'like', '%' . $searchLname . '%');
            }
            if ($searchBirthplace) {
                $query->orWhere('birthplace', 'like', '%' . $searchBirthplace . '%');
            }
            if ($searchBirthDate) {
                // For date, let's assume an exact match is better than LIKE
                $query->orWhere('birthDate', '=', $searchBirthDate);
            }
        });

        // Pagination logic
        $students = $query->paginate(5);

        return view('students.index', compact('students', 'sortBy', 'sortOrder', 'searchFname', 'searchLname', 'searchBirthplace', 'searchBirthDate'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        // Validation (important in Laravel)
        $request->validate([
            'fname' => 'required|string|max:100',
            'lname' => 'required|string|max:100',
            'birthplace' => 'required|string|max:100',
            'birthDate' => 'required|date',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        // Validation
        $request->validate([
            'fname' => 'required|string|max:100',
            'lname' => 'required|string|max:100',
            'birthplace' => 'required|string|max:100',
            'birthDate' => 'required|date',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }

public function apiIndex(Request $request)
    {
        $sortBy = $request->get('sort_by', 'sid');
        $sortOrder = $request->get('sort_order', 'asc');
        $search = $request->get('search');
        $perPage = $request->get('per_page', 5);

        $query = Student::orderBy($sortBy, $sortOrder);

        if ($search) {
            $query->where('fname', 'like', '%' . $search . '%')
                  ->orWhere('lname', 'like', '%' . $search . '%')
                  ->orWhere('birthplace', 'like', '%' . $search . '%');
        }

        $students = $query->paginate($perPage);

        return response()->json($students);
    }

    /**
     * Store a new student via API.
     */
    public function apiStore(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:100',
            'lname' => 'required|string|max:100',
            'birthplace' => 'required|string|max:100',
            'birthDate' => 'required|date',
        ]);

        $student = Student::create($request->all());

        return response()->json(['success' => true, 'student' => $student], 201);
    }

    /**
     * Update an existing student via API.
     */
    public function apiUpdate(Request $request, Student $student)
    {
        $request->validate([
            'fname' => 'required|string|max:100',
            'lname' => 'required|string|max:100',
            'birthplace' => 'required|string|max:100',
            'birthDate' => 'required|date',
        ]);

        $student->update($request->all());

        return response()->json(['success' => true, 'student' => $student]);
    }

    /**
     * Delete a student via API.
     */
    public function apiDestroy(Student $student)
    {
        $student->delete();

        return response()->json(['success' => true, 'message' => 'Student deleted successfully.']);
    }
}