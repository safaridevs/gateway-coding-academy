@extends('layouts.public')

@section('content')
<section class="relative py-16 bg-gradient-to-r from-pink-500 via-orange-400 to-yellow-400 text-white">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <div class="text-6xl mb-4">🎮</div>
    <h1 class="text-4xl sm:text-5xl font-bold">Game Development</h1>
    <p class="mt-4 text-lg max-w-2xl mx-auto">Build 2D arcade games and learn game loops, sprites, and scoring.</p>
  </div>
</section>

<section class="py-12 max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-10">
  <div>
    <h2 class="text-2xl font-bold text-pink-700 mb-4">Program Overview</h2>
    <p class="mb-6 text-slate-700">Students learn how games are structured, from loops to collisions, while creating their very own playable projects. Great for kids who love Minecraft, Roblox, or Scratch.</p>
    <ul class="space-y-3">
      <li>👦 <strong>Age Range:</strong> 10–16</li>
      <li>⏱️ <strong>Duration:</strong> 8 weeks • 2 hrs/week</li>
      <li>📅 <strong>Next Cohort:</strong> Nov 8, 2025</li>
      <li>🏆 <strong>Capstone Project:</strong> Platformer Game</li>
    </ul>
  </div>
  <div class="bg-white rounded-3xl shadow-lg border p-6">
    <h3 class="text-xl font-semibold text-pink-600 mb-4">Why Families Love This Course</h3>
    <ul class="space-y-3 text-slate-700">
      <li>✅ Engages kids who already love games</li>
      <li>✅ Teaches logic in a fun, playful context</li>
      <li>✅ Produces something to share with friends</li>
    </ul>
  </div>
</section>

@include('partials.enroll-form', ['slug' => 'game-development', 'color' => 'pink'])
@endsection
