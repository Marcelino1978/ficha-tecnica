<div class="space-y-6">
    <!-- Estanques de Agua para Consumo -->
    <div>
        <h3 class="font-bold text-lg">Agua granel para consumo</h3>
        <label class="label font-medium">Estanque de Agua</label>
        @foreach($estanques_agua as $index => $estanque)
            <div class="flex items-center gap-2 mb-2">
                <input type="number" wire:model="estanques_agua.{{ $index }}.capacidad" placeholder="Capacidad (litros)" class="input input-bordered w-full">
                <button type="button" wire:click="removeEstanqueAgua({{ $index }})" class="btn btn-error btn-sm">X</button>
            </div>
        @endforeach
        <button type="button" wire:click="addEstanqueAgua" class="btn btn-secondary btn-sm">+ Agregar estanque</button>
    </div>

    <!-- Agua para Distribución -->
    <div class="border-t pt-4">
        <label class="label font-medium">¿Tiene estanque de agua a granel para distribución?</label>
        <select wire:model.live="posee_agua_distribucion" class="select select-bordered w-full">
            <option value="No">No</option>
            <option value="Si">Sí</option>
        </select>

        @if($posee_agua_distribucion == 'Si')
            <div class="mt-4 p-4 bg-base-200 rounded-lg space-y-4">
                <div>
                    <label class="label font-medium">Tiene sensor de nivel con telemetría</label>
                    <select wire:model="sensor_telemetria" class="select select-bordered w-full">
                        <option value="No">No</option>
                        <option value="Si">Sí</option>
                    </select>
                </div>

                <div>
                    <label class="label font-medium">Estanques de distribución</label>
                    @foreach($estanques_distribucion as $index => $estanque)
                        <div class="flex items-center gap-2 mb-2">
                            <input type="number" wire:model="estanques_distribucion.{{ $index }}.capacidad_litros" placeholder="Capacidad (litros)" class="input input-bordered w-full">
                            <button type="button" wire:click="removeEstanqueDistribucion({{ $index }})" class="btn btn-error btn-sm">X</button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addEstanqueDistribucion" class="btn btn-primary btn-sm">+ Agregar estanque de agua para distribución</button>
                </div>
            </div>
        @endif
    </div>
</div>