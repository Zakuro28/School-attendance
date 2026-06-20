<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount('enrollments')->orderBy('name')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:school_classes,name',
        ]);

        SchoolClass::create(['name' => $request->name]);

        return redirect()->route('admin.classes.index')
                         ->with('success', "Class \"{$request->name}\" created.");
    }

    public function show(SchoolClass $schoolClass)
    {
        return redirect()->route('admin.classes.edit', $schoolClass);
    }

    public function edit(SchoolClass $schoolClass)
    {
        return view('admin.classes.edit', compact('schoolClass'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $request->validate([
            'name' => "required|string|max:255|unique:school_classes,name,{$schoolClass->id}",
        ]);

        $schoolClass->update(['name' => $request->name]);

        return redirect()->route('admin.classes.index')
                         ->with('success', "Class updated to \"{$request->name}\".");
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $name = $schoolClass->name;
        $schoolClass->delete();
        return redirect()->route('admin.classes.index')
                         ->with('success', "Class \"{$name}\" deleted.");
    }
}
