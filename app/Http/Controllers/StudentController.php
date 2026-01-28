<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::with('jurusan')
        ->when($search, function($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
            ->orWhere('nisn', 'like', "%{$search}$")
            ->orWhereHas('jurusan', function (Builder $query) use ($search) {
                $query->where('nama_jurusan', 'like', "%{$search}%");
            });
        })->paginate(10);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = Jurusan::all();
        return view('students.create', compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|string|max:10',
            'umur' => 'required|numeric|min:1',
            'alamat' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusans,id'
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $jurusans = Jurusan::all();
        return view('students.edit', compact('student', 'jurusans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|string|max:10',
            'umur' => 'required|numeric|min:1',
            'alamat' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusans,id'
        ]);

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}

