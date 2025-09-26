<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Instructor Applications
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applicant</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specialties</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($applications as $application)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $application->full_name }}</div>
                                            <div class="text-sm text-gray-500">{{ $application->user->email }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $application->phone }}</td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ Str::limit($application->specialties, 50) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($application->status === 'approved') bg-green-100 text-green-800
                                            @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewApplication({{ $application->id }})" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                        @if($application->status === 'pending')
                                            <button onclick="scheduleInterview({{ $application->id }})" class="text-purple-600 hover:text-purple-900 mr-2">Schedule Interview</button>
                                            <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">Reject</button>
                                            </form>
                                        @elseif($application->status === 'interview_scheduled')
                                            <button onclick="approveApplication({{ $application->id }})" class="text-green-600 hover:text-green-900 mr-2">Approve</button>
                                            <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">Reject</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No applications found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Details Modal -->
    <div id="applicationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-2xl w-full max-h-96 overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Application Details</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
                    </div>
                    <div id="applicationContent"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interview Scheduling Modal -->
    <div id="interviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-md w-full">
                <form id="interviewForm" method="POST">
                    @csrf
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Schedule Interview</h3>
                            <button type="button" onclick="closeInterviewModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Interview Date & Time</label>
                                <input type="datetime-local" name="interview_date" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                                <input type="text" name="interview_location" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Office address or video call link" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                                <textarea name="interview_notes" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Any special instructions..."></textarea>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-6">
                            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">Schedule Interview</button>
                            <button type="button" onclick="closeInterviewModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div id="approvalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-md w-full">
                <form id="approvalForm" method="POST">
                    @csrf
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Approve Instructor</h3>
                            <button type="button" onclick="closeApprovalModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assign Programs</label>
                            <div class="space-y-2 max-h-40 overflow-y-auto">
                                @foreach(\App\Models\Program::all() as $program)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="programs[]" value="{{ $program->id }}" class="mr-2">
                                        <span class="text-sm">{{ $program->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Approve & Assign</button>
                            <button type="button" onclick="closeApprovalModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const applications = @json($applications);
        
        function viewApplication(id) {
            const app = applications.find(a => a.id === id);
            document.getElementById('applicationContent').innerHTML = `
                <div class="space-y-4">
                    <div><strong>Name:</strong> ${app.full_name}</div>
                    <div><strong>Email:</strong> ${app.user.email}</div>
                    <div><strong>Phone:</strong> ${app.phone}</div>
                    <div><strong>Bio:</strong><br>${app.bio}</div>
                    <div><strong>Experience:</strong><br>${app.experience}</div>
                    <div><strong>Specialties:</strong><br>${app.specialties}</div>
                    ${app.resume_path ? `<div><strong>Resume:</strong> <a href="/storage/${app.resume_path}" target="_blank" class="text-blue-600 hover:underline">View Resume</a></div>` : ''}
                </div>
            `;
            document.getElementById('applicationModal').classList.remove('hidden');
        }
        
        function closeModal() {
            document.getElementById('applicationModal').classList.add('hidden');
        }
        
        function scheduleInterview(id) {
            document.getElementById('interviewForm').action = `/admin/applications/${id}/interview`;
            document.getElementById('interviewModal').classList.remove('hidden');
        }
        
        function closeInterviewModal() {
            document.getElementById('interviewModal').classList.add('hidden');
        }
        
        function approveApplication(id) {
            document.getElementById('approvalForm').action = `/admin/applications/${id}/approve`;
            document.getElementById('approvalModal').classList.remove('hidden');
        }
        
        function closeApprovalModal() {
            document.getElementById('approvalModal').classList.add('hidden');
        }
    </script>
</x-app-layout>