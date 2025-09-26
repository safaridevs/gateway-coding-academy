<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Instructor: {{ $instructor->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.instructors.update', $instructor) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                            <input type="text" value="{{ $instructor->user->name }} ({{ $instructor->user->email }})" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea name="bio" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2">{{ old('bio', $instructor->bio) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Specialties</label>
                            <input type="text" name="specialties" value="{{ old('specialties', $instructor->specialties) }}" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Experience (Years)</label>
                            <input type="number" name="experience_years" value="{{ old('experience_years', $instructor->experience_years) }}" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assign Programs</label>
                            <div class="space-y-2">
                                @foreach($programs as $program)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="programs[]" value="{{ $program->id }}"
                                               @if($instructor->programs->contains($program->id)) checked @endif class="mr-2">
                                        <span>{{ $program->title }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                Update Instructor
                            </button>
                            <a href="{{ route('admin.instructors.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
