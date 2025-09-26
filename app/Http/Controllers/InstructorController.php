<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function dashboard()
    {
        $instructor = auth()->user()->instructor;
        $programs = $instructor->programs;
        
        // Get all enrollments for instructor's programs
        $enrollments = \App\Models\Enrollment::whereIn('program_id', $programs->pluck('id'))
            ->whereIn('status', ['approved', 'paid'])
            ->with(['program', 'user'])
            ->latest()
            ->get();
            
        $messages = Message::where('receiver_id', auth()->id())
            ->with('sender')
            ->latest()
            ->take(10)
            ->get();
            
        return view('instructor.dashboard', compact('programs', 'messages', 'enrollments'));
    }

    public function messages()
    {
        $conversations = Message::where(function($query) {
                $query->where('sender_id', auth()->id())
                      ->orWhere('receiver_id', auth()->id());
            })
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->groupBy(function($message) {
                return $message->sender_id == auth()->id() 
                    ? $message->receiver_id 
                    : $message->sender_id;
            });

        return view('instructor.messages', compact('conversations'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string'
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);

        return back()->with('success', 'Message sent!');
    }
}