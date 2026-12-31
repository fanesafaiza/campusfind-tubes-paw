<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'item_id',
        'title',
        'content',
        'photo_path',
        'is_active',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
