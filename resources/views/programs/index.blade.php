<x-app-layout>
  <div class="max-w-5xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-6">Programs</h1>
    <a href="{{ route('programs.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Program</a>

    @if(session('success'))
      <div class="mt-4 bg-green-100 text-green-700 p-3 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full mt-6 border">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-4 py-2">Title</th>
          <th class="px-4 py-2">Start Date</th>
          <th class="px-4 py-2">Duration</th>
          <th class="px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($programs as $program)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $program->title }}</td>
            <td class="px-4 py-2">{{ $program->start_date }}</td>
            <td class="px-4 py-2">{{ $program->duration_weeks }} weeks</td>
            <td class="px-4 py-2 space-x-2">
              <a href="{{ route('programs.edit', $program) }}" class="text-blue-600">Edit</a>
              <form action="{{ route('programs.destroy', $program) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600" onclick="return confirm('Delete this program?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="mt-4">{{ $programs->links() }}</div>
  </div>
</x-app-layout>
