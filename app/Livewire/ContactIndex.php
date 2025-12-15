<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Contact;

class ContactIndex extends Component
{
    use WithPagination;

    // Properti untuk Live Search
    public $search = '';

    // Listener untuk refresh dari ContactForm
    protected $listeners = ['refreshContactIndex' => 'refresh'];

    // Method refresh
    public function refresh()
    {
        $this->resetPage();
    }

    // Properti untuk Modal CRUD
    public $showModal = false;
    public $contactId;

    // Method untuk menghapus data
    public function deleteContact($id)
    {
        Contact::destroy($id);
    }

    // Method untuk edit contact
    public function editSelected($id)
    {
        $this->dispatch('editContact', $id);
    }

    // Method untuk buka modal tambah kontak
    public function openCreateModal()
    {
        $this->dispatch('openCreateModal');
    }

    public function render()
    {
        // Logika Live Search di Eloquent
        $contacts = Contact::where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->paginate(5); // Pagination 5 data

        return view('livewire.contactindex', [
            'contacts' => $contacts,
        ]);
    }
}