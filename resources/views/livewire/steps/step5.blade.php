<div class="space-y-6">
    <!-- Campos de Carga con su Label -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label">Carga máxima (ton)</label>
            <input type="text" wire:model="carga_maxima" onwheel="this.blur()" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label">Área superficie (m²)</label>
            <input type="text" wire:model="area_superficie" onwheel="this.blur()" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label">Metros lineales (m)</label>
            <input type="text" wire:model="metros_lineales" onwheel="this.blur()" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label">Rodados (Cantidad ramplas)</label>
            <input type="text" wire:model="rodados" onwheel="this.blur()" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label">Pasajeros</label>
            <input type="text" wire:model="pasajeros" onwheel="this.blur()"  class="input input-bordered w-full">
        </div>
    </div>

    <!-- Bodegas bajo cubierta -->
    <div class="border-t pt-4 space-y-4">
        <label class="label font-medium">¿Posee bodegas bajo cubierta?</label>
        <select wire:model.live="posee_bodegas" class="select select-bordered w-full">
            <option value="No">No</option>
            <option value="Si">Sí</option>
        </select>

        @if($posee_bodegas == 'Si')
            <div class="space-y-4">
                @foreach($bodegas as $index => $bodega)
                    <div class="p-4 bg-base-200 rounded-lg space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-sm">Bodega N°{{ $index + 1 }}</span>
                            <button type="button" wire:click="removeBodega({{ $index }})" class="btn btn-error btn-sm">Eliminar bodega</button>
                        </div>

                        <div>
                            <label class="label font-medium">Capacidad (m³)</label>
                            <input type="number" wire:model="bodegas.{{ $index }}.capacidad_m3" onwheel="this.blur()" placeholder="Ej: 150" class="input input-bordered w-full">
                        </div>
                    </div>
                @endforeach
                <button type="button" wire:click="addBodega" class="btn btn-secondary btn-sm">+ Agregar bodega</button>
            </div>
        @endif
    </div>

    <!-- Grúas con Marca, Modelo, Operación Mínima y Máxima -->
    <div class="border-t pt-4">
        <h4 class="font-bold mb-2">Grúas</h4>
        @foreach($gruas as $index => $grua)
            <div class="p-4 bg-base-200 rounded-lg mb-4 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-sm">Grúa N°{{ $index + 1 }}</span>
                    <button type="button" wire:click="removeGrua({{ $index }})" class="btn btn-error btn-sm">Eliminar grúa</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Marca -->
                    <div>
                        <label class="label font-medium">Marca</label>
                        <input type="text" wire:model="gruas.{{ $index }}.marca" placeholder="Ej: Palfinger" class="input input-bordered w-full">
                    </div>

                    <!-- Modelo -->
                    <div>
                        <label class="label font-medium">Modelo</label>
                        <input type="text" wire:model="gruas.{{ $index }}.modelo" placeholder="Ej: PK 32080" class="input input-bordered w-full">
                    </div>

                    <!-- Distancia Mínima -->
                    <div>
                        <div class="flex items-center gap-1">
                            <label class="label font-medium">Distancia mínima (m)</label>
                            <div class="tooltip tooltip-right" data-tip="Distancia del primer tramo de la grúa">
                                <span class="cursor-pointer badge badge-sm badge-info font-bold">?</span>
                            </div>
                        </div>
                        <input type="number" wire:model="gruas.{{ $index }}.distancia_min" onwheel="this.blur()" placeholder="Ej: 3" class="input input-bordered w-full">
                    </div>

                    <!-- Capacidad Mínima -->
                    <div>
                        <label class="label font-medium">Capacidad a distancia mín. (ton)</label>
                        <input type="number" wire:model="gruas.{{ $index }}.capacidad_min" onwheel="this.blur()"  placeholder="Ej: 3" class="input input-bordered w-full">
                    </div>

                    <!-- Distancia Máxima -->
                    <div>
                        <div class="flex items-center gap-1">
                            <label class="label font-medium">Distancia máxima (m)</label>
                            <div class="tooltip tooltip-right" data-tip="Distancia máxima con todos los tramos extendidos">
                                <span class="cursor-pointer badge badge-sm badge-info font-bold">?</span>
                            </div>
                        </div>
                        <input type="number" wire:model="gruas.{{ $index }}.distancia_max" onwheel="this.blur()"  placeholder="Ej: 10" class="input input-bordered w-full">
                    </div>

                    <!-- Capacidad Máxima -->
                    <div>
                        <label class="label font-medium">Capacidad a distancia máx. (ton)</label>
                        <input type="number" wire:model="gruas.{{ $index }}.capacidad_max" onwheel="this.blur()"  placeholder="Ej: 1" class="input input-bordered w-full">
                    </div>
                </div>
            </div>
        @endforeach
        <button type="button" wire:click="addGrua" class="btn btn-primary btn-sm">+ Agregar grúa</button>
    </div>
</div>