<div class="space-y-4">
    <h3 class="font-bold text-lg">Estanques de Ensilaje</h3>
    @foreach($estanques_ensilaje as $index => $estanque)
        <div class="flex items-center gap-2">
            <span>Estanque N°{{ $index + 1 }}</span>
            <input type="number" wire:model="estanques_ensilaje.{{ $index }}.capacidad" onwheel="this.blur()" placeholder="Capacidad (m³)" class="input input-bordered w-full">
            <button type="button" wire:click="removeEstanqueEnsilaje({{ $index }})" class="btn btn-error btn-sm">X</button>
        </div>
    @endforeach
    <button type="button" wire:click="addEstanqueEnsilaje" class="btn btn-secondary btn-sm">+ Agregar estanque ensilaje</button>
</div>