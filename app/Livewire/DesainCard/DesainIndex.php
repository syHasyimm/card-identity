<?php

namespace App\Livewire\DesainCard;

use App\Models\DesainCard;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
#[Title('Desain Card')]
class DesainIndex extends Component
{
    use WithPagination, WithFileUploads;

    public ?int $editId = null;
    public string $nama = '';
    public string $deskripsi = '';
    public string $orientasi = 'landscape';
    public string $warna_primary = '#1e40af';
    public string $warna_secondary = '#3b82f6';
    public string $warna_teks = '#1e293b';
    public string $nama_sekolah = '';
    public string $alamat_sekolah = '';
    public $logo_sekolah;
    public $logo_nisn;
    public $logo_dapodik;
    public $background_depan;
    public $background_belakang;

    // Existing image paths (for preview during edit)
    public ?string $existingLogoSekolah = null;
    public ?string $existingLogoNisn = null;
    public ?string $existingLogoDapodik = null;
    public ?string $existingBgDepan = null;
    public ?string $existingBgBelakang = null;
    public array $removedImages = [];

    public bool $showFormModal = false;
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;

    protected function rules()
    {
        return [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'orientasi' => 'required|in:landscape,portrait',
            'warna_primary' => 'required|string|max:20',
            'warna_secondary' => 'required|string|max:20',
            'warna_teks' => 'required|string|max:20',
            'nama_sekolah' => 'nullable|string|max:255',
            'alamat_sekolah' => 'nullable|string|max:500',
            'logo_sekolah' => 'nullable|image|max:2048',
            'logo_nisn' => 'nullable|image|max:2048',
            'logo_dapodik' => 'nullable|image|max:2048',
            'background_depan' => 'nullable|image|max:5120',
            'background_belakang' => 'nullable|image|max:5120',
        ];
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetForm();
        $desain = DesainCard::findOrFail($id);
        $this->editId = $desain->id;
        $this->nama = $desain->nama;
        $this->deskripsi = $desain->deskripsi ?? '';
        $this->orientasi = $desain->orientasi;
        $this->warna_primary = $desain->warna_primary;
        $this->warna_secondary = $desain->warna_secondary;
        $this->warna_teks = $desain->warna_teks;
        $this->nama_sekolah = $desain->nama_sekolah ?? '';
        $this->alamat_sekolah = $desain->alamat_sekolah ?? '';

        // Track existing images for preview
        $this->existingLogoSekolah = $desain->logo_sekolah;
        $this->existingLogoNisn = $desain->logo_nisn;
        $this->existingLogoDapodik = $desain->logo_dapodik;
        $this->existingBgDepan = $desain->background_depan;
        $this->existingBgBelakang = $desain->background_belakang;

        $this->showFormModal = true;
    }

    public function removeImage(string $field)
    {
        $allowedFields = ['logo_sekolah', 'logo_nisn', 'logo_dapodik', 'background_depan', 'background_belakang'];
        if (!in_array($field, $allowedFields)) return;

        // Map field to existing property
        $existingMap = [
            'logo_sekolah' => 'existingLogoSekolah',
            'logo_nisn' => 'existingLogoNisn',
            'logo_dapodik' => 'existingLogoDapodik',
            'background_depan' => 'existingBgDepan',
            'background_belakang' => 'existingBgBelakang',
        ];

        $this->{$existingMap[$field]} = null;
        $this->removedImages[] = $field;
    }

    public function save()
    {
        $validated = $this->validate();

        $fileFields = [
            'logo_sekolah' => 'desain/logo',
            'logo_nisn' => 'desain/logo',
            'logo_dapodik' => 'desain/logo',
            'background_depan' => 'desain/backgrounds',
            'background_belakang' => 'desain/backgrounds',
        ];

        foreach ($fileFields as $field => $path) {
            if ($this->$field) {
                // Delete old file when replacing
                if ($this->editId) {
                    $existing = DesainCard::find($this->editId);
                    if ($existing && $existing->$field) {
                        Storage::disk('public')->delete($existing->$field);
                    }
                }
                $validated[$field] = $this->$field->store($path, 'public');
            } else {
                unset($validated[$field]);
            }
        }

        // Handle removed images (user explicitly clicked remove)
        if ($this->editId && !empty($this->removedImages)) {
            $existing = DesainCard::find($this->editId);
            foreach ($this->removedImages as $field) {
                if ($existing && $existing->$field) {
                    Storage::disk('public')->delete($existing->$field);
                }
                $validated[$field] = null;
            }
        }

        foreach (['deskripsi', 'nama_sekolah', 'alamat_sekolah'] as $field) {
            if (isset($validated[$field]) && $validated[$field] === '') {
                $validated[$field] = null;
            }
        }

        if ($this->editId) {
            DesainCard::findOrFail($this->editId)->update($validated);
            session()->flash('message', 'Desain card berhasil diperbarui!');
        } else {
            DesainCard::create($validated);
            session()->flash('message', 'Desain card baru berhasil ditambahkan!');
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function toggleActive(int $id)
    {
        $desain = DesainCard::findOrFail($id);
        $desain->update(['is_active' => !$desain->is_active]);
    }

    public function confirmDelete(int $id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            $desain = DesainCard::findOrFail($this->deleteId);
            // Clean up all associated files
            foreach (['logo_sekolah', 'logo_nisn', 'logo_dapodik', 'background_depan', 'background_belakang'] as $field) {
                if ($desain->$field) {
                    Storage::disk('public')->delete($desain->$field);
                }
            }
            $desain->delete();
            session()->flash('message', 'Desain card berhasil dihapus!');
        }
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->nama = '';
        $this->deskripsi = '';
        $this->orientasi = 'landscape';
        $this->warna_primary = '#1e40af';
        $this->warna_secondary = '#3b82f6';
        $this->warna_teks = '#1e293b';
        $this->nama_sekolah = '';
        $this->alamat_sekolah = '';
        $this->logo_sekolah = null;
        $this->logo_nisn = null;
        $this->logo_dapodik = null;
        $this->background_depan = null;
        $this->background_belakang = null;
        $this->existingLogoSekolah = null;
        $this->existingLogoNisn = null;
        $this->existingLogoDapodik = null;
        $this->existingBgDepan = null;
        $this->existingBgBelakang = null;
        $this->removedImages = [];
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.desain-card.desain-index', [
            'desains' => DesainCard::latest()->paginate(9),
        ]);
    }
}
