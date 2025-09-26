<x-app-layout>
  <div class="max-w-2xl mx-auto py-10 px-6">
    <h1 class="text-2xl font-bold mb-6">Add New Program</h1>

    <form action="{{ route('programs.store') }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block">Title</label>
        <input type="text" name="title" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block">Description</label>
        <textarea name="description" class="w-full border rounded p-2" required></textarea>
      </div>
      <div>
        <label class="block">Start Date</label>
        <input type="date" name="start_date" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block">Duration (weeks)</label>
        <input type="number" name="duration_weeks" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block">Age Range</label>
        <input type="text" name="age_range" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block">Price</label>
        <input type="number" step="0.01" name="price" class="w-full border rounded p-2">
      </div>
      <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded">Save</button>
    </form>
  </div>
</x-app-layout>
