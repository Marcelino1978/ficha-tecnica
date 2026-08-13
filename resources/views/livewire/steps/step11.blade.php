<div class="space-y-6">
    <!-- Estanques Principales de Combustible -->
    <div class="space-y-4">
        <h3 class="font-bold text-lg">Estanques de Combustible</h3>
        
        @foreach($estanques_combustible as $index => $estanque)
            <div class="p-4 bg-base-200 rounded-lg space-y-3">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-sm">Estanque N°{{ $index + 1 }}</span>
                    <button type="button" wire:click="removeEstanqueCombustible({{ $index }})" class="btn btn-error btn-sm">Eliminar estanque</button>
                </div>

                <div>
                    <label class="label font-medium">Capacidad (Litros)</label>
                    <input type="number" wire:model="estanques_combustible.{{ $index }}.capacidad" onwheel="this.blur()" placeholder="Ej: 20000" class="input input-bordered w-full">
                </div>
            </div>
        @endforeach
        
        <button type="button" wire:click="addEstanqueCombustible" class="btn btn-secondary btn-sm">+ Agregar estanque</button>
    </div>

    <div class="divider">Configuración General</div>

    <!-- Configuración principal de telemetría y stock -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">¿Cuenta la nave con telemetría?</label>
            <select wire:model.live="telemetria_combustible" class="select select-bordered w-full">
                <option value="">Seleccione...</option>
                <option value="si">Sí</option>
                <option value="no">No</option>
            </select>
        </div>

        @if($telemetria_combustible == 'si')
            <div>
                <label class="label font-medium">Proveedor de telemetría</label>
                <input type="text" wire:model="proveedor_telemetria" placeholder="Ej: Empresa GPS" class="input input-bordered w-full">
            </div>
        @endif

        <div>
            <label class="label font-medium">Stock mínimo de seguridad (Litros)</label>
            <input type="number" wire:model="stock_seguridad" onwheel="this.blur()" placeholder="Ej: 1500" class="input input-bordered w-full">
        </div>
    </div>

    <!-- SECCIÓN: Estanque independiente para distribución de combustible -->
    <div class="border-t pt-4 space-y-4">
        <label class="label font-medium">¿Tiene estanque independiente para distribución de combustible?</label>
        <select wire:model.live="posee_combustible_distribucion" class="select select-bordered w-full">
            <option value="No">No</option>
            <option value="Si">Sí</option>
        </select>

        @if($posee_combustible_distribucion == 'Si')
            <div class="p-4 bg-base-200 rounded-lg space-y-4">
                <div>
                    <label class="label font-medium">Tiene sensor de nivel asociado a telemetría</label>
                    <select wire:model="sensor_telemetria_combustible" class="select select-bordered w-full">
                        <option value="No">No</option>
                        <option value="Si">Sí</option>
                    </select>
                </div>

                <div class="space-y-4">
                    <label class="label font-medium">Estanques de distribución de combustible</label>
                    
                    @foreach($estanques_combustible_distribucion as $index => $estanque)
                        <div class="p-4 bg-base-100 rounded-lg space-y-3 border border-base-300">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-sm">Estanque de distribución de combustible N°{{ $index + 1 }}</span>
                                <button type="button" wire:click="removeEstanqueCombustibleDistribucion({{ $index }})" class="btn btn-error btn-sm">Eliminar estanque</button>
                            </div>

                            <div>
                                <label class="label font-medium">Capacidad (litros)</label>
                                <input type="number" wire:model="estanques_combustible_distribucion.{{ $index }}.capacidad_litros" onwheel="this.blur()" placeholder="Ej: 5000" class="input input-bordered w-full">
                            </div>
                        </div>
                    @endforeach
                    
                    <button type="button" wire:click="addEstanqueCombustibleDistribucion" class="btn btn-primary btn-sm">+ Agregar estanque de combustible para distribución</button>
                </div>
            </div>
        @endif
    </div>
</div>