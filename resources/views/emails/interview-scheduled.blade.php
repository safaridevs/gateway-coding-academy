<!DOCTYPE html>
<html>
<head>
    <title>Interview Invitation</title>
</head>
<body>
    <h2>Interview Invitation - Gateway Coding Academy</h2>
    
    <p>Dear {{ $application->full_name }},</p>
    
    <p>Thank you for your interest in joining our team at Gateway Coding Academy! We were impressed with your application and would like to invite you for an interview.</p>
    
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
        <h3>Interview Details:</h3>
        <ul>
            @if($application->interview_date)
            <li><strong>Date & Time:</strong> {{ $application->interview_date->format('l, F j, Y \a\t g:i A') }}</li>
            @endif
            @if($application->interview_location)
            <li><strong>Location:</strong> {{ $application->interview_location }}</li>
            @endif
        </ul>
    </div>
    
    @if($application->interview_notes)
        <p><strong>Additional Notes:</strong></p>
        <p>{{ $application->interview_notes }}</p>
    @endif
    
    <p>Please confirm your attendance by replying to this email. If you have any questions or need to reschedule, don't hesitate to contact us.</p>
    
    <p>We look forward to meeting you!</p>
    
    <p>Best regards,<br>
    The Gateway Coding Academy Team</p>
</body>
</html>