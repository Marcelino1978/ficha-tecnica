<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
class FichaWizard extends Component
{
    #[Layout('components.layouts.app')] // <--- AGREGA ESTO
    public $currentStep = 1;

    public $steps = [
        1 => 'Información Inicial',
        2 => 'Información General',
        3 => 'Dimensiones'
    ];

    public function nextStep()
    {
        if ($this->currentStep < count($this->steps)) {
            $this->currentStep++;
        }
    }

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function render()
    {
        return view('livewire.ficha-wizard');
    }
}