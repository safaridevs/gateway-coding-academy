<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    // Show all programs (admin list)
    public function index()
    {

        $programs = Program::latest()->paginate(10);
        return view('welcome', compact('programs'));
    }

    // Show form to create program
    public function create()
    {
        return view('programs.create');
    }

    // Store program in DB
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'duration_weeks' => 'required|integer',
            'age_range' => 'nullable|string|max:50',
            'price' => 'nullable|numeric',
        ]);

        $data['slug'] = Str::slug($data['title']);

        Program::create($data);

        return redirect()->route('programs.index')->with('success', 'Program created successfully 🎉');
    }

    // Show single program (admin view)
    public function show(Program $program)
    {

        return view('programs.show', compact('program'));
    }

    // Show edit form
    public function edit(Program $program)
    {
        return view('programs.edit', compact('program'));
    }

    // Update program
    public function update(Request $request, Program $program)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'duration_weeks' => 'required|integer',
            'age_range' => 'nullable|string|max:50',
            'price' => 'nullable|numeric',
        ]);

        $data['slug'] = Str::slug($data['title']);

        $program->update($data);

        return redirect()->route('programs.index')->with('success', 'Program updated successfully ✅');
    }

    // Delete program
    public function destroy(Program $program)
    {
        $program->delete();

        return redirect()->route('programs.index')->with('success', 'Program deleted 🗑️');
    }
}
