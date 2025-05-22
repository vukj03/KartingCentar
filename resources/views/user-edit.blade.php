<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Izmena korisnika
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6">
        <form method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="form-label">Ime:</label>
                <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label for="role_id" class="form-label">Uloga:</label>
                    <select name="role_id" class="form-control" required>
                        <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>Admin</option>
                        <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>User</option>
                        <option value="3" {{ $user->role_id == 3 ? 'selected' : '' }}>Editor</option>
                    </select>
            </div>


            <button type="submit" class="btn btn-success">Sačuvaj izmene</button>
        </form>
    </div>
</x-app-layout>
