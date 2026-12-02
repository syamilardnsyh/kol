<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $activeCampaigns = Campaign::where('status', 'active')->latest()->get();
        $expiredCampaigns = Campaign::where('status', 'expired')->latest()->get();

        return view('campaigns', compact('activeCampaigns', 'expiredCampaigns'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,expired',
        ]);

        Campaign::create([
            'name' => $validated['name'],
            'budget' => $validated['budget'] ?? 0,
            'status' => $validated['status'],
        ]);

        return redirect('/campaigns')->with('success', 'Campaign berhasil dibuat!');
    }
}