<?php

namespace App\Http\Controllers;

use App\Models\InstructorApplication;
use Illuminate\Http\Request;

class InstructorApplicationController extends Controller
{
    public function create()
    {
        $existingApplication = InstructorApplication::where('user_id', auth()->id())->first();
        return view('instructor-application.create', compact('existingApplication'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'bio' => 'required|string',
            'experience_years' => 'required|string',
            'specialties' => 'required|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048'
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        InstructorApplication::updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        return redirect()->route('dashboard')->with('success', 'Application submitted successfully!');
    }
}
