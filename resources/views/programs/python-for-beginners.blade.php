@extends('layouts.public')

@section('content')
  <section class="relative py-16 bg-gradient-to-r from-green-400 via-sky-400 to-indigo-500 text-white">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <div class="text-6xl mb-4">🐍</div>
      <h1 class="text-4xl sm:text-5xl font-bold">Python for Beginners</h1>
      <p class="mt-4 text-lg max-w-2xl mx-auto">Write your first programs, master variables, loops, and functions with playful mini-projects. Perfect for curious beginners!</p>
    </div>
  </section>

  <!-- Program Details -->
  <section class="py-12 max-w-5xl mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-10 items-start">
      <!-- Left: Info -->
      <div>
        <h2 class="text-2xl font-bold text-green-700 mb-4">Program Overview</h2>
        <p class="mb-6 text-slate-700 leading-relaxed">
          In this hands-on course, kids dive into the world of coding with Python — one of the most beginner-friendly and widely-used programming languages.
          Through fun, bite-sized projects, they’ll explore the basics of programming logic while gaining confidence to build and share their own creations.
        </p>

        <ul class="space-y-3 text-slate-700">
          <li>👦 <strong>Age Range:</strong> 9–14</li>
          <li>⏱️ <strong>Duration:</strong> 8 weeks • 2 hrs/week</li>
          <li>📅 <strong>Next Cohort:</strong> Oct 7, 2025</li>
          <li>🏆 <strong>Capstone Project:</strong> Build a Quiz Game</li>
        </ul>
      </div>

      <!-- Right: Fun Card -->
      <div class="bg-white rounded-3xl shadow-lg border p-6">
        <h3 class="text-xl font-semibold text-green-600 mb-4">Why Parents & Students Love This Course</h3>
        <ul class="space-y-3 text-slate-700">
          <li>✅ Beginner-friendly & joyful introduction to coding</li>
          <li>✅ Builds problem-solving skills through mini-projects</li>
          <li>✅ Encourages creativity & logical thinking</li>
          <li>✅ Creates a portfolio piece (Quiz Game!)</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Callout Banner -->
  <section class="bg-green-600 text-white py-10">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="text-3xl font-bold">Spots are limited — Enroll today!</h2>
      <p class="mt-2 text-white/90">Give your child the confidence to code and the joy of building projects they’ll love to share.</p>
    </div>
  </section>

  <!-- Enrollment Form -->
  <section class="py-16 max-w-3xl mx-auto px-6">
    <div class="bg-white rounded-3xl shadow-lg p-8">
      {{-- <h2 class="text-2xl font-bold text-green-700 mb-6 text-center">📝 Enrollment Form</h2> --}}

      @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">
          <ul class="list-disc pl-6">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @include('partials.enroll-form', ['slug' => 'web-development-basics', 'color' => 'indigo'])
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-slate-900 text-white py-6 text-center">
    <p>© {{ date('Y') }} Gateway Coding Academy. All rights reserved.</p>
  </footer>

</body>
</html>
