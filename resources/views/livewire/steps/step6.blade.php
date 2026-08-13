<div class="space-y-6">
    <!-- Estanques de Agua para Consumo -->
    <div class="space-y-4">
        <h3 class="font-bold text-lg">Agua granel para consumo</h3>
        
        @foreach($estanques_agua as $index => $estanque)
            <div class="p-4 bg-base-200 rounded-lg space-y-3">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-sm">Estanque N°{{ $index + 1 }}</span>
                    <button type="button" wire:click="removeEstanqueAgua({{ $index }})" class="btn btn-error btn-sm">Eliminar estanque</button>
                </div>

                <div>
                    <label class="label font-medium">Capacidad (litros)</label>
                    <input type="number" wire:model="estanques_agua.{{ $index }}.capacidad" onwheel="this.blur()" placeholder="Ej: 5000" class="input input-bordered w-full">
                </div>
            </div>
        @endforeach
        
        <button type="button" wire:click="addEstanqueAgua" class="btn btn-secondary btn-sm">+ Agregar estanque</button>
    </div>

    <!-- Agua para Distribución -->
    <div class="border-t pt-4 space-y-4">
        <label class="label font-medium">¿Tiene estanque de agua a granel para distribución?</label>
        <select wire:model.live="posee_agua_distribucion" class="select select-bordered w-full">
            <option value="No">No</option>
            <option value="Si">Sí</option>
        </select>

        @if($posee_agua_distribucion == 'Si')
            <div class="p-4 bg-base-200 rounded-lg space-y-4">
                <div>
                    <label class="label font-medium">Tiene sensor de nivel con telemetría</label>
                    <select wire:model="sensor_telemetria" class="select select-bordered w-full">
                        <option value="No">No</option>
                        <option value="Si">Sí</option>
                    </select>
                </div>

                <div class="space-y-4">
                    <label class="label font-medium">Estanques de distribución</label>
                    
                    @foreach($estanques_distribucion as $index => $estanque)
                        <div class="p-4 bg-base-100 rounded-lg space-y-3 border border-base-300">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-sm">Estanque de distribución N°{{ $index + 1 }}</span>
                                <button type="button" wire:click="removeEstanqueDistribucion({{ $index }})" class="btn btn-error btn-sm">Eliminar estanque</button>
                            </div>

                            <div>
                                <label class="label font-medium">Capacidad (litros)</label>
                                <input type="number" wire:model="estanques_distribucion.{{ $index }}.capacidad_litros" onwheel="this.blur()" placeholder="Ej: 10000" class="input input-bordered w-full">
                            </div>
                        </div>
                    @endforeach
                    
                    <button type="button" wire:click="addEstanqueDistribucion" class="btn btn-primary btn-sm">+ Agregar estanque de agua para distribución</button>
                </div>
            </div>
        @endif
    </div>
</div>