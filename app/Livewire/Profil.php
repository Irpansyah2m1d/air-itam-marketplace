<?php

namespace App\Livewire;

use Livewire\Component;

class Profil extends Component
{
    public function render()
    {
        $user = auth()->user() ?: (object) [
            'name' => 'Warga Air Itam',
            'email' => 'warga@desa.id',
            'avatar' => null,
            'role' => 'buyer',
            'phone' => '0812-3456-7890',
            'address' => 'Dusun III, Desa Air Itam',
            'verified' => true
        ];

        return view('livewire.profil', compact('user'));
    }
}