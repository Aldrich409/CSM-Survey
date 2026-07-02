<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Office;
use App\Models\CsmResponse;

#[Layout('components.layouts.admin')]
class DepartmentManager extends Component
{
    use WithPagination;

    public $name, $department_id;
    public $isModalOpen = false;
    
    public $viewingOffice = null;
    public $viewingResponse = null;
    
    public $perPage = 10; 

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $offices = collect();
        $departmentResponses = collect();

        if ($this->viewingOffice) {
   
            $departmentResponses = CsmResponse::where('office_id', '=', $this->viewingOffice->id, 'and')
                ->orderBy('created_at', 'desc')
                ->paginate($this->perPage);
        } 
       
        else {
            $offices = Office::with('csmResponses')->orderBy('name')->paginate($this->perPage);

            $offices->getCollection()->transform(function ($office) {
                $office->total_surveys = $office->csmResponses->count();
                $validGrades = $office->csmResponses->map->average_score->filter(fn($score) => $score > 0);
                $office->average_grade = $validGrades->count() > 0 ? $validGrades->average() : 0;
                return $office;
            });
        }

        return view('livewire.department-manager', [
            'offices' => $offices,
            'departmentResponses' => $departmentResponses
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
        $this->department_id = null;
    }

    public function store()
    {
        $this->validate(['name' => 'required|string|max:255']);
        Office::updateOrCreate(['id' => $this->department_id], ['name' => $this->name]);
        session()->flash('message', $this->department_id ? 'Department Updated.' : 'Department Created.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $office = Office::findOrFail($id);
        $this->department_id = $id;
        $this->name = $office->name;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        Office::destroy($id);
        session()->flash('message', 'Department Deleted.');
    }

 
    public function viewDepartment($id)
    {
        $this->viewingOffice = Office::findOrFail($id);
        $this->resetPage(); 
    }

    public function backToDepartments()
    {
        $this->viewingOffice = null;
        $this->viewingResponse = null;
        $this->resetPage(); 
    }

    public function viewForm($responseId)
    {
        $this->viewingResponse = CsmResponse::findOrFail($responseId);
    }

    public function closeForm()
    {
        $this->viewingResponse = null;
    }
}