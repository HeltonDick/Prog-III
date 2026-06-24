<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model {
    protected $table = 'volunteers';
    protected $fillable = [
        'startday',
        'starthour',
        'endhour',
        'vacancies',
        'institutionid',
        'activityid',
        'addressid'
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class, 'institutionid');
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activityid');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'addressid');
    }
    
    public function subscriptions()
    {
        return $this->hasMany(
            VolunteerSubscription::class,
            'volunteer_id'
        );
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'volunteer_subscriptions',
            'volunteer_id',
            'user_id'
        );
    }
}