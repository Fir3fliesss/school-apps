<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schoolClasses = SchoolClass::with('students')->get();
        return view('students.create', compact('schoolClasses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:students',
            'name' => 'required',
            'school_class_id' => 'required|exists:school_classes,id',
            'tanggal_lahir' => 'required|date',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:students'
        ]);
        Student::create($request->all());
        return redirect('/students')->with('success', 'Data siswa berhasil ditambahkan');
    }

    /**m
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.index', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $classes = SchoolClass::all();
        return view('students.edit', compact('student', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nik' => 'required',
            'name' => 'required',
            'school_class_id' => 'required|exists:school_classes,id',
            'tanggal_lahir' => 'required|date',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|email'
        ]);
        $student->update($request->all());;
        return redirect('/students')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('students')->with('success', 'Data siswa berhasil dihapus!');
    }
}
