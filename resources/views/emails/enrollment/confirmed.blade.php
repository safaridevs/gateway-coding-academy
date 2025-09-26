@component('mail::message')
<div style="text-align:center; margin-bottom:20px;">
  <img src="https://gatewaycodingacademy.com/wp-content/uploads/2023/04/GCA-183x182.png" alt="Gateway Coding Academy" style="height:60px;">
</div>
# 🎉 Enrollment Confirmed!

Hello {{ $enrollment->user->name }},

Thank you for enrolling **{{ $enrollment->student_name }}** in **{{ $enrollment->program->title }}**.

### Program Details
- 👦 Student: {{ $enrollment->student_name }} (Age: {{ $enrollment->age ?? 'N/A' }})
- 📚 Program: {{ $enrollment->program->title }}
- ⏱ Duration: {{ $enrollment->program->duration ?? 'See schedule' }}
- 🏆 Capstone: {{ $enrollment->program->capstone ?? 'Included' }}

We’ll contact you soon with next steps.

Thanks,
**Gateway Coding Academy**
@endcomponent
