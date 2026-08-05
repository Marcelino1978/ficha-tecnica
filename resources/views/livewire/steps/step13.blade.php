<div class="space-y-4">
    <h3 class="font-bold text-lg">Fotografías de la Nave</h3>
    <p class="text-gray-500 text-sm">Puede subir varias imágenes de la nave.</p>

    @foreach($fotografias as $index => $foto)
        <div class="flex items-center gap-4 border p-3 rounded-lg">
            <input type="file" wire:model="fotografias.{{ $index }}" accept="image/*" class="file-input file-input-bordered w-full max-w-xs">
            
            @if ($fotografias[$index])
                <span class="text-success text-xs">Archivo seleccionado</span>
            @endif

            <button type="button" wire:click="removeFotografia({{ $index }})" class="btn btn-error btn-sm">X</button>
        </div>
    @endforeach

    <button type="button" wire:click="addFotografia" class="btn btn-secondary btn-sm">+ Agregar fotografía</button>
</div>