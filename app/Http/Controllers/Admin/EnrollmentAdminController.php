<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Mail\EnrollmentStatusUpdated;
use Illuminate\Support\Facades\Mail;

class EnrollmentAdminController extends Controller
{
    public function dashboard()
    {
        $totalEnrollments = Enrollment::count();
        $pendingEnrollments = Enrollment::where('status', 'pending')->count();
        $approvedEnrollments = Enrollment::where('status', 'approved')->count();
        $paidEnrollments = Enrollment::where('status', 'paid')->count();
        
        return view('admin.dashboard', compact('totalEnrollments', 'pendingEnrollments', 'approvedEnrollments', 'paidEnrollments'));
    }

    public function index()
    {
        $enrollments = Enrollment::with(['program', 'user'])->latest()->get();
        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function updateStatus(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $enrollment->update(['status' => $request->status]);

        Mail::to($enrollment->user->email)->send(new EnrollmentStatusUpdated($enrollment));

        return back()->with('success', 'Enrollment status updated and parent notified!');
    }
}