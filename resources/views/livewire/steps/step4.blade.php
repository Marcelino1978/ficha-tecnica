<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Carga máxima peso (Ton)</label>
            <input type="number" wire:model="carga_maxima" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label font-medium">Volumen (m³)</label>
            <input type="number" wire:model="volumen" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label font-medium">Área máxima superficie (m²)</label>
            <input type="number" wire:model="area_superficie" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label font-medium">Metros lineales (m)</label>
            <input type="number" wire:model="metros_lineales" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label font-medium">Rodados (unidades)</label>
            <input type="number" wire:model="rodados" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label font-medium">Pasajeros (personas)</label>
            <input type="number" wire:model="pasajeros" class="input input-bordered w-full">
        </div>
    </div>

    <div class="divider">Grúas</div>

    <div class="space-y-2">
        @foreach($gruas as $index => $grua)
            <div class="flex items-center gap-2">
                <span class="font-bold">Grúa N°{{ $index + 1 }}</span>
                <input type="number" wire:model="gruas.{{ $index }}.capacidad" placeholder="Capacidad (Ton)" class="input input-bordered w-full">
                <button type="button" wire:click="removeGrua({{ $index }})" class="btn btn-error btn-sm">X</button>
            </div>
        @endforeach
        
        <button type="button" wire:click="addGrua" class="btn btn-secondary btn-sm">+ Agregar grúa</button>
    </div>
</div>