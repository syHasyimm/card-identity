<?php

namespace App\Livewire\CetakKartu;

use App\Models\Kartu;
use App\Models\DesainCard;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Cetak Kartu')]
class CetakKartu extends Component
{
    use WithPagination;

    public array $selectedKartu = [];
    public bool $selectAll = false;
    public string $filterDesain = '';
    public string $filterStatus = '';
    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterDesain()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    // Preview
    public bool $showPreview = false;
    public ?int $previewId = null;

    public function previewKartu(int $id)
    {
        $this->previewId = $id;
        $this->showPreview = true;
    }

    public function closePreview()
    {
        $this->showPreview = false;
        $this->previewId = null;
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedKartu = $this->getFilteredKartuIds();
        } else {
            $this->selectedKartu = [];
        }
    }

    public function getFilteredKartuIds(): array
    {
        return Kartu::query()
            ->whereIn('status', ['generated', 'printed'])
            ->when($this->filterDesain, fn($q) => $q->where('desain_card_id', $this->filterDesain))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->search, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('nama', 'like', "%{$this->search}%")))
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();
    }

    public function cetakPdf()
    {
        if (empty($this->selectedKartu)) {
            session()->flash('error', 'Pilih minimal satu kartu untuk dicetak!');
            return;
        }

        // Mark as printed
        Kartu::whereIn('id', $this->selectedKartu)->update([
            'status' => 'printed',
            'printed_at' => now(),
        ]);

        return redirect()->route('kartu.download', ['ids' => implode(',', $this->selectedKartu)]);
    }

    public function render()
    {
        $kartus = Kartu::with(['siswa', 'desainCard'])
            ->whereIn('status', ['generated', 'printed'])
            ->when($this->filterDesain, fn($q) => $q->where('desain_card_id', $this->filterDesain))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->search, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('nama', 'like', "%{$this->search}%")))
            ->latest()
            ->paginate(20);

        $previewKartuData = null;
        if ($this->showPreview && $this->previewId) {
            $previewKartuData = Kartu::with(['siswa', 'desainCard'])->find($this->previewId);
        }

        return view('livewire.cetak-kartu.cetak-kartu', [
            'kartus' => $kartus,
            'desains' => DesainCard::all(),
            'previewKartuData' => $previewKartuData,
        ]);
    }
}
