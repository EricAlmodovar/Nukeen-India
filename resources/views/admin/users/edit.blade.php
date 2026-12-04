<x-app-layout>
    <div class="max-w-xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-4">Edit user</h1>

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1">Name</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $user->name) }}">
                @error('name')
                <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Surname</label>
                <input type="text" name="surname" class="w-full border rounded p-2"
                    value="{{ old('surname', $user->surname) }}">
                @error('surname')
                <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Email</label>
                <input type="email" name="email" class="w-full border rounded p-2"
                    value="{{ old('email', $user->email) }}">
                @error('email')
                <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Phone</label>
                <input type="text" name="phone" class="w-full border rounded p-2"
                    value="{{ old('phone', $user->phone) }}">
                @error('phone')
                <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Role</label>
                <select name="role" class="w-full border rounded p-2">
                    <option value="client" @selected(old('role', $user->role) === 'client')>client</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>admin</option>
                </select>
            </div>

            <p class="text-sm text-gray-500 mt-6 mb-3">Leave blank to keep the current password.</p>

            <div class="mb-4">
                <label class="block mb-1">New password</label>
                <input type="password" name="password" class="w-full border rounded p-2">
                @error('password')
                <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Confirm password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
            <a href="{{ route('admin.users.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
</x-app-layout>