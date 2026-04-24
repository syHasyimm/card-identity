<?php

namespace App\Livewire\Siswa;

use App\Models\Siswa;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\SiswaTemplateExport;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
#[Title('Data Siswa')]
class SiswaIndex extends Component
{
    use WithPagination, WithFileUploads;

    // Search & Filter
    public string $search = '';
    public string $filterKelas = '';

    // Form fields
    public ?int $editId = null;
    public string $nis = '';
    public string $nisn = '';
    public string $nama = '';
    public string $jenis_kelamin = 'L';
    public string $kelas = '';
    public string $tempat_lahir = '';
    public ?string $tanggal_lahir = null;
    public string $alamat = '';
    public string $tahun_ajaran = '2025/2026';
    public $foto;

    // Modal states
    public bool $showFormModal = false;
    public bool $showDeleteModal = false;
    public bool $showDeleteAllModal = false;
    public bool $showImportModal = false;
    public ?int $deleteId = null;

    // Import
    public $importFile;
    public string $importMessage = '';

    protected function rules()
    {
        $uniqueNis = $this->editId ? ",{$this->editId}" : '';
        $uniqueNisn = $this->editId ? ",{$this->editId}" : '';

        return [
            'nis' => "required|string|max:20|unique:siswas,nis{$uniqueNis}",
            'nisn' => "nullable|string|max:20|unique:siswas,nisn{$uniqueNisn}",
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:50',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'tahun_ajaran' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
        ];
    }

    protected $validationAttributes = [
        'nis' => 'NIS',
        'nisn' => 'NISN',
        'nama' => 'Nama',
        'jenis_kelamin' => 'Jenis Kelamin',
        'kelas' => 'Kelas',
        'tempat_lahir' => 'Tempat Lahir',
        'tanggal_lahir' => 'Tanggal Lahir',
        'alamat' => 'Alamat',
        'tahun_ajaran' => 'Tahun Ajaran',
        'foto' => 'Foto',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterKelas()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id)
    {
        $siswa = Siswa::findOrFail($id);
        $this->editId = $siswa->id;
        $this->nis = $siswa->nis;
        $this->nisn = $siswa->nisn ?? '';
        $this->nama = $siswa->nama;
        $this->jenis_kelamin = $siswa->jenis_kelamin;
        $this->kelas = $siswa->kelas;
        $this->tempat_lahir = $siswa->tempat_lahir ?? '';
        $this->tanggal_lahir = $siswa->tanggal_lahir?->format('Y-m-d');
        $this->alamat = $siswa->alamat ?? '';
        $this->tahun_ajaran = $siswa->tahun_ajaran ?? '';
        $this->showFormModal = true;
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->foto) {
            $validated['foto'] = $this->foto->store('siswa-photos', 'public');
        } else {
            unset($validated['foto']);
        }

        // Clean empty strings to null
        foreach (['nisn', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'tahun_ajaran'] as $field) {
            if (isset($validated[$field]) && $validated[$field] === '') {
                $validated[$field] = null;
            }
        }

        if ($this->editId) {
            Siswa::findOrFail($this->editId)->update($validated);
            session()->flash('message', 'Data siswa berhasil diperbarui!');
        } else {
            Siswa::create($validated);
            session()->flash('message', 'Siswa baru berhasil ditambahkan!');
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function confirmDelete(int $id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            $siswa = Siswa::findOrFail($this->deleteId);
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $siswa->delete();
            session()->flash('message', 'Data siswa berhasil dihapus!');
        }
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function confirmDeleteAll()
    {
        $this->showDeleteAllModal = true;
    }

    public function deleteAll()
    {
        $siswas = Siswa::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', "%{$this->search}%")
                      ->orWhere('nis', 'like', "%{$this->search}%")
                      ->orWhere('nisn', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterKelas, function ($query) {
                $query->where('kelas', $this->filterKelas);
            })
            ->get();

        $count = $siswas->count();

        foreach ($siswas as $siswa) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $siswa->delete();
        }

        $this->showDeleteAllModal = false;
        $this->resetPage();
        session()->flash('message', "$count data siswa berhasil dihapus!");
    }

    public function openImportModal()
    {
        $this->importFile = null;
        $this->importMessage = '';
        $this->showImportModal = true;
    }

    public function downloadTemplate()
    {
        return Excel::download(new SiswaTemplateExport, 'template_import_siswa.xlsx');
    }

    public function importExcel()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new SiswaImport, $this->importFile);
            $this->importMessage = 'success';
            session()->flash('message', 'Data siswa berhasil diimport dari Excel!');
            $this->showImportModal = false;
        } catch (\Exception $e) {
            $this->importMessage = 'Error: ' . $e->getMessage();
        }
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->nis = '';
        $this->nisn = '';
        $this->nama = '';
        $this->jenis_kelamin = 'L';
        $this->kelas = '';
        $this->tempat_lahir = '';
        $this->tanggal_lahir = null;
        $this->alamat = '';
        $this->tahun_ajaran = '2025/2026';
        $this->foto = null;
        $this->resetValidation();
    }

    public function getKelasList()
    {
        return Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
    }

    public function render()
    {
        $siswas = Siswa::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', "%{$this->search}%")
                      ->orWhere('nis', 'like', "%{$this->search}%")
                      ->orWhere('nisn', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterKelas, function ($query) {
                $query->where('kelas', $this->filterKelas);
            })
            ->orderBy('nama')
            ->paginate(10);

        return view('livewire.siswa.siswa-index', [
            'siswas' => $siswas,
            'kelasList' => $this->getKelasList(),
        ]);
    }
}
