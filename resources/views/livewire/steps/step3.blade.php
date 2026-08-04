<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <div class="flex items-center gap-1">
            <label class="label font-medium">Arqueo Bruto</label>
            <div class="tooltip tooltip-right" data-tip="Tamaño total de la nave. Se calcula sumando el volumen de todos los compartimentos de la nave, incluyendo bodegas, camarotes, salas de máquinas y otros espacios cerrados.">
                <span class="cursor-pointer badge badge-sm badge-info font-bold">?</span>
            </div>
        </div>
        <input type="number" step="0.01" wire:model="arqueo_bruto" class="input input-bordered w-full">
    </div>
    <div>
            <div class="flex items-center gap-1">
                <label class="label">Arqueo Neto</label>
                <div class="tooltip tooltip-right" data-tip="Capacidad utilizable de la nave, se determina en base a todos los espacios cerrados de la nave destinados a carga.">
                    <span class="cursor-pointer badge badge-sm badge-info font-bold">?</span>
                </div>
            </div>    
            <input type="text" wire:model="arqueo_neto" class="input input-bordered w-full">
        </div>
    <div>
        <label class="label font-medium">Eslora (m)</label>
        <input type="number" step="0.01" wire:model="eslora" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Manga (m)</label>
        <input type="number" step="0.01" wire:model="manga" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Puntal (m)</label>
        <input type="number" step="0.01" wire:model="puntal" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Calado Mínimo (m)</label>
        <input type="number" step="0.01" wire:model="calado_minimo" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Calado Máximo (m)</label>
        <input type="number" step="0.01" wire:model="calado_maximo" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Habitabilidad (m²)</label>
        <input type="number" step="0.01" wire:model="habitabilidad" class="input input-bordered w-full">
    </div>
</div>