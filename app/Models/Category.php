<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'type'];

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}
