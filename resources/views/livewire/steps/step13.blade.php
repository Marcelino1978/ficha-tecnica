<div class="space-y-4 relative">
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

    <div>
        <button type="button" wire:click="addFotografia" class="btn btn-secondary btn-sm">+ Agregar fotografía</button>
    </div>

    <!-- BANNER FLOTANTE DE ADVERTENCIA -->
    @if($confirmandoFinalizacion)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full shadow-xl space-y-4">
            <h3 class="text-lg font-bold text-gray-900">Confirmar Finalización</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Cualquier modificación que desee realizar a la ficha posterior a esto deberá ser aprobada por un administrador. ¿Está seguro de finalizar y guardar la ficha?
            </p>
            
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" 
                    wire:click="cancelarFinalizacion" 
                    class="btn bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 font-semibold">
                    Cancelar
                </button>

                <button type="button" 
                    wire:click="finalizarFicha" 
                    class="btn bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 font-semibold">
                    Guardar
                </button>
            </div>
        </div>
    </div>
    @endif

    <script>
        window.addEventListener('close-window', event => {
            window.close();
        });
    </script>
</div>