@section('title', 'Edit | Cunha')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Izmena proizvoda
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-10">
        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block font-medium">Naziv proizvoda</label>
                <input type="text" name="name" id="name" value="{{ $product->name }}" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label for="description" class="block font-medium">Opis</label>
                <textarea name="description" class="form-control w-full border rounded p-2" rows="6" style="resize: none;">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="price" class="block font-medium">Cena</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ $product->price }}" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label for="category_id" class="block font-medium">Kategorija</label>
                <select name="category_id" id="category_id" class="w-full border rounded p-2">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id === $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="image" class="block font-medium">Izmeni sliku proizvoda</label>
                <input type="file" name="image" id="image" class="w-full border rounded p-2">
                
                
            </div>

            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Sačuvaj izmene
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
