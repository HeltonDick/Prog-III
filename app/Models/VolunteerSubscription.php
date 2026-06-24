<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VolunteerSubscription extends Model
{
    protected $table = 'volunteer_subscriptions';

    protected $fillable = [
        'volunteer_id',
        'user_id'
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class, 'volunteer_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}