<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Contact;

class ContactForm extends Component
{
    // Public Properties untuk Data Binding Form
    public $name = '';
    public $email = '';
    public $phone = '';
    public $contactId = null;

    public $showModal = false;

    // Mendengarkan event dari ContactIndex
    protected $listeners = ['openCreateModal' => 'openModal', 'editContact' => 'edit'];

    // Aturan Validasi
    protected function rules()
    {
        $emailUnique = 'required|email|unique:contacts,email';
        
        if ($this->contactId) {
            $emailUnique = 'required|email|unique:contacts,email,' . $this->contactId;
        }
        
        return [
            'name' => 'required|min:3',
            'email' => $emailUnique,
            'phone' => 'nullable|string|max:20',
        ];
    }

    // Method untuk membuka modal
    public function openModal() {
        $this->resetValidation();
        $this->reset(['name', 'email', 'phone', 'contactId']);
        $this->showModal = true;
    }

    // Method untuk menutup modal
    public function closeModal() {
        $this->showModal = false;
        $this->resetValidation();
        $this->reset(['name', 'email', 'phone', 'contactId']);
    }

    // Method untuk edit (memuat data)
    public function edit($contactId) {
        $contact = Contact::findOrFail($contactId);
        $this->contactId = $contact->id;
        $this->name = $contact->name;
        $this->email = $contact->email;
        $this->phone = $contact->phone;
        $this->showModal = true;
    }

    // Method untuk simpan (Create & Update)
    public function save()
    {
        // Validasi server Livewire
        $this->validate();

        // Bersihkan data
        $data = [
            'name' => trim($this->name),
            'email' => trim($this->email),
            'phone' => !empty(trim($this->phone)) ? trim($this->phone) : null,
        ];

        try {
            if ($this->contactId) {
                // UPDATE
                $contact = Contact::findOrFail($this->contactId);
                $contact->update($data);
                session()->flash('success', 'Kontak berhasil diperbarui!');
            } else {
                // CREATE
                Contact::create($data);
                session()->flash('success', 'Kontak berhasil ditambahkan!');
            }

            $this->showModal = false;
            $this->reset();
            $this->dispatch('refreshContactIndex');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.contactform');
    }
}