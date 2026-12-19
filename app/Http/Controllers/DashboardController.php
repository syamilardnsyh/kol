<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Creator;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $totalCampaigns = Campaign::count();
    $totalCreators = Creator::count();
    $totalUsers = User::count();

    // Catet IP Address
    Visitor::firstOrCreate([
        'ip_address' => $request->ip(),
        'visit_date' => today()->toDateString(),
    ]);
    $visitorsToday = Visitor::whereDate('visit_date', today())->count();

    return view('dashboard', compact(
        'totalCampaigns',
        'totalCreators',
        'totalUsers',
        'visitorsToday'
    ));
}
}
