<div class="space-y-6">
    <!-- Estanques Principales de Combustible -->
    <div class="space-y-4">
        <h3 class="font-bold text-lg">Estanques de Combustible</h3>
        @foreach($estanques_combustible as $index => $estanque)
            <div class="flex items-center gap-2">
                <span>Estanque N°{{ $index + 1 }}</span>
                <input type="number" wire:model="estanques_combustible.{{ $index }}.capacidad" placeholder="Capacidad (Litros)" class="input input-bordered w-full">
                <button type="button" wire:click="removeEstanqueCombustible({{ $index }})" class="btn btn-error btn-sm">X</button>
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
                <input type="text" wire:model="proveedor_telemetria" class="input input-bordered w-full">
            </div>
        @endif

        <div>
            <label class="label font-medium">Stock mínimo de seguridad (Litros)</label>
            <input type="number" wire:model="stock_seguridad" class="input input-bordered w-full">
        </div>
    </div>

    <!-- NUEVA SECCIÓN: Estanque independiente para distribución de combustible -->
    <div class="border-t pt-4">
        <label class="label font-medium">¿Tiene estanque independiente para distribución de combustible?</label>
        <select wire:model.live="posee_combustible_distribucion" class="select select-bordered w-full">
            <option value="No">No</option>
            <option value="Si">Sí</option>
        </select>

        @if($posee_combustible_distribucion == 'Si')
            <div class="mt-4 p-4 bg-base-200 rounded-lg space-y-4">
                <div>
                    <label class="label font-medium">Tiene sensor de nivel asociado a telemetría</label>
                    <select wire:model="sensor_telemetria_combustible" class="select select-bordered w-full">
                        <option value="No">No</option>
                        <option value="Si">Sí</option>
                    </select>
                </div>

                <div>
                    <label class="label font-medium">Estanques de distribución de combustible</label>
                    @foreach($estanques_combustible_distribucion as $index => $estanque)
                        <div class="flex items-center gap-2 mb-2">
                            <input type="number" wire:model="estanques_combustible_distribucion.{{ $index }}.capacidad_litros" placeholder="Capacidad (litros)" class="input input-bordered w-full">
                            <button type="button" wire:click="removeEstanqueCombustibleDistribucion({{ $index }})" class="btn btn-error btn-sm">X</button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addEstanqueCombustibleDistribucion" class="btn btn-primary btn-sm">+ Agregar estanque de combustible para distribución</button>
                </div>
            </div>
        @endif
    </div>
</div>