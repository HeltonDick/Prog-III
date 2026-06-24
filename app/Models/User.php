<?php   

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Volunteer;

class User extends Model {
    protected $table = 'users';
    protected $fillable = [
        'username',
        'email',
        'password',
        'avatar',
        'confirmation_key',
        'confirmation_expires',
    ];

    public function volunteers() {
    return $this->belongsToMany(
        Volunteer::class,
        'volunteer_subscriptions',
        'user_id',
        'volunteer_id'
        );
    }
}