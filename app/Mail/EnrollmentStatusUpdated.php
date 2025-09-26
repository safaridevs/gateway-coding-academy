<?php

namespace App\Mail;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnrollmentStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enrollment $enrollment)
    {
    }

    public function build()
    {
        return $this->subject('Enrollment Status Update - ' . $this->enrollment->program->name)
                    ->view('emails.enrollment-status-updated');
    }
}