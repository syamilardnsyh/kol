<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $totalCampaigns = Campaign::count();
        
        return view('dashboard', compact('totalCampaigns'));
    }
}
