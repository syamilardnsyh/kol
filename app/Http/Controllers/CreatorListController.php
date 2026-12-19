<?php

namespace App\Http\Controllers;

use App\Models\CreatorList;
use App\Models\Creator;
use Illuminate\Http\Request;

class CreatorListController extends Controller
{
    public function index()
    {
        $lists = CreatorList::latest()->get();
        $creators = Creator::latest()->get();

        return view('creator-list', compact('lists', 'creators'));
    }

    public function storeList(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        CreatorList::create(['name' => $request->name]);

        return redirect('/mylist')->with('success', 'List baru berhasil dibuat!');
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

        return redirect('/mylist')->with('success', 'Creator berhasil ditambahkan!');
    }

    public function destroyList($id)
    {
        $list = CreatorList::findOrFail($id);
        $list->delete();

        return redirect('/mylist')->with('success', 'List berhasil dihapus!');
    }

    public function destroyCreator($id)
    {
        $creator = Creator::findOrFail($id);
        $creator->delete();

        return back()->with('success', 'Creator berhasil dihapus!');
    }
}