<div class="space-y-6">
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

    <div class="divider">Configuración</div>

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
</div>