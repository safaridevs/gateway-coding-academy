@component('mail::message')
# 📥 New Enrollment Received

A new enrollment has been submitted.

### Details
- 👩 Parent: {{ $enrollment->user->name }} ({{ $enrollment->user->email }})
- 👦 Student: {{ $enrollment->student_name }} (Age: {{ $enrollment->age ?? 'N/A' }})
- 📚 Program: {{ $enrollment->program->title }}
- 📝 Notes: {{ $enrollment->notes ?? 'None' }}

Login to your dashboard to review and confirm.
@endcomponent
