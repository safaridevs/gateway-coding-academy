<x-app-layout>
  <div class="max-w-2xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-6">Enroll in {{ $program->title }}</h1>

    <form action="{{ route('enroll.store', $program->slug) }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block font-semibold">Student Name</label>
        <input type="text" name="student_name" required class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block font-semibold">Age</label>
        <input type="text" name="age" class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block font-semibold">Parent/Guardian Name</label>
        <input type="text" name="parent_name" required class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block font-semibold">Email</label>
        <input type="email" name="email" required class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block font-semibold">Phone</label>
        <input type="text" name="phone" class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block font-semibold">Notes</label>
        <textarea name="notes" class="w-full border rounded-lg p-2"></textarea>
      </div>
      <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg">Submit Enrollment</button>
    </form>
  </div>
</x-app-layout>
