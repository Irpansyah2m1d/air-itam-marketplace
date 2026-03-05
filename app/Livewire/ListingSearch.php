<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Listing;

class ListingSearch extends Component
{
    public $search = '';

    public function render()
    {
        $results = [];

        if (strlen($this->search) >= 3) {
            $results = Listing::where('title', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%')
                ->latest()
                ->take(10)
                ->get();
        }

        return view('livewire.listing-search', [
            'results' => $results
        ]);
    }
}
