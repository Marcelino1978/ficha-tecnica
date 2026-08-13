<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Sistema de Propulsión</label>
            <select wire:model.live="tipo_propulsion" class="select select-bordered w-full">
                <option value="">Seleccione...</option>
                <option value="diesel_convencional">Diesel mecánico convencional</option>
                <option value="diesel_electrico">Diesel-eléctrico (Generador diesel y propulsión eléctrica)</option>
                <option value="hibrido_paralelo">Hibrido paralelo (Motor diesel y electrico a la hélice)</option>
                <option value="electrico_100">Eléctrico 100%</option>
            </select>
        </div>
        <div>
            <label class="label font-medium">Tipo de fuente de energía</label>
            <select wire:model="tipo_fuente_energia" class="select select-bordered w-full">
                <option value="">Seleccione...</option>
                <option value="diesel">Diésel</option>
                <option value="bateria">Batería</option>
                <option value="diesel_bateria">Diésel + baterías</option>
            </select>
        </div>
    </div>

    @if(in_array($tipo_propulsion, ['diesel_convencional', 'hibrido_paralelo']))
        <div class="border-t pt-4 space-y-4">
            <h4 class="font-bold text-base">Motores de Combustión</h4>
            
            @foreach($motores_combustion as $index => $m)
                <div class="p-4 bg-base-200 rounded-lg space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-sm">Motor de Combustión N°{{ $index + 1 }}</span>
                        <button type="button" wire:click="removeMotorCombustion({{ $index }})" class="btn btn-error btn-sm">Eliminar Motor</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="label font-medium">Ralentí (RPM)</label>
                            <input type="number" wire:model="motores_combustion.{{ $index }}.ralenti" onwheel="this.blur()" placeholder="Ej: 600" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Consumo en ralentí (Lt/Hr)</label>
                            <input type="number" wire:model="motores_combustion.{{ $index }}.consumo_ralenti" onwheel="this.blur()" placeholder="Ej: 15" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Navegación (RPM)</label>
                            <input type="number" wire:model="motores_combustion.{{ $index }}.nav_rpm" onwheel="this.blur()" placeholder="Ej: 1800" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Consumo en navegación (Lt/Hr)</label>
                            <input type="number" wire:model="motores_combustion.{{ $index }}.consumo_nav" onwheel="this.blur()" placeholder="Ej: 120" class="input input-bordered w-full">
                        </div>
                    </div>

                    <div>
                        <label class="label font-medium">Tiene flujómetro</label>
                        <select wire:model="sensor_flujometro" class="select select-bordered w-full">
                            <option value="No">No</option>
                            <option value="Si">Sí</option>
                        </select>
                    </div>
                </div>
            @endforeach
            
            <button type="button" wire:click="addMotorCombustion" class="btn btn-secondary btn-sm">+ Agregar Motor Combustión</button>
        </div>
    @endif

    @if(in_array($tipo_propulsion, ['diesel_electrico', 'hibrido_paralelo', 'electrico_100']))
        <div class="border-t pt-4 space-y-4">
            <h4 class="font-bold text-base">Motores Eléctricos</h4>

            @foreach($motores_electricos as $index => $m)
                <div class="p-4 bg-base-200 rounded-lg space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-sm">Motor Eléctrico N°{{ $index + 1 }}</span>
                        <button type="button" wire:click="removeMotorElectrico({{ $index }})" class="btn btn-error btn-sm">Eliminar Motor</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="label font-medium">RPM máximas del motor</label>
                            <input type="number" wire:model="motores_electricos.{{ $index }}.rpm_maximas" onwheel="this.blur()" placeholder="Ej: 3000" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Potencia máxima (kW)</label>
                            <input type="number" step="0.1" wire:model="motores_electricos.{{ $index }}.potencia_kw" onwheel="this.blur()" placeholder="Ej: 250" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Voltaje de operación (V)</label>
                            <input type="number" wire:model="motores_electricos.{{ $index }}.voltaje_operacion" onwheel="this.blur()" placeholder="Ej: 690" class="input input-bordered w-full">
                        </div>
                    </div>
                </div>
            @endforeach
            
            <button type="button" wire:click="addMotorElectrico" class="btn btn-secondary btn-sm">+ Agregar Motor Eléctrico</button>
        </div>
    @endif
</div>