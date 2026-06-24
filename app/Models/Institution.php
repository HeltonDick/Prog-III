<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institution extends Model {
    protected $table = 'institutions';
    protected $fillable = [
        'name',
        'cnpj',
        'description',
        'addressid',
    ];

    public function address() {
        return $this->belongsTo(Address::class, 'addressid');
    }
}