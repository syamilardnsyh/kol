<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Creator extends Model
{
    protected $fillable = [
        'creator_list_id',
        'name',
        'platform',
        'followers',
        'engagement',
        'email',
        'notes',
        'is_favorite',
    ];

    public function list()
    {
        return $this->belongsTo(CreatorList::class, 'creator_list_id');
    }

    public function index()
    {
        $lists = CreatorList::latest()->get();
        $creators = Creator::latest()->get();

        return view('creator-list', compact('lists', 'creators'));
    }

    public function storeCreator(Request $request)
    {
        $request->validate([
            'creator_list_id' => 'required|exists:creator_lists,id',
            'name' => 'required|string|max:255',
            'platform' => 'required|in:instagram,tiktok,youtube',
            'followers' => 'required|string|max:50',
            'engagement' => 'nullable|numeric|min:0',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:255',
        ]);

        Creator::create([
            'creator_list_id' => $request->creator_list_id,
            'name' => $request->name,
            'platform' => $request->platform,
            'followers' => $request->followers,
            'engagement' => $request->engagement ?? 0,
            'email' => $request->email,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Creator berhasil ditambahkan!');
    }
}
