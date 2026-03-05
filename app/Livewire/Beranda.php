<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Listing;
use App\Models\Category;

class Beranda extends Component
{
    public function render()
    {
        return view('livewire.beranda', [
            'heroItems' => Listing::where('is_verified', true)->latest()->take(3)->get(),
            'categories' => Category::all(),
            'latestListings' => Listing::latest()->take(10)->get(),
        ]);
    }
}
