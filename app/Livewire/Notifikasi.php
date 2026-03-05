<?php

namespace App\Livewire;

use Livewire\Component;

class Notifikasi extends Component
{
    public function render()
    {
        $notifications = [
            [
                'id' => 1,
                'title' => 'Pesanan Baru',
                'message' => 'Ada pesanan masuk untuk produk Madu Hutan Sialang dari Bpk. Budi.',
                'time' => '10 menit yang lalu',
                'type' => 'order',
                'read' => false
            ],
            [
                'id' => 2,
                'title' => 'Info Desa',
                'message' => 'Waspada cuaca ekstrem! Perkiraan hujan lebat malam ini disertai angin kencang.',
                'time' => '2 jam yang lalu',
                'type' => 'info',
                'read' => true
            ],
            [
                'id' => 3,
                'title' => 'Bursa Jasa',
                'message' => 'Tukang urut baru telah mendaftar di kategori Jasa Lokal.',
                'time' => '1 hari yang lalu',
                'type' => 'jasa',
                'read' => true
            ],
        ];

        return view('livewire.notifikasi', compact('notifications'));
    }
}