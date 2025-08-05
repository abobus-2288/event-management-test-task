<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'title',
        'description',
        'creator_id',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'event_user');
    }
}
