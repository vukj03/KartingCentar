<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    
    public function run(): void
    {
        Reservation::create([
            'name' => 'Petar Petrović',
            'email' => 'petar@example.com',
            'reservation_date' => Carbon::now()->addDays(1)->format('Y-m-d H:i:s'),
            'number_of_people' => 2,
            'notes' => 'Prva rezervacija za karting.',
        ]);

        Reservation::create([
            'name' => 'Jelena Janković',
            'email' => 'jelena@example.com',
            'reservation_date' => Carbon::now()->addDays(2)->format('Y-m-d H:i:s'),
            'number_of_people' => 4,
            'notes' => 'Rezervacija za timsku vožnju.',
        ]);

        Reservation::create([
            'name' => 'Marko Marković',
            'email' => 'marko@example.com',
            'reservation_date' => Carbon::now()->addDays(3)->format('Y-m-d H:i:s'),
            'number_of_people' => 3,
            'notes' => 'Proslava rođendana.',
        ]);
    }
}
