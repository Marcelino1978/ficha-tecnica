<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

class FichaWizard extends Component
{
    #[Layout('components.layouts.app')]
    public $currentStep = 1;

    // AHORA las variables están DENTRO de la clase (después de la llave {)
    public $nombre_nave, $senal_llamada, $operador_logistico, $email, $telefono;
    public $tipo_nave, $matricula, $anio_construccion, $fecha_ultima_carena, $velocidad_servicio, $dotacion_minima;
    public $arqueo_bruto, $arqueo_neto, $eslora, $manga, $puntal, $calado_minimo, $calado_maximo, $habitabilidad;
    // Variables fijas del Paso 4
    public $carga_maxima, $volumen, $area_superficie, $metros_lineales, $rodados, $pasajeros;

    // Array para las grúas
    public $gruas = [];

    public function addGrua()
    {
        $this->gruas[] = ['capacidad' => ''];
    }

    public function removeGrua($index)
    {
        unset($this->gruas[$index]);
        $this->gruas = array_values($this->gruas); // Reindexar para mantener orden
    }

    // Variables para el Paso 5 (Agua) y 6 (Ensilaje)
    public $estanques_agua = [];
    public $estanques_ensilaje = [];

    // Funciones para Agua
    public function addEstanqueAgua()
    {
        $this->estanques_agua[] = ['capacidad' => ''];
    }
    public function removeEstanqueAgua($index)
    {
        unset($this->estanques_agua[$index]);
        $this->estanques_agua = array_values($this->estanques_agua);
    }

    // Funciones para Ensilaje
    public function addEstanqueEnsilaje()
    {
        $this->estanques_ensilaje[] = ['capacidad' => ''];
    }
    public function removeEstanqueEnsilaje($index)
    {
        unset($this->estanques_ensilaje[$index]);
        $this->estanques_ensilaje = array_values($this->estanques_ensilaje);
    }
    public $steps = [
        1 => 'Información Inicial',
        2 => 'Información General',
        3 => 'Dimensiones',
        4 => 'Capacidad de Carga',
        5 => 'Agua',
        6 => 'Ensilaje',
        7 => 'Transporte Peces Vivos',
        8 => 'Propulsión y Energía',
        9 => 'Almacenamiento Energético',
        10 => 'Combustible',
        11 => 'Generadores',
        12 => 'Fotografía'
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
