@extends('layouts.public')

@section('content')
<section class="relative py-16 bg-gradient-to-r from-sky-400 via-indigo-400 to-purple-500 text-white">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <div class="text-6xl mb-4">🌐</div>
    <h1 class="text-4xl sm:text-5xl font-bold">Web Development Basics</h1>
    <p class="mt-4 text-lg max-w-2xl mx-auto">Design colorful pages and add interactivity using HTML, CSS, and JavaScript.</p>
  </div>
</section>

<section class="py-12 max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-10">
  <div>
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">Program Overview</h2>
    <p class="mb-6 text-slate-700">Students explore how the web works by creating websites from scratch, learning HTML structure, CSS styling, and interactive JavaScript. By the end, they’ll have a personal website they can show off.</p>
    <ul class="space-y-3">
      <li>👦 <strong>Age Range:</strong> 10–16</li>
      <li>⏱️ <strong>Duration:</strong> 8 weeks • 2 hrs/week</li>
      <li>📅 <strong>Next Cohort:</strong> Oct 14, 2025</li>
      <li>🏆 <strong>Capstone Project:</strong> Personal Website</li>
    </ul>
  </div>
  <div class="bg-white rounded-3xl shadow-lg border p-6">
    <h3 class="text-xl font-semibold text-indigo-600 mb-4">Why Families Love This Course</h3>
    <ul class="space-y-3 text-slate-700">
      <li>✅ Instant gratification by seeing code in action</li>
      <li>✅ Teaches design + logic together</li>
      <li>✅ Builds independence through a personal portfolio</li>
    </ul>
  </div>
</section>

@include('partials.enroll-form', ['slug' => 'web-development-basics', 'color' => 'indigo'])
@endsection
