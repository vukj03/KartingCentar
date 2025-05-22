<?php

namespace App\Http\Controllers;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth; 

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
    return view('rezervacija');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'reservation_date' => 'required|date',
        'number_of_people' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    Reservation::create($validated);

    return redirect()->route('rezervacija.forma')->with('success', 'Rezervacija uspešno sačuvana!');
}
public function index()
{
    // Provera da li je korisnik admin
    if (Auth::user()->role_id !== 1) {
        abort(403, 'Nemate pristup ovoj stranici.');
    }

    // Uzimanje svih rezervacija iz baze
    $rezervacije = \App\Models\Reservation::all();

    // Slanje rezervacija u view
    return view('rezervacije-list', compact('rezervacije'));
}
public function destroy($id)
{
    $rezervacija = \App\Models\Reservation::findOrFail($id);
    $rezervacija->delete();

    return redirect()->route('rezervacije.list')->with('success', 'Rezervacija uspešno obrisana.');
}
public function edit($id)
{
    $rezervacija = Reservation::findOrFail($id);
    return view('rezervacije-edit', compact('rezervacija'));
}
public function update(Request $request, $id)
{
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'reservation_date' => 'required|date',
    ]);

   
    $rezervacija = Reservation::findOrFail($id);
    $rezervacija->name = $request->name;
    $rezervacija->email = $request->email;
    $rezervacija->reservation_date = $request->reservation_date;
    $rezervacija->save();

    
    return redirect()->route('rezervacije.list')->with('success', 'Rezervacija je uspešno izmenjena.');
}


}

