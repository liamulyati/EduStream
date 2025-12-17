<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Display a listing of classes.
     */
    public function index()
    {
        $classes = ClassModel::withCount('students')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        return view('teacher.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new class.
     */
    public function create()
    {
        return view('teacher.classes.create');
    }

    /**
     * Store a newly created class.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:classes,name',
            'grade_level' => 'required|integer|in:10,11,12',
        ]);

        ClassModel::create($validated);

        return redirect()
            ->route('teacher.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit($id)
    {
        $class = ClassModel::findOrFail($id);
        return view('teacher.classes.edit', compact('class'));
    }

    /**
     * Update the specified class.
     */
    public function update(Request $request, $id)
    {
        $class = ClassModel::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:classes,name,' . $id,
            'grade_level' => 'required|integer|in:10,11,12',
        ]);

        $class->update($validated);

        return redirect()
            ->route('teacher.classes.index')
            ->with('success', 'Kelas berhasil diperbarui!');
    }

    /**
     * Remove the specified class.
     */
    public function destroy($id)
    {
        $class = ClassModel::withCount('students')->findOrFail($id);

        // Prevent deletion if class has students
        if ($class->students_count > 0) {
            return back()->with('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa!');
        }

        $class->delete();

        return back()->with('success', 'Kelas berhasil dihapus!');
    }
}
