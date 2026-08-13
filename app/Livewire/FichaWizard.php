<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Nave;
use App\Models\NaveModificacion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FichaWizard extends Component
{
    use WithFileUploads;

    #[Layout('components.layouts.app')]

    public Nave $nave; // <-- Propiedad para almacenar la instancia de la nave
    public $currentStep = 1;
    public $isCompletada = false;
    public $requiereAprobacionAdmin = false;

    // Propiedad temporal para el archivo de respaldo en caso de modificar datos fijos
    public $respaldo_modificacion;

    // Campos considerados fijos/estructurales que requerirán respaldo si un usuario normal los cambia
    protected $camposFijos = [
        'eslora',
        'manga',
        'puntal',
        'calado_minimo',
        'calado_maximo',
        'arqueo_bruto',
        'arqueo_neto',
        'cantidad_wells',
        'vol_total_transporte'
    ];

    // --- MOUNT: Se ejecuta al cargar la página recibiendo la nave desde la ruta ---
    public function mount(Nave $nave)
    {
        $this->nave = $nave;
        $this->currentStep = $nave->current_step ?? 1;
        // --- LÓGICA DE ESTADO ---
        // Verificamos si el estado es completada usando la instancia que ya tenemos
        if ($this->nave && $this->nave->estado_registro === 'completada') {
            $this->isCompletada = true;
        }
        // Recuperar todos los pasos guardados desde la tabla JSON
        $stepsData = DB::table('nave_wizard_steps_data')
            ->where('nave_id', $nave->id)
            ->get();

        foreach ($stepsData as $step) {
            $data = json_decode($step->data, true);
            if (!is_array($data)) continue;

            switch ($step->step_number) {
                case 1:
                    $this->nombre_nave = $data['nombre_nave'] ?? $this->nombre_nave;
                    $this->senal_llamada = $data['senal_llamada'] ?? $this->senal_llamada;
                    $this->razon_social_armador = $data['razon_social_armador'] ?? $this->razon_social_armador;
                    $this->rut_armador = $data['rut_armador'] ?? $this->rut_armador;
                    $this->proveedor_posat = $data['proveedor_posat'] ?? $this->proveedor_posat;
                    $this->otro_proveedor_posat = $data['otro_proveedor_posat'] ?? $this->otro_proveedor_posat;
                    $this->contactos = $data['contactos'] ?? $this->contactos;
                    break;
                case 2:
                    $this->es_mismo_armador = $data['es_mismo_armador'] ?? $this->es_mismo_armador;
                    $this->razon_social_operador = $data['razon_social_operador'] ?? $this->razon_social_operador;
                    $this->rut_operador = $data['rut_operador'] ?? $this->rut_operador;
                    $this->email_operador = $data['email_operador'] ?? $this->email_operador;
                    $this->telefono_operador = $data['telefono_operador'] ?? $this->telefono_operador;
                    $this->contactos_operador = $data['contactos_operador'] ?? $this->contactos_operador;
                    break;
                case 3:
                case 4:
                    $this->tipo_nave = $data['tipo_nave'] ?? $this->tipo_nave;
                    $this->matricula = $data['matricula'] ?? $this->matricula;
                    $this->anio_construccion = $data['anio_construccion'] ?? $this->anio_construccion;
                    $this->fecha_ultima_carena = $data['fecha_ultima_carena'] ?? $this->fecha_ultima_carena;
                    $this->velocidad_servicio = $data['velocidad_servicio'] ?? $this->velocidad_servicio;
                    $this->dotacion_minima = $data['dotacion_minima'] ?? $this->dotacion_minima;
                    $this->arqueo_bruto = $data['arqueo_bruto'] ?? $this->arqueo_bruto;
                    $this->arqueo_neto = $data['arqueo_neto'] ?? $this->arqueo_neto;
                    $this->eslora = $data['eslora'] ?? $this->eslora;
                    $this->manga = $data['manga'] ?? $this->manga;
                    $this->puntal = $data['puntal'] ?? $this->puntal;
                    $this->calado_minimo = $data['calado_minimo'] ?? $this->calado_minimo;
                    $this->calado_maximo = $data['calado_maximo'] ?? $this->calado_maximo;
                    $this->habitabilidad = $data['habitabilidad'] ?? $this->habitabilidad;
                    break;
                case 5:
                    $this->carga_maxima = $data['carga_maxima'] ?? $this->carga_maxima;
                    $this->area_superficie = $data['area_superficie'] ?? $this->area_superficie;
                    $this->metros_lineales = $data['metros_lineales'] ?? $this->metros_lineales;
                    $this->rodados = $data['rodados'] ?? $this->rodados;
                    $this->pasajeros = $data['pasajeros'] ?? $this->pasajeros;
                    $this->posee_bodegas = $data['posee_bodegas'] ?? $this->posee_bodegas;
                    $this->bodegas = $data['bodegas'] ?? $this->bodegas;
                    $this->gruas = $data['gruas'] ?? $this->gruas;
                    break;
                case 6:
                    $this->estanques_agua = $data['estanques_agua'] ?? $this->estanques_agua;
                    $this->posee_agua_distribucion = $data['posee_agua_distribucion'] ?? $this->posee_agua_distribucion;
                    $this->sensor_telemetria = $data['sensor_telemetria'] ?? $this->sensor_telemetria;
                    $this->estanques_distribucion = $data['estanques_distribucion'] ?? $this->estanques_distribucion;
                    break;
                case 7:
                    $this->estanques_ensilaje = $data['estanques_ensilaje'] ?? $this->estanques_ensilaje;
                    break;
                case 8:
                    $this->cantidad_wells = $data['cantidad_wells'] ?? $this->cantidad_wells;
                    $this->vol_por_estanque = $data['vol_por_estanque'] ?? $this->vol_por_estanque;
                    $this->vol_total_transporte = $data['vol_total_transporte'] ?? $this->vol_total_transporte;
                    $this->capacidad_biomasa = $data['capacidad_biomasa'] ?? $this->capacidad_biomasa;
                    $this->sistema_oxigenacion = $data['sistema_oxigenacion'] ?? $this->sistema_oxigenacion;
                    $this->sistema_recirculacion = $data['sistema_recirculacion'] ?? $this->sistema_recirculacion;
                    $this->sistema_tratamiento = $data['sistema_tratamiento'] ?? $this->sistema_tratamiento;
                    break;
                case 9:
                    $this->tipo_propulsion = $data['tipo_propulsion'] ?? $this->tipo_propulsion;
                    $this->tipo_fuente_energia = $data['tipo_fuente_energia'] ?? $this->tipo_fuente_energia;
                    $this->motores_combustion = $data['motores_combustion'] ?? $this->motores_combustion;
                    $this->motores_electricos = $data['motores_electricos'] ?? $this->motores_electricos;
                    $this->plantas_energia_principal = $data['plantas_energia_principal'] ?? $this->plantas_energia_principal;
                    break;
                case 10:
                    $this->capacidad_bateria_kwh = $data['capacidad_bateria_kwh'] ?? $this->capacidad_bateria_kwh;
                    break;
                case 11:
                    $this->telemetria_combustible = $data['telemetria_combustible'] ?? $this->telemetria_combustible;
                    $this->proveedor_telemetria = $data['proveedor_telemetria'] ?? $this->proveedor_telemetria;
                    $this->stock_seguridad = $data['stock_seguridad'] ?? $this->stock_seguridad;
                    $this->posee_combustible_distribucion = $data['posee_combustible_distribucion'] ?? $this->posee_combustible_distribucion;
                    $this->sensor_telemetria_combustible = $data['sensor_telemetria_combustible'] ?? $this->sensor_telemetria_combustible;
                    $this->estanques_combustible_distribucion = $data['estanques_combustible_distribucion'] ?? $this->estanques_combustible_distribucion;
                    $this->estanques_combustible = $data['estanques_combustible'] ?? $this->estanques_combustible;
                    break;
                case 12:
                    $this->generadores_auxiliares = $data['generadores_auxiliares'] ?? $this->generadores_auxiliares;
                    break;
                case 13:
                    $this->fotografias = $data['fotografias'] ?? $this->fotografias;
                    break;
            }
        }
    }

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

            if ($property === 'razon_social_armador' && $this->es_mismo_armador) {
                $this->razon_social_operador = $this->{$property};
            }
        }
    }

    // --- VALIDACIÓN GENERAL DE RUT ---
    public function checkRut($rut)
    {
        if (empty($rut)) return false;
        return $this->validateRut($rut);
    }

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

    public $plantas_energia_principal = [];
    public $generadores_auxiliares = [];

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

    public function updatedTipoPropulsion($value)
    {
        if ($value === 'diesel_electrico' && empty($this->plantas_energia_principal)) {
            $this->addPlantaEnergiaPrincipal();
        }
    }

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
        // Guardar los datos del paso actual en la base de datos
        $this->guardarProgreso();

        if ($this->currentStep < count($this->steps)) {
            $this->currentStep++;
            $this->nave->update(['current_step' => $this->currentStep]);
        }
    }

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->nave->update(['current_step' => $this->currentStep]);
        }
    }

    // Método para guardar los datos en la base de datos según el paso actual
    public function guardarProgreso()
    {
        $stepData = [];

        switch ($this->currentStep) {
            case 1:
                $stepData = [
                    'nombre_nave' => $this->nombre_nave,
                    'senal_llamada' => $this->senal_llamada,
                    'razon_social_armador' => $this->razon_social_armador,
                    'rut_armador' => $this->rut_armador,
                    'proveedor_posat' => $this->proveedor_posat,
                    'otro_proveedor_posat' => $this->otro_proveedor_posat,
                    'contactos' => $this->contactos,
                ];
                break;
            case 2:
                $stepData = [
                    'es_mismo_armador' => $this->es_mismo_armador,
                    'razon_social_operador' => $this->razon_social_operador,
                    'rut_operador' => $this->rut_operador,
                    'email_operador' => $this->email_operador,
                    'telefono_operador' => $this->telefono_operador,
                    'contactos_operador' => $this->contactos_operador,
                ];
                break;
            case 3:
            case 4:
                $stepData = [
                    'tipo_nave' => $this->tipo_nave,
                    'matricula' => $this->matricula,
                    'anio_construccion' => $this->anio_construccion,
                    'fecha_ultima_carena' => $this->fecha_ultima_carena,
                    'velocidad_servicio' => $this->velocidad_servicio,
                    'dotacion_minima' => $this->dotacion_minima,
                    'arqueo_bruto' => $this->arqueo_bruto,
                    'arqueo_neto' => $this->arqueo_neto,
                    'eslora' => $this->eslora,
                    'manga' => $this->manga,
                    'puntal' => $this->puntal,
                    'calado_minimo' => $this->calado_minimo,
                    'calado_maximo' => $this->calado_maximo,
                    'habitabilidad' => $this->habitabilidad,
                ];
                break;
            case 5:
                $stepData = [
                    'carga_maxima' => $this->carga_maxima,
                    'area_superficie' => $this->area_superficie,
                    'metros_lineales' => $this->metros_lineales,
                    'rodados' => $this->rodados,
                    'pasajeros' => $this->pasajeros,
                    'posee_bodegas' => $this->posee_bodegas,
                    'bodegas' => $this->bodegas,
                    'gruas' => $this->gruas,
                ];
                break;
            case 6:
                $stepData = [
                    'estanques_agua' => $this->estanques_agua,
                    'posee_agua_distribucion' => $this->posee_agua_distribucion,
                    'sensor_telemetria' => $this->sensor_telemetria,
                    'estanques_distribucion' => $this->estanques_distribucion,
                ];
                break;
            case 7:
                $stepData = [
                    'estanques_ensilaje' => $this->estanques_ensilaje,
                ];
                break;
            case 8:
                $stepData = [
                    'cantidad_wells' => $this->cantidad_wells,
                    'vol_por_estanque' => $this->vol_por_estanque,
                    'vol_total_transporte' => $this->vol_total_transporte,
                    'capacidad_biomasa' => $this->capacidad_biomasa,
                    'sistema_oxigenacion' => $this->sistema_oxigenacion,
                    'sistema_recirculacion' => $this->sistema_recirculacion,
                    'sistema_tratamiento' => $this->sistema_tratamiento,
                ];
                break;
            case 9:
                $stepData = [
                    'tipo_propulsion' => $this->tipo_propulsion,
                    'tipo_fuente_energia' => $this->tipo_fuente_energia,
                    'motores_combustion' => $this->motores_combustion,
                    'motores_electricos' => $this->motores_electricos,
                    'plantas_energia_principal' => $this->plantas_energia_principal,
                ];
                break;
            case 10:
                $stepData = [
                    'capacidad_bateria_kwh' => $this->capacidad_bateria_kwh,
                ];
                break;
            case 11:
                $stepData = [
                    'telemetria_combustible' => $this->telemetria_combustible,
                    'proveedor_telemetria' => $this->proveedor_telemetria,
                    'stock_seguridad' => $this->stock_seguridad,
                    'posee_combustible_distribucion' => $this->posee_combustible_distribucion,
                    'sensor_telemetria_combustible' => $this->sensor_telemetria_combustible,
                    'estanques_combustible_distribucion' => $this->estanques_combustible_distribucion,
                    'estanques_combustible' => $this->estanques_combustible,
                ];
                break;
            case 12:
                $stepData = [
                    'generadores_auxiliares' => $this->generadores_auxiliares,
                ];
                break;
            case 13:
                $stepData = [
                    'fotografias' => $this->fotografias,
                ];
                break;
        }

        // --- SISTEMA DE AUDITORÍA Y MODIFICACIÓN SI YA ESTÁ COMPLETADA ---
        if ($this->nave->estado_registro === 'completada') {
            // 1. Reemplazado auth()->check() y auth()->user() por Auth::check() y Auth::user()
            $esAdmin = Auth::check() && (Auth::user()->is_admin ?? false);

            $stepAnteriorRegistro = DB::table('nave_wizard_steps_data')
                ->where('nave_id', $this->nave->id)
                ->where('step_number', $this->currentStep)
                ->first();

            $datosAnteriores = $stepAnteriorRegistro ? json_decode($stepAnteriorRegistro->data, true) : [];

            foreach ($stepData as $campo => $valorNuevo) {
                $valorAnterior = $datosAnteriores[$campo] ?? null;

                if ($valorAnterior != $valorNuevo) {
                    $respaldoPath = null;

                    if (!$esAdmin && in_array($campo, $this->camposFijos)) {
                        if ($this->respaldo_modificacion) {
                            $respaldoPath = $this->respaldo_modificacion->store('respaldos_modificaciones', 'public');
                        }
                    }

                    NaveModificacion::create([
                        'nave_id' => $this->nave->id,
                        // 2. Reemplazado auth()->id() por Auth::id()
                        'user_id' => Auth::id(),
                        'step_number' => $this->currentStep,
                        'campo' => $campo,
                        'valor_anterior' => is_array($valorAnterior) ? json_encode($valorAnterior) : $valorAnterior,
                        'valor_nuevo' => is_array($valorNuevo) ? json_encode($valorNuevo) : $valorNuevo,
                        'respaldo_path' => $respaldoPath,
                        'estado' => $esAdmin ? 'aprobada' : 'pendiente',
                        // 3. Reemplazado auth()->id() por Auth::id()
                        'aprobado_por' => $esAdmin ? Auth::id() : null,
                        'fecha_aprobacion' => $esAdmin ? now() : null,
                    ]);
                }
            }

            if ($esAdmin) {
                $this->ejecutarGuardadoReal($stepData);
                session()->flash('message', 'Modificación aplicada directamente por administrador.');
            } else {
                session()->flash('message', 'Su modificación ha sido enviada y quedó pendiente de aprobación por un administrador.');
            }

            return;
        }

        // --- FLUJO NORMAL DE CREACIÓN ---
        $this->ejecutarGuardadoReal($stepData);
    }

    // Método auxiliar interno para realizar el guardado físico real
    private function ejecutarGuardadoReal($stepData)
    {
        DB::table('nave_wizard_steps_data')->updateOrInsert(
            [
                'nave_id' => $this->nave->id,
                'step_number' => $this->currentStep,
            ],
            [
                'data' => json_encode($stepData),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // Actualizar datos generales en la tabla principal de naves
        $this->nave->update([
            'nombre' => $this->nombre_nave ?? $this->nave->nombre,
            'razon_social_armador' => $this->razon_social_armador ?? $this->nave->razon_social_armador,
            'rut_armador' => $this->rut_armador ?? $this->nave->rut_armador,
            'proveedor_posat' => $this->proveedor_posat ?? $this->nave->proveedor_posat,
            'current_step' => $this->currentStep,
        ]);
    }

    public function render()
    {
        return view('livewire.ficha-wizard');
    }

    public function finalizarFicha()
    {
        $this->nave->estado_registro = 'completada';
        $this->nave->save();

        // Actualizamos la propiedad para la vista
        $this->isCompletada = true;

        $this->dispatch('close-window');
    }
    public $confirmandoFinalizacion = false;
    public function pedirConfirmacionFinalizar()
    {
        $this->confirmandoFinalizacion = true;
    }

    public function cancelarFinalizacion()
    {
        $this->confirmandoFinalizacion = false;
    }
}
