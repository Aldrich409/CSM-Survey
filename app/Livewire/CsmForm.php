<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Office;
use App\Models\CsmResponse;
use App\Models\Service;

#[Layout('components.layouts.app')]
class CsmForm extends Component
{
    public $control_no;
    public $transaction_date;
    public $office_id;
    public $client_type;
    public $age;
    public $gender;
    public $transaction_type;
    public $cc1;
    public $cc2;
    public $cc3;
    public $sqd = [];
    public $suggestions;

    public function mount()
    {
        $this->transaction_date = now()->toDateString();
        for ($i = 0; $i <= 8; $i++) {
            $this->sqd[$i] = null;
        }

        $currentPrefix = now()->format('Y-m'); 

        $lastRecord = CsmResponse::where('control_no', 'like', $currentPrefix . '-%', 'and')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastRecord) {
            $lastSequence = (int) substr($lastRecord->control_no, -5);
            $nextSequence = $lastSequence + 1;
        } else {
            $nextSequence = 1;
        }

        $paddedSequence = str_pad($nextSequence, 5, '0', STR_PAD_LEFT);
        
        
        $this->control_no = $currentPrefix . '-' . $paddedSequence; 
    }

   public function submit()
    {
        $rules = [
            'office_id'        => 'required|exists:offices,id',
            'client_type'      => 'required|in:Mamamayan,Negosyo,Gobyerno',
            'age'              => 'required|numeric|min:1|max:115',
            'gender'           => 'required|string',
            'transaction_type' => 'required|string|max:255',
            'cc1'              => 'required|integer|between:1,4',
        ];

        if ($this->cc1 != 4) {
            $rules['cc2'] = 'required|integer|between:1,5';
            $rules['cc3'] = 'required|integer|between:1,4';
        }

        for ($i = 0; $i <= 8; $i++) {
            $rules["sqd.{$i}"] = 'required|integer|between:1,6';
        }

        
        try {
            $this->validate($rules);
        } catch (\Illuminate\Validation\ValidationException $e) {
          
            $this->dispatch('validation-failed'); 
            throw $e;
        }
       
        $payload = [
            'control_no'       => $this->control_no, 
            'transaction_date' => $this->transaction_date,
            'office_id'        => $this->office_id,
            'client_type'      => $this->client_type,
            'age'              => $this->age,
            'gender'           => $this->gender,
            'transaction_type' => $this->transaction_type,
            'cc1'              => $this->cc1,
            'cc2'              => $this->cc1 == 4 ? null : $this->cc2,
            'cc3'              => $this->cc1 == 4 ? null : $this->cc3,
            'suggestions'      => $this->suggestions,
        ];

        foreach ($this->sqd as $index => $rating) {
            $payload["sqd{$index}"] = $rating;
        }

        CsmResponse::create($payload);

        session()->flash('message', 'Maraming salamat po! Matagumpay na naipadala ang inyong sagot.');
        return redirect()->to('/survey/complete');
    }
    public function render()
    {
        return view('livewire.csm-form', [
            'offices' => Office::orderBy('name', 'asc')->get(),
            'services' => Service::orderBy('name', 'asc')->get(),
        ]);
    }
}