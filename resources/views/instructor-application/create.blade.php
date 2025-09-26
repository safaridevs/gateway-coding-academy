<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Apply to be an Instructor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($existingApplication)
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h4 class="font-medium text-blue-900">Application Status: {{ ucfirst($existingApplication->status) }}</h4>
                            @if($existingApplication->status === 'pending')
                                <p class="text-blue-800 text-sm">Your application is under review. You can update it below.</p>
                            @elseif($existingApplication->status === 'approved')
                                <p class="text-blue-800 text-sm">Congratulations! Your application has been approved.</p>
                            @else
                                <p class="text-blue-800 text-sm">Your application was not approved. You can reapply below.</p>
                            @endif
                        </div>
                    @endif

                    <form method="POST" action="{{ route('instructor.apply.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="full_name" value="{{ old('full_name', $existingApplication->full_name ?? '') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $existingApplication->phone ?? '') }}" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea name="bio" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Tell us about yourself..." required>{{ old('bio', $existingApplication->bio ?? '') }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Teaching Experience</label>
                            <textarea name="experience" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Describe your teaching or relevant experience..." required>{{ old('experience', $existingApplication->experience ?? '') }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Specialties</label>
                            <textarea name="specialties" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="What programming languages or technologies do you specialize in?" required>{{ old('specialties', $existingApplication->specialties ?? '') }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Resume (PDF, DOC, DOCX)</label>
                            <input type="file" name="resume" accept=".pdf,.doc,.docx" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            @if($existingApplication && $existingApplication->resume_path)
                                <p class="text-sm text-gray-500 mt-1">Current resume: <a href="{{ asset('storage/' . $existingApplication->resume_path) }}" target="_blank" class="text-blue-600 hover:underline">View</a></p>
                            @endif
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                                {{ $existingApplication ? 'Update Application' : 'Submit Application' }}
                            </button>
                            <a href="{{ route('dashboard') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                                Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>