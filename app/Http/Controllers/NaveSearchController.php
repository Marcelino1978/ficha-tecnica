<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nave;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NaveSearchController extends Controller
{
    public function procesarBusqueda(Request $request)
    {
        // Validar que se haya ingresado la señal de llamada
        $request->validate([
            'senal_llamada' => 'required|string|max:50',
        ]);

        $senalLlamada = strtoupper(trim($request->senal_llamada));

        // Buscar si la nave ya existe en la base de datos
        $nave = Nave::where('senal_llamada', $senalLlamada)->first();



        if ($nave) {
            if ($nave->estado_registro === 'completada') {
                // Si ya está lista, podrías redirigir a una vista de "solo lectura" o permitir re-editar
                return redirect()->route('ficha.wizard', ['nave' => $nave->id])
                    ->with('status', 'Esta ficha ya está completada.');
            }
            // Si ya existe: Redirigir al Wizard con el ID de la nave existente
            return redirect()->route('ficha.wizard', ['nave' => $nave->id])
                ->with('status', 'La nave ya se encuentra registrada en el sistema. Estás visualizando su ficha técnica.');
        } else {
            // Si no existe: Crear un registro nuevo en blanco (en proceso) asociado a la empresa del usuario
            $nuevaNave = Nave::create([
                'senal_llamada' => $senalLlamada,
                'user_id' => Auth::id(),
                'empresa_armadora_id' => Auth::user()->empresa_id ?? null,
                'estado_registro' => 'en_proceso',
                'current_step' => 1,
            ]);

            // Pre-guardar el Paso 1 con la señal de llamada para que aparezca completada en el formulario
            DB::table('nave_wizard_steps_data')->updateOrInsert(
                [
                    'nave_id' => $nuevaNave->id,
                    'step_number' => 1,
                ],
                [
                    'data' => json_encode([
                        'senal_llamada' => $senalLlamada,
                        'nombre_nave' => '',
                        'razon_social_armador' => '',
                        'rut_armador' => '',
                        'proveedor_posat' => '',
                        'otro_proveedor_posat' => '',
                        'contactos' => [['email' => '', 'telefono' => '+56']]
                    ]),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            // Redirigir al Wizard para comenzar a rellenar el Paso 1 en la nueva pestaña
            return redirect()->route('ficha.wizard', ['nave' => $nuevaNave->id]);
        }
    }
}
