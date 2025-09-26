<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramAdminController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:programs',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'age_range' => 'nullable|string',
            'duration' => 'nullable|string',
            'icon' => 'nullable|string'
        ]);

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program created successfully!');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:programs,slug,' . $program->id,
            'description' => 'required|string',
            'price' => 'required|numeric',
            'age_range' => 'nullable|string',
            'duration' => 'nullable|string',
            'icon' => 'nullable|string'
        ]);

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program updated successfully!');
    }
}