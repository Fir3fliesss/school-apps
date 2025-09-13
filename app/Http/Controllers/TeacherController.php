<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $teachers = \App\Models\Teacher::query()
            ->when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('bidang_studi', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('teachers.index', compact('teachers', 'search'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:teachers|max:255',
            'nama' => 'required|max:255',
            'email' => 'required|email|unique:teachers',
            'bidang_studi' => 'required|max:255',
        ]);

        Teacher::create($request->all());
        return redirect('/teachers')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function show(Teacher $teacher)
    {
        return view('teachers.index', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->update($request->all());
        return redirect('/teachers')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect('/teachers')->with('success', 'Data guru berhasil dihapus!');
    }

}
