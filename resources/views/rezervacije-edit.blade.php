<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Izmena rezervacije
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6">
        <form method="POST" action="{{ route('rezervacije.update', $rezervacija->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="form-label">Ime:</label>
                <input type="text" name="name" value="{{ $rezervacija->name }}" class="form-control">
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" value="{{ $rezervacija->email }}" class="form-control">
            </div>

            <div class="mb-4">
                <label for="reservation_date" class="form-label">Datum i vreme rezervacije:</label>
                <input type="datetime-local" name="reservation_date" value="{{ \Carbon\Carbon::parse($rezervacija->reservation_date)->format('Y-m-d\TH:i') }}" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Sačuvaj izmene</button>
        </form>
    </div>
</x-app-layout>

