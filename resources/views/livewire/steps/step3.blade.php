<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="label font-medium">Tipo de Nave</label>
        <select wire:model="tipo_nave" class="select select-bordered w-full">
            <option value="">Seleccione una opción</option>
            <option value="barcaza">Barcaza</option>
            <option value="catamaran">Catamarán</option>
            <option value="lancha_motor">Lancha Motor</option>
            <option value="motonave">Motonave</option>
            <option value="remolcador">Remolcador</option>
            <option value="wellboat">Wellboat</option>
        </select>
    </div>
    <div>
        <label class="label font-medium">Matrícula</label>
        <input type="text" wire:model="matricula" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Año de construcción</label>
        <input type="number" wire:model="anio_construccion" onwheel="this.blur()" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Fecha última carena</label>
        <input type="date" wire:model="fecha_ultima_carena" onwheel="this.blur()" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Velocidad de servicio (nudos)</label>
        <input type="number" step="0.1" wire:model="velocidad_servicio" onwheel="this.blur()" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Dotación mínima</label>
        <input type="number" wire:model="dotacion_minima" onwheel="this.blur()" class="input input-bordered w-full">
    </div>
</div>