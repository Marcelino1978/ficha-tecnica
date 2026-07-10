<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class FichaWizard extends Component
{
    use WithFileUploads;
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

    // Variables para el Paso 7
    public $cantidad_wells, $vol_por_estanque, $vol_total_transporte;
    public $sistema_oxigenacion = []; // Será un array para los checkboxes
    public $sistema_recirculacion = '';
    public $sistema_tratamiento = []; // Será un array para los checkboxes
    public $capacidad_biomasa;

    public $tipo_propulsion, $tipo_fuente_energia;
    public $motores_combustion = []; // Para Diésel mecánico o Híbrido
    public $motores_electricos = []; // Para Diésel eléctrico o Eléctrico 100%

    // Funciones para motores de combustión
    public function addMotorCombustion()
    {
        $this->motores_combustion[] = ['ralenti' => '', 'consumo_ralenti' => '', 'nav_rpm' => '', 'consumo_nav' => ''];
    }
    public function removeMotorCombustion($index)
    {
        unset($this->motores_combustion[$index]);
        $this->motores_combustion = array_values($this->motores_combustion);
    }

    // Funciones para motores eléctricos
    public function addMotorElectrico()
    {
        $this->motores_electricos[] = ['potencia_kw' => ''];
    }
    public function removeMotorElectrico($index)
    {
        unset($this->motores_electricos[$index]);
        $this->motores_electricos = array_values($this->motores_electricos);
    }

    public $capacidad_bateria_kwh;

    // Variables para Paso 10
    public $estanques_combustible = [];
    public $telemetria_combustible = ''; // 'si' o 'no'
    public $proveedor_telemetria = '';
    public $stock_seguridad = '';

    // Funciones para estanques de combustible
    public function addEstanqueCombustible()
    {
        $this->estanques_combustible[] = ['capacidad' => ''];
    }
    public function removeEstanqueCombustible($index)
    {
        unset($this->estanques_combustible[$index]);
        $this->estanques_combustible = array_values($this->estanques_combustible);
    }

    // Variables para Paso 11
    public $generadores = [];

    // Funciones para generadores
    public function addGenerador()
    {
        $this->generadores[] = ['consumo' => ''];
    }
    public function removeGenerador($index)
    {
        unset($this->generadores[$index]);
        $this->generadores = array_values($this->generadores);
    }

    // Variables para el paso 12
    public $fotografias = []; 

    // Funciones para fotos
    public function addFotografia() {
        $this->fotografias[] = null; // Inicializamos vacío
    }

    public function removeFotografia($index) {
        unset($this->fotografias[$index]);
        $this->fotografias = array_values($this->fotografias);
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
