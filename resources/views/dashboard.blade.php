@section('title', 'Pocetna za sve korisnike | Cunha')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">
                    Dobrodošli nazad, {{ Auth::user()->name }}!
                </h1>

                @if(Auth::user()->role_id === 1)
                    <p>Uspešno ste se ulogovali u <strong>administratorski</strong> panel. Ovde možete upravljati proizvodima, pregledati rezervacije i još mnogo toga.</p>
                @else
                    <p>Uspešno ste se ulogovali u <strong>korisnički</strong> panel. Ovde možete pregledati usluge, rezervisati termine i pratiti svoje aktivnosti.</p>
                @endif


                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="{{ route('product-list') }}" class="bg-blue-500 text-white px-4 py-3 rounded shadow hover:bg-blue-600 transition text-center">
                        ➤ Svi proizvodi
                    </a>
                    <a href="{{ route('rezervacija.forma') }}" class="bg-green-500 text-white px-4 py-3 rounded shadow hover:bg-green-600 transition text-center">
                        ➤ Nova rezervacija
                    </a>
                    <a href="{{ route('profile.edit') }}" class="bg-gray-700 text-white px-4 py-3 rounded shadow hover:bg-gray-800 transition text-center">
                        ➤ Moj profil
                    </a>
                </div>
                <div class="mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Registracije po mesecima</h2>
    <canvas id="registrationChart" height="100"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('registrationChart').getContext('2d');
    const registrationChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Broj rezervacija po mesecima',
                data: @json($counts),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
                    }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>


                
            </div>

        </div>
    </div>
</x-app-layout>
