<?php

namespace App\Livewire;

use App\Models\Siswa;
use App\Models\DesainCard;
use App\Models\Kartu;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $kartuStats = Kartu::selectRaw("
            COUNT(CASE WHEN status != 'draft' THEN 1 END) as total_dibuat,
            COUNT(CASE WHEN status = 'printed' THEN 1 END) as total_dicetak
        ")->first();

        return view('livewire.dashboard', [
            'totalSiswa' => Siswa::count(),
            'totalDesain' => DesainCard::count(),
            'totalKartuDibuat' => $kartuStats->total_dibuat,
            'totalKartuDicetak' => $kartuStats->total_dicetak,
        ]);
    }
}
