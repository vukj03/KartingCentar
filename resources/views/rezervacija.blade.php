@section('title', 'Rezervacija | Cunha')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rezerviši svoju vožnju') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">

            @if(session('success'))
                <div class="mb-4 p-4 text-green-800 bg-green-200 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('rezervacija.snimi') }}" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="name" class="block font-medium text-sm text-gray-700">Ime</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('name') border-red-500 @enderror" required>
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block font-medium text-sm text-gray-700">Email adresa</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('email') border-red-500 @enderror" required>
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="reservation_date" class="block font-medium text-sm text-gray-700">Datum i vreme vožnje</label>
                    <input type="datetime-local" name="reservation_date" id="reservation_date" value="{{ old('reservation_date') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('reservation_date') border-red-500 @enderror" required>
                    @error('reservation_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="number_of_people" class="block font-medium text-sm text-gray-700">Broj osoba</label>
                    <input type="number" name="number_of_people" id="number_of_people" min="1" value="{{ old('number_of_people', 1) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('number_of_people') border-red-500 @enderror" required>
                    @error('number_of_people')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="notes" class="block font-medium text-sm text-gray-700">Napomena (opciono)</label>
                    <textarea name="notes" id="notes" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Rezervisi</button>
                        
                   
                
            </form>

        </div>
    </div>
</x-app-layout>
