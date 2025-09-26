<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\User;
use App\Models\Program;
use Illuminate\Http\Request;

class InstructorAdminController extends Controller
{
    public function index()
    {
        $instructors = Instructor::with('user', 'programs')->latest()->get();
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        $users = User::where('is_admin', false)->whereDoesntHave('instructor')->get();
        $programs = Program::all();
        return view('admin.instructors.create', compact('users', 'programs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'bio' => 'nullable|string',
            'specialties' => 'nullable|string',
            'experience_years' => 'nullable|integer',
            'programs' => 'array'
        ]);

        $instructor = Instructor::create($data);
        
        if ($request->programs) {
            $instructor->programs()->sync($request->programs);
        }

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor created successfully!');
    }

    public function edit(Instructor $instructor)
    {
        $programs = Program::all();
        return view('admin.instructors.edit', compact('instructor', 'programs'));
    }

    public function update(Request $request, Instructor $instructor)
    {
        $data = $request->validate([
            'bio' => 'nullable|string',
            'specialties' => 'nullable|string',
            'experience_years' => 'nullable|integer',
            'programs' => 'array'
        ]);

        // If only programs are being updated (from modal)
        if ($request->has('programs') && count($request->all()) <= 3) {
            $instructor->programs()->sync($request->programs ?? []);
            return back()->with('success', 'Programs updated successfully!');
        }

        $instructor->update($data);
        
        if ($request->has('programs')) {
            $instructor->programs()->sync($request->programs);
        }

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor updated successfully!');
    }

    public function applications()
    {
        $applications = \App\Models\InstructorApplication::with('user')->latest()->get();
        return view('admin.applications.index', compact('applications'));
    }

    public function approveApplication(Request $request, \App\Models\InstructorApplication $application)
    {
        $request->validate([
            'programs' => 'required|array|min:1',
            'programs.*' => 'exists:programs,id'
        ]);

        $application->update(['status' => 'approved']);
        
        // Create instructor record
        $instructor = \App\Models\Instructor::create([
            'user_id' => $application->user_id,
            'bio' => $application->bio,
            'specialties' => $application->specialties,
            'experience_years' => 0
        ]);
        
        // Assign programs
        $instructor->programs()->sync($request->programs);
        
        return back()->with('success', 'Application approved, instructor created, and programs assigned!');
    }

    public function scheduleInterview(Request $request, \App\Models\InstructorApplication $application)
    {
        $data = $request->validate([
            'interview_date' => 'required|date',
            'interview_location' => 'required|string',
            'interview_notes' => 'nullable|string'
        ]);

        $application->update([
            'status' => 'interview_scheduled',
            'interview_date' => $data['interview_date'],
            'interview_location' => $data['interview_location'],
            'interview_notes' => $data['interview_notes']
        ]);

        $application->refresh();

        \Illuminate\Support\Facades\Mail::to($application->user->email)
            ->send(new \App\Mail\InterviewScheduled($application));

        return back()->with('success', 'Interview scheduled and email sent!');
    }

    public function rejectApplication(\App\Models\InstructorApplication $application)
    {
        $application->update(['status' => 'rejected']);
        return back()->with('success', 'Application rejected.');
    }
}