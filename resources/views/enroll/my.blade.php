<x-app-layout>
  <div class="max-w-5xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-6">📚 My Enrollments</h1>

    @if($enrollments->isEmpty())
      <p class="text-gray-600">You haven’t enrolled in any programs yet.</p>
    @else
      <div class="space-y-4">
        @foreach($enrollments as $enroll)
          <div class="p-4 bg-white border rounded-lg shadow">
            <h2 class="text-xl font-semibold">{{ $enroll->program->title }}</h2>
            <p>👦 Student: {{ $enroll->student_name }} (Age: {{ $enroll->age ?? 'N/A' }})</p>
            <p>Status: <span class="font-medium">{{ ucfirst($enroll->status) }}</span>
            @if($enroll->status === 'approved')
              <a href="{{ route('enroll.payment', $enroll) }}" class="ml-2 bg-green-600 text-white px-3 py-1 text-sm rounded hover:bg-green-700">
                Pay Now
              </a>
            @endif
            </p>
            <p class="text-sm text-gray-500">Enrolled on {{ $enroll->created_at->format('M d, Y') }}</p>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-app-layout>
