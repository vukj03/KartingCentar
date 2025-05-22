<?php

namespace App\Http\Controllers;

use App\Models\Reservation;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $data = Reservation::selectRaw('MONTH(reservation_date) as month, COUNT(*) as count')
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $months = [];
    $counts = [];

    foreach ($data as $entry) {
        $months[] = Carbon::create()->month($entry->month)->format('F');
        $counts[] = $entry->count;
    }

    return view('dashboard', compact('months', 'counts'));
}

}
