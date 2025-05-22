<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Mini Speedsters',
            'description' => 'Prva vožnja malih šampiona počinje upravo ovde! Mini Speedsters je specijalno dizajnirana karting vožnja za decu uzrasta od 5 do 10 godina. U potpunosti bezbedna, sa mini-kartovima koji su sporiji, imaju pojaseve, dodatnu zaštitu i nadzor instruktora u svakom trenutku. Roditelji mogu posmatrati s tribina, a svaki vozač dobija mini kacigu i diplomu za hrabrost!
            Idealno za: decu, rođendanske žurke, porodične vikende
            Trajanje: 10 minuta',
            'price' => 600,
            'category_id' => 1,
            'user_id' => 2,
            'image' => 'images/FSoQ146w1OOPnllXjk23vjAB8tMPHipbzZtI4QEV.jpg',
        ]);
        Product::create([
            'name' => 'Turbo Teen',
            'description' => 'Uzbuđenje za tinejdžere! Turbo Teen je savršen izbor za sve uzraste od 11 do 17 godina koji žele da iskuse brzinu, ali u kontrolisanim uslovima. Pre vožnje, svi učesnici prolaze kratku obuku o pravilima staze i bezbednosti. Vožnja se odvija na srednjem delu staze, uz ograničenu brzinu i konstantan nadzor. Zabava zagarantovana!
            Idealno za: školske ekskurzije, proslave rođendana, porodična druženja
            Trajanje: 12 minuta',
            'price' => 1000,
            'category_id' => 2,
            'user_id' => 2,
            'image' => 'images/KF1d9Pfl3FvWZkRNISREvoWq1vPnnP3VvYrN02Ow.jpg',
        ]);
        Product::create([
            'name' => 'Pro Challenge',
            'description' => 'Za one koji vole ozbiljnu vožnju i izazov! Pro Challenge je vožnja visokih performansi namenjena iskusnijim korisnicima i osobama starijim od 18 godina. Kartinzi razvijaju maksimalnu brzinu, a staza je otvorena za brze krivine i drifotve. Uz profesionalnu opremu i elektronsko merenje vremena, svaka vožnja je prava adrenalinska trka. Prikaži veštine i zauzmi tron!
            Idealno za: takmičenja, adrenalinske zavisnike, tim bildinge
            Trajanje: 15 minut',
            'price' => 1500,
            'category_id' => 3,
            'user_id' => 2,
            'image' => 'images/Kt8Ruu9cJntYFkZ5ZIKWfGg1hDJKzs3ZmgQcHFzn.jpg',
        ]);
        Product::create([
            'name' => 'Karting Ekipa',
            'description' => 'Zajedno je uvek bolje! "Karting Ekipa" je specijalno kreiran grupni paket za društvo, timove, porodicu ili kolege. U paketu je uključena vožnja od 15 minuta po osobi, zajedničko zagrevanje, kratka obuka, kao i profesionalna fotografija cele ekipe nakon trke. Odličan balans cene i iskustva za veće grupe koje žele zajednički izazov i dobru zabavu!
            Idealno za: društvo, tim bildinge, momačke večeri
            Trajanje: 15 minuta po osobi',
            'price' => 3600,
            'category_id' => 4,
            'user_id' => 2,
            'image' => 'images/SjDWEoCHbChWeQ4KZN8C62aoTMuDv4jcth82x8cI.jpg',
        ]);
    }
}
