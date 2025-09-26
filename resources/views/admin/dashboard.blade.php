<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">📊</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Enrollments</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $totalEnrollments }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">⏳</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pending</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $pendingEnrollments }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">✅</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Approved</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $approvedEnrollments }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">💰</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Paid</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $paidEnrollments }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('admin.enrollments.index') }}" class="flex items-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition">
                            <div class="flex-shrink-0">
                                <span class="text-2xl">📋</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-blue-900">Manage Enrollments</p>
                                <p class="text-xs text-blue-700">Review and update enrollment status</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.programs.index') }}" class="flex items-center p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition">
                            <div class="flex-shrink-0">
                                <span class="text-2xl">📚</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-900">Manage Programs</p>
                                <p class="text-xs text-green-700">Add or edit program details</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.applications.index') }}" class="flex items-center p-4 bg-orange-50 border border-orange-200 rounded-lg hover:bg-orange-100 transition">
                            <div class="flex-shrink-0">
                                <span class="text-2xl">📝</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-orange-900">Instructor Applications</p>
                                <p class="text-xs text-orange-700">Review and approve applications</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.instructors.index') }}" class="flex items-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition">
                            <div class="flex-shrink-0">
                                <span class="text-2xl">👩‍🏫</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-purple-900">Manage Instructors</p>
                                <p class="text-xs text-purple-700">Edit instructor details and programs</p>
                            </div>
                        </a>

                        <a href="#" class="flex items-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition">
                            <div class="flex-shrink-0">
                                <span class="text-2xl">📊</span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-purple-900">View Reports</p>
                                <p class="text-xs text-purple-700">Analytics and insights</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>