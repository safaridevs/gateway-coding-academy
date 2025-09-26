<!DOCTYPE html>
<html>
<head>
    <title>Enrollment Status Update</title>
</head>
<body>
    <h2>Enrollment Status Update</h2>
    
    <p>Dear {{ $enrollment->user->name }},</p>
    
    <p>We have an update regarding your child's enrollment:</p>
    
    <ul>
        <li><strong>Student:</strong> {{ $enrollment->student_name }}</li>
        <li><strong>Program:</strong> {{ $enrollment->program->name }}</li>
        <li><strong>Status:</strong> {{ ucfirst($enrollment->status) }}</li>
    </ul>
    
    @if($enrollment->status === 'approved')
        <p>🎉 Great news! Your child's enrollment has been <strong>approved</strong>. We'll be in touch with further details soon.</p>
    @elseif($enrollment->status === 'rejected')
        <p>Unfortunately, we cannot approve this enrollment at this time. Please contact us for more information.</p>
    @endif
    
    <p>Best regards,<br>Gateway Coding Academy</p>
</body>
</html>