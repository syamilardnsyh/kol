<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorList extends Model
{
    protected $fillable = ['name'];


    public function destroyList($id)
    {
    $list = CreatorList::findOrFail($id);
    $list->creators()->delete();
    $list->delete();

    return back()->with('success', 'List berhasil dihapus');
    }
}