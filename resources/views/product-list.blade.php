@section('title', 'Lista usluga | Cunha')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Karting centar Cunha') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('rezervacija.forma') }}" class="btn btn-primary">Rezerviši svoju vožnju</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow p-4 flex flex-col">
                    <img 
                        src="{{ asset('storage/' . $product->image) }}" 
                        alt="{{ $product->name }}" 
                        style="width: 330px; height: 250px; object-fit: cover; border-radius: 4px;"
                    >
                    <h3 class="text-lg font-semibold mb-1">{{ $product->name }}</h3>
                    <p class="text-gray-600 mb-2 line-clamp-3">{{ $product->description }}</p>
                    <p class="font-bold text-indigo-600 mb-3">{{ number_format($product->price, 2) }} RSD</p>

                    <div class="mt-auto flex justify-between items-center">
                        <span class="text-sm text-gray-500">{{ $product->category->name }}</span>
                        <div>
                            @if(auth()->check() && auth()->user()->role_id === 1)
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm mr-2">Izmeni</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj proizvod?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"> Obriši </button>
                                </form>
                            @endif

                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm">Opširnije</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
