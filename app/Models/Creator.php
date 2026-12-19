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
}
