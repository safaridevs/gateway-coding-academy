@extends('layouts.public')

@section('content')
<section class="relative py-16 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <div class="text-6xl mb-4">☁️</div>
    <h1 class="text-4xl sm:text-5xl font-bold">Cloud & AI for Kids</h1>
    <p class="mt-4 text-lg max-w-2xl mx-auto">Explore AI basics, safe prompts, and deploy mini-apps to the cloud.</p>
  </div>
</section>

<section class="py-12 max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-10">
  <div>
    <h2 class="text-2xl font-bold text-purple-700 mb-4">Program Overview</h2>
    <p class="mb-6 text-slate-700">Kids will explore how cloud technology and artificial intelligence work in safe, age-appropriate ways. They’ll learn to train simple models and deploy apps online.</p>
    <ul class="space-y-3">
      <li>👦 <strong>Age Range:</strong> 11–16</li>
      <li>⏱️ <strong>Duration:</strong> 6 weeks • 2 hrs/week</li>
      <li>📅 <strong>Next Cohort:</strong> Dec 1, 2025</li>
      <li>🏆 <strong>Capstone Project:</strong> Chatbot Helper</li>
    </ul>
  </div>
  <div class="bg-white rounded-3xl shadow-lg border p-6">
    <h3 class="text-xl font-semibold text-purple-600 mb-4">Why Families Love This Course</h3>
    <ul class="space-y-3 text-slate-700">
      <li>✅ Introduces cutting-edge concepts safely</li>
      <li>✅ Builds curiosity about modern tech</li>
      <li>✅ Gives kids confidence to explore AI responsibly</li>
    </ul>
  </div>
</section>

@include('partials.enroll-form', ['slug' => 'cloud-and-ai-for-kids', 'color' => 'purple'])
@endsection
