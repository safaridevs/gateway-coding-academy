@extends('layouts.public')

@section('content')
<section class="relative py-16 bg-gradient-to-r from-green-400 via-teal-400 to-cyan-500 text-white">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <div class="text-6xl mb-4">🤖</div>
    <h1 class="text-4xl sm:text-5xl font-bold">Robotics & Sensors</h1>
    <p class="mt-4 text-lg max-w-2xl mx-auto">Code motion, read sensors, and bring friendly robots to life.</p>
  </div>
</section>

<section class="py-12 max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-10">
  <div>
    <h2 class="text-2xl font-bold text-green-700 mb-4">Program Overview</h2>
    <p class="mb-6 text-slate-700">Kids will dive into hardware and coding, making robots move, detect obstacles, and interact with the world. Great for curious builders and tinkerers.</p>
    <ul class="space-y-3">
      <li>👦 <strong>Age Range:</strong> 9–15</li>
      <li>⏱️ <strong>Duration:</strong> 6 weeks • 2 hrs/week</li>
      <li>📅 <strong>Next Cohort:</strong> Nov 1, 2025</li>
      <li>🏆 <strong>Capstone Project:</strong> Line-Follower Bot</li>
    </ul>
  </div>
  <div class="bg-white rounded-3xl shadow-lg border p-6">
    <h3 class="text-xl font-semibold text-green-600 mb-4">Why Families Love This Course</h3>
    <ul class="space-y-3 text-slate-700">
      <li>✅ Combines coding + physical tinkering</li>
      <li>✅ Sparks engineering creativity</li>
      <li>✅ Inspires curiosity about STEM careers</li>
    </ul>
  </div>
</section>

@include('partials.enroll-form', ['slug' => 'robotics-and-sensors', 'color' => 'green'])
@endsection
