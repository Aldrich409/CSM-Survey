<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Service;

#[Layout('components.layouts.admin')]
class TransactionManager extends Component
{
    use WithPagination;

    public $name, $service_id;
    public $isModalOpen = false;
    public $perPage = 10; 

    public function updatedPerPage()
    {
        $this->resetPage(); 
    }

    public function render()
    {
     
        $services = Service::orderBy('name', 'asc')->paginate($this->perPage, ['*'], 'page');

        return view('livewire.transaction-manager', [
            'services' => $services
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation();
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->service_id = null;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:services,name,' . $this->service_id,
        ]);

        Service::updateOrCreate(
            ['id' => $this->service_id],
            ['name' => $this->name]
        );

        session()->flash('message', $this->service_id ? 'Transaction Updated.' : 'Transaction Created.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        $this->service_id = $id;
        $this->name = $service->name;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        Service::destroy($id);
        session()->flash('message', 'Transaction Deleted.');
    }
}