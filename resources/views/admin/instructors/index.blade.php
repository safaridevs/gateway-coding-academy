<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Instructors
            </h2>
            <a href="{{ route('admin.instructors.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Add New Instructor
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instructor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Programs</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Experience</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($instructors as $instructor)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $instructor->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $instructor->user->email }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($instructor->programs as $program)
                                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">{{ $program->title }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $instructor->experience?? 0 }} years</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.instructors.edit', $instructor) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                        <button onclick="managePrograms({{ $instructor->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Manage Programs</button>
                                        <button onclick="viewDetails({{ $instructor->id }})" class="text-green-600 hover:text-green-900">View Details</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manage Programs Modal -->
    <div id="programsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-md w-full">
                <form id="programsForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Manage Programs</h3>
                            <button type="button" onclick="closeProgramsModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assigned Programs</label>
                            <div class="space-y-2 max-h-40 overflow-y-auto" id="programsList">
                                @foreach(\App\Models\Program::all() as $program)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="programs[]" value="{{ $program->id }}" class="mr-2">
                                        <span class="text-sm">{{ $program->title }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Update Programs</button>
                            <button type="button" onclick="closeProgramsModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Instructor Details Modal -->
    <div id="detailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-2xl w-full max-h-96 overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Instructor Details</h3>
                        <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
                    </div>
                    <div id="instructorDetails"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const instructors = @json($instructors);

        function managePrograms(id) {
            const instructor = instructors.find(i => i.id === id);
            document.getElementById('programsForm').action = `/admin/instructors/${id}`;

            // Reset checkboxes
            document.querySelectorAll('#programsList input[type="checkbox"]').forEach(cb => cb.checked = false);

            // Check assigned programs
            instructor.programs.forEach(program => {
                const checkbox = document.querySelector(`#programsList input[value="${program.id}"]`);
                if (checkbox) checkbox.checked = true;
            });

            document.getElementById('programsModal').classList.remove('hidden');
        }

        function closeProgramsModal() {
            document.getElementById('programsModal').classList.add('hidden');
        }

        function viewDetails(id) {
            const instructor = instructors.find(i => i.id === id);
            document.getElementById('instructorDetails').innerHTML = `
                <div class="space-y-4">
                    <div><strong>Name:</strong> ${instructor.user.name}</div>
                    <div><strong>Email:</strong> ${instructor.user.email}</div>
                    <div><strong>Bio:</strong><br>${instructor.bio || 'Not provided'}</div>
                    <div><strong>Specialties:</strong><br>${instructor.specialties || 'Not provided'}</div>
                    <div><strong>Experience:</strong> ${instructor.experience || 0} years</div>
                    <div><strong>Programs:</strong><br>${instructor.programs.map(p => p.title).join(', ') || 'None assigned'}</div>
                </div>
            `;
            document.getElementById('detailsModal').classList.remove('hidden');
        }

        function closeDetailsModal() {
            document.getElementById('detailsModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
