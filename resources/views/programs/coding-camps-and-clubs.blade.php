@extends('layouts.public')

@section('content')
<section class="relative py-16 bg-gradient-to-r from-yellow-400 via-orange-400 to-red-500 text-white">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <div class="text-6xl mb-4">🧩</div>
    <h1 class="text-4xl sm:text-5xl font-bold">Coding Camps & Clubs</h1>
    <p class="mt-4 text-lg max-w-2xl mx-auto">Weekend sprints and after-school clubs packed with puzzles and fun.</p>
  </div>
</section>

<section class="py-12 max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-10">
  <div>
    <h2 class="text-2xl font-bold text-yellow-700 mb-4">Program Overview</h2>
    <p class="mb-6 text-slate-700">Perfect for students who want a shorter burst of coding fun, these camps and clubs bring kids together to solve challenges, build mini-projects, and collaborate.</p>
    <ul class="space-y-3">
      <li>👦 <strong>Age Range:</strong> 8–16</li>
      <li>⏱️ <strong>Duration:</strong> 1–2 day sprints</li>
      <li>📅 <strong>Next Cohort:</strong> Jan 2026</li>
      <li>🏆 <strong>Capstone Project:</strong> Team Challenge</li>
    </ul>
  </div>
  <div class="bg-white rounded-3xl shadow-lg border p-6">
    <h3 class="text-xl font-semibold text-yellow-600 mb-4">Why Families Love This Course</h3>
    <ul class="space-y-3 text-slate-700">
      <li>✅ Short but impactful bursts of coding</li>
      <li>✅ Social, fun, and team-oriented</li>
      <li>✅ Great introduction to see if coding sparks joy</li>
    </ul>
  </div>
</section>

@include('partials.enroll-form', ['slug' => 'coding-camps-and-clubs', 'color' => 'yellow'])
@endsection
