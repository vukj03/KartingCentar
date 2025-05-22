@section('title', 'Opsirnije | Cunha')
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-10">
       
        <div class="relative  rounded-lg overflow-hidden shadow-lg mb-8">
            <div class="container my-4">
                <div class="card text-center shadow-lg border-0 rounded-5">
                    <div class="card-body py-5">
                        <h1 class="card-title display-5 fw-bold text-primary">
                        {{ $product->name }}
                        </h1>
                        <p class="card-text text-muted fs-5">Najbolja vožnja za ljubitelje brzine!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Detalji -->
            <div class="md:col-span-2">
                <h2 class="text-2xl font-bold mb-4">Opis</h2>
                <p class="text-gray-700 text-lg mb-6 leading-relaxed">
                    {{ $product->description ?? 'Ovo je detaljan opis karting usluge. Iskusite adrenalinsku vožnju na stazi dugačkoj 800 metara uz profesionalnu opremu i bezbednosne mere.' }}
                </p>

                <div class="flex gap-4">
                    <div style="width: 300px; height: 150px; overflow: hidden; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/deciji.jpg') }}" alt="Gokart" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="width: 300px; height: 150px; overflow: hidden; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/deciji2.jpg') }}" alt="Gokart" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="width: 300px; height: 150px; overflow: hidden; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/deciji3.jpg') }}" alt="Gokart" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="width: 300px; height: 150px; overflow: hidden; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/karting1.png') }}" alt="Gokart" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>


                <!-- Informacije -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 text-center">
                    <div class="mt-6 text-gray-700 space-y-2">
                        @if($product->id == 1)
                            <p><strong>Trajanje:</strong> 15 minuta</p>
                            <p><strong>Maksimalna brzina:</strong> 60 km/h</p>
                            <p><strong>Tip staze:</strong> Tehnička sa više krivina</p>
                        @elseif($product->id == 2)
                            <p><strong>Trajanje:</strong> 20 minuta</p>
                            <p><strong>Maksimalna brzina:</strong> 75 km/h</p>
                            <p><strong>Tip staze:</strong> Duža, ravnija staza za brzu vožnju</p>
                        @elseif($product->id == 3)
                            <p><strong>Trajanje:</strong> 10 minuta</p>
                            <p><strong>Maksimalna brzina:</strong> 45 km/h</p>
                            <p><strong>Tip staze:</strong> Početnička sa širim krivinama</p>
                        @elseif($product->id == 4)
                            <p><strong>Trajanje:</strong> 30 minuta</p>
                            <p><strong>Maksimalna brzina:</strong> 80 km/h</p>
                            <p><strong>Tip staze:</strong> Profesionalna staza sa rampama</p>
                        @else
                            <p>Detalji o usluzi nisu dostupni.</p>
                        @endif
                    </div>

                </div>
            </div>

            <!-- Info kartica -->
            <div class="p-6 bg-white rounded-lg shadow-md">
                <h3 class="text-xl font-bold mb-4">{{ $product->name }}</h3>
                <p class="text-indigo-600 text-2xl font-bold mb-4">{{ number_format($product->price, 2) }} RSD</p>
            </div>
        </div>
    </div>
</x-app-layout>
