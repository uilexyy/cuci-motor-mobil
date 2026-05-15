<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'type', 'price', 'description'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
