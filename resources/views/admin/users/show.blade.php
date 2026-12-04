<x-app-layout>
    <div class="max-w-xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">{{ $user->name }} {{ $user->surname }}</h1>

        <dl class="bg-white shadow rounded divide-y">
            <div class="p-4 flex justify-between">
                <dt class="text-gray-500">Email</dt>
                <dd>{{ $user->email }}</dd>
            </div>
            <div class="p-4 flex justify-between">
                <dt class="text-gray-500">Phone</dt>
                <dd>{{ $user->phone ?: '—' }}</dd>
            </div>
            <div class="p-4 flex justify-between">
                <dt class="text-gray-500">Role</dt>
                <dd>{{ $user->role }}</dd>
            </div>
            <div class="p-4 flex justify-between">
                <dt class="text-gray-500">Registered</dt>
                <dd>{{ $user->created_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        <div class="mt-6">
            <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 bg-blue-600 text-white rounded">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="ml-2 text-gray-600">Back</a>
        </div>
    </div>
</x-app-layout>