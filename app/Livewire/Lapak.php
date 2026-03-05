<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Listing;

class Lapak extends Component
{
    public $activeTab = 'semua';

    public function render()
    {
        $categories = Category::whereIn('type', ['produk', 'jasa'])->get();

        $listingsQuery = Listing::query();
        if ($this->activeTab !== 'semua') {
            $listingsQuery->whereHas('category', function ($q) {
                $q->where('slug', $this->activeTab);
            });
        }
        $listings = $listingsQuery->latest()->get();

        return view('livewire.lapak', compact('categories', 'listings'));
    }
}