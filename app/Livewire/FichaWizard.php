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

    // --- PASO 1: Información Inicial (Nave y Armador) ---
    public $nombre_nave, $senal_llamada, $razon_social_armador, $rut_armador, $proveedor_posat, $otro_proveedor_posat;
    public $contactos = [['email' => '', 'telefono' => '+56']];
    public $rut_error = "";

    // --- PASO 2: Operador Logístico ---
    public $es_mismo_armador = false;
    public $razon_social_operador, $rut_operador, $email_operador, $telefono_operador;
    public $rut_operador_error = "";
    public $contactos_operador = [['email' => '', 'telefono' => '']];
    public function updatedEsMismoArmador($value)
    {
        if ($value) {
            $this->razon_social_operador = $this->razon_social_armador;
            $this->rut_operador = $this->rut_armador;
            if (!empty($this->contactos[0])) {
                $this->email_operador = $this->contactos[0]['email'] ?? '';
                $this->telefono_operador = $this->contactos[0]['telefono'] ?? '';
            }
        } else {
            $this->razon_social_operador = '';
            $this->rut_operador = '';
            $this->email_operador = '';
            $this->telefono_operador = '';
        }
    }

    public function addContactoOperador()
    {
        $this->contactos_operador[] = ['email' => '', 'telefono' => ''];
    }

    public function removeContactoOperador($index)
    {
        if (count($this->contactos_operador) > 1) {
            unset($this->contactos_operador[$index]);
            $this->contactos_operador = array_values($this->contactos_operador);
        }
    }

    // --- MÉTODO GLOBAL PARA MAYÚSCULAS SIN LAG ---
    public function updated($property, $value)
    {
        $camposMayusculas = [
            'nombre_nave',
            'senal_llamada',
            'razon_social_armador',
            'razon_social_operador'
        ];

        if (in_array($property, $camposMayusculas) && is_string($value)) {
            $this->{$property} = strtoupper($value);

            // Sincronización automática si aplica
            if ($property === 'razon_social_armador' && $this->es_mismo_armador) {
                $this->razon_social_operador = $this->{$property};
            }
        }
    }

    // --- VALIDACIÓN GENERAL DE RUT (Sirve para cualquier RUT del formulario) ---
    public function checkRut($rut)
    {
        if (empty($rut)) return false;
        return $this->validateRut($rut);
    }

    // Validación específica para el Armador (llamada desde el blur)
    public function validarRutCompleto()
    {
        if (empty($this->rut_armador)) {
            $this->rut_error = "";
            return;
        }

        $esValido = $this->checkRut($this->rut_armador);
        $this->rut_error = $esValido ? "" : "El RUT ingresado no es válido.";

        if ($esValido && $this->es_mismo_armador) {
            $this->rut_operador = $this->rut_armador;
            $this->rut_operador_error = "";
        }
    }

    // Validación específica para el Operador (llamada desde el blur)
    public function validarRutOperadorCompleto()
    {
        if (empty($this->rut_operador)) {
            $this->rut_operador_error = "";
            return;
        }

        $esValido = $this->checkRut($this->rut_operador);
        $this->rut_operador_error = $esValido ? "" : "El RUT ingresado no es válido.";
    }
    // --- PASO 3 & 4: Info General y Dimensiones ---
    public $tipo_nave, $matricula, $anio_construccion, $fecha_ultima_carena, $velocidad_servicio, $dotacion_minima;
    public $arqueo_bruto, $arqueo_neto, $eslora, $manga, $puntal, $calado_minimo, $calado_maximo, $habitabilidad;

    // --- PASO 5: Capacidad de Carga ---
    public $carga_maxima, $area_superficie, $metros_lineales, $rodados, $pasajeros;
    public $posee_bodegas = 'No';
    public $bodegas = [];
    public $gruas = [];

    // Funciones para Grúas
    public function addGrua()
    {
        $this->gruas[] = [
            'marca' => '',
            'modelo' => '',
            'distancia_min' => '',
            'capacidad_min' => '',
            'distancia_max' => '',
            'capacidad_max' => '',
        ];
    }

    public function removeGrua($index)
    {
        unset($this->gruas[$index]);
        $this->gruas = array_values($this->gruas);
    }

    // Funciones para Bodegas
    public function addBodega()
    {
        $this->bodegas[] = ['capacidad_m3' => ''];
    }

    public function removeBodega($index)
    {
        unset($this->bodegas[$index]);
        $this->bodegas = array_values($this->bodegas);
    }

    // --- LISTAS DINÁMICAS RESTANTES ---
    public $estanques_agua = [];
    public $estanques_ensilaje = [];
    public $estanques_combustible = [];

    // --- NUEVAS VARIABLES PARA EL STEP 12 ---
    public $plantas_energia_principal = [];
    public $generadores_auxiliares = [];

    // Funciones para Planta de Energía Principal (Diesel-eléctrico)
    public function addPlantaEnergiaPrincipal()
    {
        $this->plantas_energia_principal[] = [
            'rpm' => '',
            'consumo_minima' => '',
            'consumo_maxima_electrica' => ''
        ];
    }

    public function removePlantaEnergiaPrincipal($index)
    {
        unset($this->plantas_energia_principal[$index]);
        $this->plantas_energia_principal = array_values($this->plantas_energia_principal);
    }

    // Funciones para Generadores Auxiliares / Secundarios
    public function addGeneradorAuxiliar()
    {
        $this->generadores_auxiliares[] = [
            'rpm' => '',
            'consumo' => ''
        ];
    }

    public function removeGeneradorAuxiliar($index)
    {
        unset($this->generadores_auxiliares[$index]);
        $this->generadores_auxiliares = array_values($this->generadores_auxiliares);
    }

    // Variables para el Paso 6 (Agua distribución)
    public $posee_agua_distribucion = 'No';
    public $sensor_telemetria = 'No';
    public $estanques_distribucion = [];

    public function addEstanqueDistribucion()
    {
        $this->estanques_distribucion[] = ['capacidad_litros' => ''];
    }

    public function removeEstanqueDistribucion($index)
    {
        unset($this->estanques_distribucion[$index]);
        $this->estanques_distribucion = array_values($this->estanques_distribucion);
    }

    // --- PASO 8: Wellboat ---
    public $cantidad_wells, $vol_por_estanque, $vol_total_transporte, $capacidad_biomasa;
    public $sistema_oxigenacion = [];
    public $sistema_recirculacion = '';
    public $sistema_tratamiento = [];

    // --- PASO 9: Propulsión ---
    public $tipo_propulsion, $tipo_fuente_energia;
    public $motores_combustion = [];
    public $motores_electricos = [];

    // --- PASOS 10, 11, 13: Energía, Combustible y Fotos ---
    public $capacidad_bateria_kwh, $telemetria_combustible, $proveedor_telemetria, $stock_seguridad;

    // Variables para el Paso 11 (Combustible distribución)
    public $posee_combustible_distribucion = 'No';
    public $sensor_telemetria_combustible = 'No';
    public $estanques_combustible_distribucion = [];

    public function addEstanqueCombustibleDistribucion()
    {
        $this->estanques_combustible_distribucion[] = ['capacidad_litros' => ''];
    }

    public function removeEstanqueCombustibleDistribucion($index)
    {
        unset($this->estanques_combustible_distribucion[$index]);
        $this->estanques_combustible_distribucion = array_values($this->estanques_combustible_distribucion);
    }

    public $fotografias = [];

    // --- LÓGICA DE VALIDACIÓN RUT ---
    public function validateRut($rut)
    {
        $rut = preg_replace('/[^0-9kK]/', '', $rut);
        if (strlen($rut) < 2) return false;
        $dv = strtoupper(substr($rut, -1));
        $rutNumeros = substr($rut, 0, -1);
        if (!is_numeric($rutNumeros)) return false;

        $suma = 0;
        $multiplo = 2;
        for ($i = strlen($rutNumeros) - 1; $i >= 0; $i--) {
            $suma += $rutNumeros[$i] * $multiplo;
            $multiplo = ($multiplo == 7) ? 2 : $multiplo + 1;
        }
        $resto = $suma % 11;
        $dvEsperado = 11 - $resto;
        if ($dvEsperado == 11) $dvEsperado = '0';
        elseif ($dvEsperado == 10) $dvEsperado = 'K';
        return (string)$dv === (string)$dvEsperado;
    }

    // --- DETECTOR DE CAMBIOS EN PROPULSIÓN ---
    public function updatedTipoPropulsion($value)
    {
        if ($value === 'diesel_electrico' && empty($this->plantas_energia_principal)) {
            $this->addPlantaEnergiaPrincipal();
        }
    }

    // --- FUNCIONES DINÁMICAS GENÉRICAS ---
    public function addContacto()
    {
        $this->contactos[] = ['email' => '', 'telefono' => '+56'];
    }
    public function removeContacto($index)
    {
        if (count($this->contactos) > 1) {
            unset($this->contactos[$index]);
            $this->contactos = array_values($this->contactos);
        }
    }

    public function addEstanqueAgua()
    {
        $this->estanques_agua[] = ['capacidad' => ''];
    }
    public function removeEstanqueAgua($index)
    {
        unset($this->estanques_agua[$index]);
        $this->estanques_agua = array_values($this->estanques_agua);
    }

    public function addEstanqueEnsilaje()
    {
        $this->estanques_ensilaje[] = ['capacidad' => ''];
    }
    public function removeEstanqueEnsilaje($index)
    {
        unset($this->estanques_ensilaje[$index]);
        $this->estanques_ensilaje = array_values($this->estanques_ensilaje);
    }

    public function addEstanqueCombustible()
    {
        $this->estanques_combustible[] = ['capacidad' => ''];
    }
    public function removeEstanqueCombustible($index)
    {
        unset($this->estanques_combustible[$index]);
        $this->estanques_combustible = array_values($this->estanques_combustible);
    }

    public function addMotorCombustion()
    {
        $this->motores_combustion[] = ['ralenti' => '', 'consumo_ralenti' => '', 'nav_rpm' => '', 'consumo_nav' => ''];
    }
    public function removeMotorCombustion($index)
    {
        unset($this->motores_combustion[$index]);
        $this->motores_combustion = array_values($this->motores_combustion);
    }

    public function addMotorElectrico()
    {
        $this->motores_electricos[] = [
            'rpm_maximas' => '',
            'potencia_kw' => '',
            'voltaje_operacion' => ''
        ];
    }
    public function removeMotorElectrico($index)
    {
        unset($this->motores_electricos[$index]);
        $this->motores_electricos = array_values($this->motores_electricos);
    }

    public function addFotografia()
    {
        $this->fotografias[] = null;
    }
    public function removeFotografia($index)
    {
        unset($this->fotografias[$index]);
        $this->fotografias = array_values($this->fotografias);
    }

    // --- NAVEGACIÓN ---
    public $steps = [
        1 => 'Información Inicial',
        2 => 'Operador Logístico',
        3 => 'Información General',
        4 => 'Dimensiones',
        5 => 'Capacidad de Carga',
        6 => 'Agua',
        7 => 'Ensilaje',
        8 => 'Transporte Peces Vivos',
        9 => 'Propulsión y Energía',
        10 => 'Almacenamiento Energético',
        11 => 'Combustible',
        12 => 'Generadores',
        13 => 'Fotografía'
    ];

    public function nextStep()
    {
        if ($this->currentStep < count($this->steps)) $this->currentStep++;
    }
    public function prevStep()
    {
        if ($this->currentStep > 1) $this->currentStep--;
    }

    public function render()
    {
        return view('livewire.ficha-wizard');
    }
}
