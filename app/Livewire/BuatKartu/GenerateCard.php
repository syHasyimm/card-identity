<?php

namespace App\Livewire\BuatKartu;

use App\Models\Siswa;
use App\Models\DesainCard;
use App\Models\Kartu;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Buat Kartu')]
class GenerateCard extends Component
{
    use WithPagination;

    public ?int $selectedDesain = null;
    public array $selectedSiswa = [];
    public bool $selectAll = false;
    public string $searchSiswa = '';
    public string $filterKelas = '';

    public function updatingSearchSiswa()
    {
        $this->resetPage();
    }

    public function updatingFilterKelas()
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedSiswa = $this->getFilteredSiswaIds();
        } else {
            $this->selectedSiswa = [];
        }
    }

    public function getFilteredSiswaIds(): array
    {
        return Siswa::query()
            ->when($this->searchSiswa, fn($q) => $q->where('nama', 'like', "%{$this->searchSiswa}%"))
            ->when($this->filterKelas, fn($q) => $q->where('kelas', $this->filterKelas))
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();
    }

    public function generateCards()
    {
        if (!$this->selectedDesain) {
            session()->flash('error', 'Pilih desain card terlebih dahulu!');
            return;
        }

        if (empty($this->selectedSiswa)) {
            session()->flash('error', 'Pilih minimal satu siswa!');
            return;
        }

        $created = 0;
        $skipped = 0;

        // Batch check existing cards to avoid N+1 queries
        $existingKartus = Kartu::where('desain_card_id', $this->selectedDesain)
            ->whereIn('siswa_id', $this->selectedSiswa)
            ->pluck('siswa_id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        foreach ($this->selectedSiswa as $siswaId) {
            if (!in_array((int) $siswaId, $existingKartus)) {
                Kartu::create([
                    'siswa_id' => $siswaId,
                    'desain_card_id' => $this->selectedDesain,
                    'status' => 'generated',
                    'generated_at' => now(),
                ]);
                $created++;
            } else {
                $skipped++;
            }
        }

        $message = "{$created} kartu berhasil di-generate!";
        if ($skipped > 0) {
            $message .= " ({$skipped} dilewati karena sudah ada)";
        }

        session()->flash('message', $message);
        $this->selectedSiswa = [];
        $this->selectAll = false;
    }

    public function render()
    {
        $siswas = Siswa::query()
            ->when($this->searchSiswa, fn($q) => $q->where(function($sq) {
                $sq->where('nama', 'like', "%{$this->searchSiswa}%")
                   ->orWhere('nis', 'like', "%{$this->searchSiswa}%");
            }))
            ->when($this->filterKelas, fn($q) => $q->where('kelas', $this->filterKelas))
            ->orderBy('nama')
            ->paginate(20);

        return view('livewire.buat-kartu.generate-card', [
            'siswas' => $siswas,
            'desains' => DesainCard::active()->get(),
            'kelasList' => Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
        ]);
    }
}
