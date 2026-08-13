@if($tipo_nave === 'wellboat')
    <div class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="label font-medium">Cantidad de estanques wells</label>
                <input type="number" wire:model="cantidad_wells" onwheel="this.blur()" class="input input-bordered w-full">
            </div>
            <div>
                <label class="label font-medium">Volumen por estanque (m³)</label>
                <input type="number" wire:model="vol_por_estanque" onwheel="this.blur()" class="input input-bordered w-full">
            </div>
            <div>
                <label class="label font-medium">Volumen total (m³)</label>
                <input type="number" wire:model="vol_total_transporte" onwheel="this.blur()"  class="input input-bordered w-full">
            </div>
            <div>
                <label class="label font-medium">Configuración estanques</label>
                <select wire:model="configuracion_estanques" class="select select-bordered w-full">
                    <option value="independientes">Bodegas independientes en paralelo</option>
                    <option value="enterizas">Bodegas enterizas de banda a banda</option>
                </select>
            </div>
        </div>

        <!-- Tarjetas para Sistemas de Oxigenación y Tratamiento -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <!-- Sistema de oxigenación -->
            <div class="p-4 bg-base-200 rounded-lg space-y-3">
                <label class="label font-semibold text-sm">Sistema de oxigenación</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="sistema_oxigenacion" value="PSA" class="checkbox"> Planta PSA/VPSA</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="sistema_oxigenacion" value="LOX" class="checkbox"> Oxígeno líquido (LOX)</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="sistema_oxigenacion" value="Cilindros" class="checkbox"> Cilindros emergencia</label>
                </div>
            </div>

            <!-- Sistema de tratamiento de agua -->
            <div class="p-4 bg-base-200 rounded-lg space-y-3">
                <label class="label font-semibold text-sm">Sistema de tratamiento de agua</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="sistema_tratamiento" value="UV" class="checkbox"> UV</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="sistema_tratamiento" value="Ozono" class="checkbox"> Ozono</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="sistema_tratamiento" value="Filtros" class="checkbox"> Filtros</label>
                </div>
            </div>
        </div>

        <div>
            <label class="label font-medium">¿Tiene sistema de recirculación de agua?</label>
            <select wire:model="sistema_recirculacion" class="select select-bordered w-full">
                <option value="">Seleccione...</option>
                <option value="si">Sí</option>
                <option value="no">No</option>
            </select>
        </div>

        <div>
            <label class="label font-medium">Capacidad máxima de biomasa (Toneladas)</label>
            <input type="number" wire:model="capacidad_biomasa" onwheel="this.blur()" class="input input-bordered w-full">
        </div>
    </div>
@else
    <div class="p-8 border-2 border-dashed border-gray-300 rounded-lg text-center">
        <p class="text-gray-500">Esta sección solo aplica para naves tipo <b>Wellboat</b>.</p>
        <p class="text-sm mt-2">Actualmente tu nave está registrada como: <b>{{ $tipo_nave ?: 'No definido' }}</b></p>
    </div>
@endif