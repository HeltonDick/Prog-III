<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model {
    protected $table = 'addresses';
    protected $fillable = [
        'city',
        'district',
        'street',
        'number'
    ];

    public function institution() {
        return $this->hasOne(Institution::class, 'addressid');
    }
}