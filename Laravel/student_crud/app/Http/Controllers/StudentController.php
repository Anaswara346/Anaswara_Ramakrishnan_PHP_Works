<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{

    // Display all students
    public function index(Request $request)
    {
        // $students = Student::all();
        $search = $request->search ?? '';

        $sort = $request->sort ?? 'id';

        $direction = $request->direction ?? 'asc';

        // Allow only these column for sorting

        $allowedSorts = ['id', 'name', 'course'];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction  = 'asc';
        }
        

        // $students = Student::where('name', 'LIKE', "%{$search}%") 
        //             ->orWhere('email', 'LIKE', "%{$search}%")
        //             ->paginate(5);


        $students = Student::where(function($query) use($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
        })
        ->orderBy($sort, $direction)
        ->paginate(5)
        ->withQueryString();

        return view('students.index', compact('students', 'search', 'sort', 'direction'));
    }
    // to display the create form
    public function create()
    {
        return view('students.create');
    }
    // to save the data
    public function store(Request $request)
    {
        // Validation

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:students,email',
            'course' => 'required|string|max:255',
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'course' => $request->course,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully!');
    }


    // TO show individual data
    public function show($id)
    {
        $student = Student::findOrFail($id);

        return view('students.show', compact('student'));
    }

    // edit  form display id the id is found
   public function edit($id)
   {
    $student = Student::findOrFail($id);

    return view('students.edit', compact('student'));
   }

    // Update the data and save
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'course' => 'required|string|max:255',
        ]);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'course' => $request->course,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }   

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()->route('students.index') 
            ->with('success', 'Student deleted successfully');

    }
    
}   
