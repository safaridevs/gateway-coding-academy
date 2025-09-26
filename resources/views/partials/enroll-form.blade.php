<section class="py-16 max-w-3xl mx-auto px-6">
  <div class="bg-white rounded-3xl shadow-lg p-8">
    <h2 class="text-2xl font-bold text-{{ $color ?? 'indigo' }}-700 mb-6 text-center">📝 Enrollment Form</h2>

    @guest
      <div class="mb-6 p-4 border rounded-xl bg-{{ $color ?? 'indigo' }}-50">
        <p class="font-medium">Please log in or create an account to enroll.</p>
        <div class="mt-3 flex gap-3">
          <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-slate-800 text-white">Log in</a>
          <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg border">Create account</a>
        </div>
      </div>
    @endguest

    @auth
      @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">
          <ul class="list-disc pl-6">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('enroll.store', $slug) }}" method="POST" class="space-y-4">
        @csrf

        {{-- Honeypot (anti-spam) --}}
        <div style="display:none;">
          <label>Leave this empty</label>
          <input type="text" name="website" value="">
        </div>

        <div>
          <label class="block font-semibold">Student Name</label>
          <input type="text" name="student_name" class="w-full border rounded-lg p-3" required>
        </div>
        <div>
          <label class="block font-semibold">Age</label>
          <input type="text" name="age" class="w-full border rounded-lg p-3">
        </div>
        <div>
          <label class="block font-semibold">Notes (Optional)</label>
          <textarea name="notes" class="w-full border rounded-lg p-3"></textarea>
        </div>

        <button type="submit" class="w-full bg-{{ $color ?? 'indigo' }}-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-{{ $color ?? 'indigo' }}-700">
          🎉 Enroll Now
        </button>
      </form>
    @endauth
  </div>
</section>
