<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Instructor Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- My Programs & Students -->
            <div class="lg:col-span-2 space-y-6">
                <!-- My Programs -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">📚 My Programs</h3>
                        <div class="grid gap-4">
                            @foreach($programs as $program)
                            <div class="p-4 border rounded-lg">
                                <h4 class="font-medium">{{ $program->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $program->description }}</p>
                                <p class="text-xs text-gray-500 mt-2">{{ $program->age_range }} • {{ $program->duration }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Enrolled Students -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">👥 My Students</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Program</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Parent</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($enrollments as $enrollment)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $enrollment->student_name }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">{{ $enrollment->program->name }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">{{ $enrollment->user->name }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($enrollment->status === 'paid') bg-green-100 text-green-800
                                                @else bg-blue-100 text-blue-800 @endif">
                                                {{ ucfirst($enrollment->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            <button onclick="openMessageModal('{{ $enrollment->user->id }}', '{{ $enrollment->user->name }}')" class="text-blue-600 hover:text-blue-900">
                                                Message Parent
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-2 text-center text-gray-500">No students enrolled yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mini Inbox -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">💬 Messages</h3>
                        <a href="{{ route('instructor.messages') }}" class="text-blue-600 text-sm hover:underline">View All</a>
                    </div>
                    
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @forelse($messages as $message)
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="flex justify-between items-start mb-1">
                                <span class="font-medium text-sm">{{ $message->sender->name }}</span>
                                <span class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700">{{ Str::limit($message->message, 50) }}</p>
                        </div>
                        @empty
                        <p class="text-gray-500 text-sm">No messages yet</p>
                        @endforelse
                    </div>

                    <!-- Quick Message Form -->
                    <form method="POST" action="{{ route('instructor.sendMessage') }}" class="mt-4 space-y-2">
                        @csrf
                        <select name="receiver_id" class="w-full text-sm border rounded px-2 py-1" required>
                            <option value="">Select recipient...</option>
                            @foreach(\App\Models\User::where('is_admin', false)->whereDoesntHave('instructor')->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        <textarea name="message" placeholder="Type your message..." class="w-full text-sm border rounded px-2 py-1" rows="2" required></textarea>
                        <button type="submit" class="w-full bg-blue-600 text-white text-sm py-1 rounded hover:bg-blue-700">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openMessageModal(userId, userName) {
            document.querySelector('select[name="receiver_id"]').value = userId;
            document.querySelector('textarea[name="message"]').placeholder = `Message ${userName}...`;
            document.querySelector('textarea[name="message"]').focus();
        }
    </script>
</x-app-layout>