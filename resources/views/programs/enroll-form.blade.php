<section class="py-16 max-w-3xl mx-auto px-6">
  <div class="bg-white rounded-3xl shadow-lg p-8">
    <h2 class="text-2xl font-bold text-{{ $color }}-700 mb-6 text-center">📝 Enrollment Form</h2>

    <form action="{{ route('enroll.store', $slug) }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block font-semibold">Student Name</label>
        <input type="text" name="student_name" class="w-full border rounded-lg p-3" required>
      </div>
      <div>
        <label class="block font-semibold">Age</label>
        <input type="text" name="age" class="w-full border rounded-lg p-3">
      </div>
      <div>
        <label class="block font-semibold">Parent/Guardian Name</label>
        <input type="text" name="parent_name" class="w-full border rounded-lg p-3" required>
      </div>
      <div>
        <label class="block font-semibold">Email</label>
        <input type="email" name="email" class="w-full border rounded-lg p-3" required>
      </div>
      <div>
        <label class="block font-semibold">Phone</label>
        <input type="text" name="phone" class="w-full border rounded-lg p-3">
      </div>
      <div>
        <label class="block font-semibold">Notes</label>
        <textarea name="notes" class="w-full border rounded-lg p-3"></textarea>
      </div>
      <button type="submit" class="w-full bg-{{ $color }}-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-{{ $color }}-700">
        🎉 Enroll Now
      </button>
    </form>
  </div>
</section>
