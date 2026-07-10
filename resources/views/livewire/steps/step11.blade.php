<div class="space-y-4">
    <h3 class="font-bold text-lg">Generadores</h3>
    <p class="text-gray-500 text-sm">Agregue los generadores de la nave y su respectivo consumo.</p>
    
    @foreach($generadores as $index => $gen)
        <div class="flex items-center gap-2">
            <span class="font-bold">Generador N°{{ $index + 1 }}</span>
            <input type="number" step="0.1" wire:model="generadores.{{ $index }}.consumo" placeholder="Consumo (Lt/hr)" class="input input-bordered w-full">
            <button type="button" wire:click="removeGenerador({{ $index }})" class="btn btn-error btn-sm">X</button>
        </div>
    @endforeach
    
    <button type="button" wire:click="addGenerador" class="btn btn-secondary btn-sm">+ Agregar generador</button>
</div>