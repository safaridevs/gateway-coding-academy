<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Parent Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Unpaid Enrollments Alert -->
                    @if($hasUnpaidEnrollments)
                    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <h4 class="text-yellow-800 font-semibold mb-2">⚠️ Payment Required</h4>
                        <p class="text-yellow-700 text-sm">You have approved enrollments that require payment before enrolling in new programs.</p>
                    </div>
                    @endif

                    <!-- My Enrollments Section -->
                    @if($enrollments->isNotEmpty())
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">📚 My Child's Enrollments</h3>
                        <div class="grid gap-4">
                            @foreach($enrollments as $enrollment)
                            <div class="p-4 bg-gray-50 border rounded-lg">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-semibold text-lg">{{ $enrollment->program->name }}</h4>
                                        <p class="text-gray-600">👦 Student: {{ $enrollment->student_name }}</p>
                                        <p class="text-sm text-gray-500">Enrolled: {{ $enrollment->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-3 py-1 text-sm rounded-full
                                            @if($enrollment->status === 'approved') bg-green-100 text-green-800
                                            @elseif($enrollment->status === 'rejected') bg-red-100 text-red-800
                                            @elseif($enrollment->status === 'paid') bg-blue-100 text-blue-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                        @if($enrollment->status === 'approved')
                                            <a href="{{ route('enroll.payment', $enrollment) }}" class="block mt-2 bg-green-600 text-white px-3 py-1 text-sm rounded hover:bg-green-700 text-center">
                                                Pay Now
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Instructor Application Section -->
                    @if(!auth()->user()->instructor && !auth()->user()->instructorApplication)
                    <div class="mb-8">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">🎓 Become an Instructor</h3>
                            <p class="text-gray-700 mb-4">Share your knowledge and inspire the next generation of coders. Apply to join our teaching team!</p>
                            <a href="{{ route('instructor.apply') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                Apply Now →
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Available Programs Section -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">🌟 Available Programs</h3>
                        @if($hasUnpaidEnrollments)
                            <p class="text-gray-600 mb-4">Complete payment for approved enrollments before enrolling in new programs.</p>
                        @endif
                        
                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($programs as $program)
                            <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-lg hover:-translate-y-1 transition transform {{ $hasUnpaidEnrollments ? 'opacity-50' : '' }}">
                                <div class="text-4xl">{{ $program->icon ?? '🎓' }}</div>
                                <h3 class="mt-3 font-semibold text-xl">{{ $program->name }}</h3>
                                <p class="mt-2 text-slate-700">{{ $program->description }}</p>
                                <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
                                    <li>{{ $program->age_range ?? 'All ages' }}</li>
                                    <li>{{ $program->duration ?? '8 weeks • 2 hrs/week' }}</li>
                                    <li>Price: ${{ $program->price ?? '299' }}</li>
                                </ul>
                                @if($hasUnpaidEnrollments)
                                    <button disabled class="mt-4 inline-flex items-center gap-2 bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed">
                                        Payment Required
                                    </button>
                                @else
                                    <a href="{{ route('programs.' . $program->slug) }}" class="mt-4 inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                        View Program →
                                    </a>
                                @endif
                            </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
