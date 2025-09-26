<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Mail\EnrollmentConfirmed;
use App\Mail\NewEnrollmentNotification;
use Illuminate\Support\Facades\Mail;

class EnrollmentController extends Controller
{
    // ✅ Homepage: show all programs
    public function index()
    {
        $programs = Program::all();
        return view('welcome', compact('programs'));
    }

    // ✅ Enrollment form for one program
    public function create($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        return view('enroll.create', compact('program'));
    }

    // ✅ Save enrollment to database
   public function store(Request $request, $slug)
{
// dd($request, $slug);
    $program = Program::where('slug', $slug)->firstOrFail();

    $data = $request->validate([
        'student_name' => 'required|string|max:255',
        'age'          => 'nullable|string|max:20',
        'notes'        => 'nullable|string',
    ]);

    $enrollment =Enrollment::create([
        'user_id'      => auth()->id(),
        'program_id'   => $program->id,
        'student_name' => $data['student_name'],
        'age'          => $data['age'] ?? null,
        'notes'        => $data['notes'] ?? null,
        'status'       => 'pending',
    ]);
// Send confirmation to parent
Mail::to($enrollment->user->email)->queue(new EnrollmentConfirmed($enrollment));
Mail::to('admin@gatewaycodingacademy.com')->queue(new NewEnrollmentNotification($enrollment));


// Send notification to admin (you)
// Mail::to('admin@gatewaycodingacademy.com')->send(new NewEnrollmentNotification($enrollment));
    return redirect()->route('enroll.success', $program->slug)
        ->with('success', '🎉 Enrollment submitted successfully!');
}


    // ✅ Success page after enrollment
    public function success($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();

        return view('enroll.success', compact('program'));
    }

    public function myEnrollments()
    {
        $enrollments = Enrollment::with('program')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('enroll.my', compact('enrollments'));
    }

    public function dashboard()
    {
        $enrollments = Enrollment::with('program')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
            
        $programs = Program::all();
        $hasUnpaidEnrollments = $enrollments->whereIn('status', ['approved'])->isNotEmpty();
        
        return view('dashboard', compact('programs', 'enrollments', 'hasUnpaidEnrollments'));
    }

    public function payment(Enrollment $enrollment)
    {
        if ($enrollment->user_id !== auth()->id() || $enrollment->status !== 'approved') {
            abort(403);
        }
        
        return view('enroll.payment', compact('enrollment'));
    }

    public function processPayment(Request $request, Enrollment $enrollment)
    {
        if ($enrollment->user_id !== auth()->id() || $enrollment->status !== 'approved') {
            abort(403);
        }

        $paymentMethod = $request->payment_method;
        
        if ($paymentMethod === 'stripe') {
            // Process Stripe payment
            $enrollment->update([
                'status' => 'paid',
                'payment_method' => 'stripe',
                'payment_date' => now()
            ]);
            $message = 'Payment successful via Stripe!';
        } else {
            // Cash payment - mark as pending cash payment
            $enrollment->update([
                'status' => 'pending_cash_payment',
                'payment_method' => 'cash'
            ]);
            $message = 'Cash payment registered. Please visit our office to complete payment.';
        }
        
        return redirect()->route('dashboard')->with('success', $message);
    }
}
