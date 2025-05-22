@section('title', 'Kontakt| Cunha')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kontakt') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-2xl font-bold mb-4 text-indigo-700">Karting centar "Cunha"</h3>
            <ul class="text-gray-700 space-y-2">
                <li><strong>Adresa:</strong> Bulevar Oslobođenja 123, Novi Sad</li>
                <li><strong>Telefon:</strong> +381 64 123 4567</li>
                <li><strong>Email:</strong> info@kartingcunha.rs</li>
                <li><strong>Radno vreme:</strong> Pon - Ned: 10:00 - 22:00</li>
            </ul>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-4 text-indigo-700">Naša lokacija</h3>
            <div class="aspect-w-16 aspect-h-9">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2830.726420018945!2d19.830758!3d45.267135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475b11d0f13aa9cb%3A0x7bda65a394962f3e!2sKarting%20Centar!5e0!3m2!1sen!2srs!4v1683795788482!5m2!1sen!2srs" 
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </div>
</x-app-layout>
