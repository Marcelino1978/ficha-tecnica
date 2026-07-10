<div class="space-y-4">
    <h3 class="font-bold text-lg">Estanques de Agua</h3>
    @foreach($estanques_agua as $index => $estanque)
        <div class="flex items-center gap-2">
            <span>Estanque N°{{ $index + 1 }}</span>
            <input type="number" wire:model="estanques_agua.{{ $index }}.capacidad" placeholder="Capacidad (Litros)" class="input input-bordered w-full">
            <button type="button" wire:click="removeEstanqueAgua({{ $index }})" class="btn btn-error btn-sm">X</button>
        </div>
    @endforeach
    <button type="button" wire:click="addEstanqueAgua" class="btn btn-secondary btn-sm">+ Agregar estanque agua</button>
</div>