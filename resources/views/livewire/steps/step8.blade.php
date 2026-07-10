<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Sistema de Propulsión</label>
            <select wire:model.live="tipo_propulsion" class="select select-bordered w-full">
                <option value="">Seleccione...</option>
                <option value="diesel_convencional">Diesel mecánico convencional</option>
                <option value="diesel_electrico">Diesel eléctrico</option>
                <option value="hibrido_paralelo">Hibrido paralelo</option>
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
        <div class="divider">Motores de Combustión</div>
        @foreach($motores_combustion as $index => $m)
            <div class="grid grid-cols-4 gap-2 bg-gray-50 p-4 rounded-lg">
                <div class="col-span-4 font-bold">Motor N°{{ $index + 1 }}</div>
                <input type="number" wire:model="motores_combustion.{{ $index }}.ralenti" placeholder="Ralentí RPM" class="input input-bordered">
                <input type="number" wire:model="motores_combustion.{{ $index }}.consumo_ralenti" placeholder="Consumo Lt/Hr" class="input input-bordered">
                <input type="number" wire:model="motores_combustion.{{ $index }}.nav_rpm" placeholder="Navegación RPM" class="input input-bordered">
                <input type="number" wire:model="motores_combustion.{{ $index }}.consumo_nav" placeholder="Consumo Lt/Hr" class="input input-bordered">
                <button type="button" wire:click="removeMotorCombustion({{ $index }})" class="btn btn-error btn-xs col-span-4">Eliminar Motor</button>
            </div>
        @endforeach
        <button type="button" wire:click="addMotorCombustion" class="btn btn-secondary btn-sm">+ Agregar Motor Combustión</button>
    @endif

    @if(in_array($tipo_propulsion, ['diesel_electrico', 'hibrido_paralelo', 'electrico_100']))
        <div class="divider">Motores Eléctricos</div>
        @foreach($motores_electricos as $index => $m)
            <div class="flex gap-2 items-center">
                <span class="font-bold">Motor Eléctrico N°{{ $index + 1 }}</span>
                <input type="number" wire:model="motores_electricos.{{ $index }}.potencia_kw" placeholder="Potencia (kW)" class="input input-bordered w-full">
                <button type="button" wire:click="removeMotorElectrico({{ $index }})" class="btn btn-error btn-sm">X</button>
            </div>
        @endforeach
        <button type="button" wire:click="addMotorElectrico" class="btn btn-secondary btn-sm">+ Agregar Motor Eléctrico</button>
    @endif
</div>