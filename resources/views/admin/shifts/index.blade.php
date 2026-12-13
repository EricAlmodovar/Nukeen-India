<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Shifts</h1>
            <a href="{{ route('admin.shifts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New shift</a>
        </div>

        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Starts</th>
                    <th class="p-3 text-left">Ends</th>
                    <th class="p-3 text-left">Duration</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shifts as $shift)
                    <tr class="border-b {{ $shift->is_enabled ? '' : 'opacity-50' }}">
                        <td class="p-3">{{ $shift->name }}</td>
                        <td class="p-3">{{ $shift->startLabel() }}</td>
                        <td class="p-3">{{ $shift->endLabel() }}</td>
                        <td class="p-3">{{ $shift->duration_minutes }} min</td>
                        <td class="p-3">
                            @if ($shift->is_enabled)
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">enabled</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">disabled</span>
                            @endif
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.shifts.edit', $shift) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.shifts.destroy', $shift) }}" method="POST" class="inline"
                                onsubmit="return confirm('Delete this shift?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-gray-500">No shifts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>