<div class="grid grid-cols-1 gap-4">
    <div>
        <label class="label font-medium">Nombre de la nave</label>
        <input type="text" wire:model="nombre_nave" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Señal de llamada</label>
        <input type="text" wire:model="senal_llamada" class="input input-bordered w-full">
    </div>
    <div>
        <label class="label font-medium">Operador Logístico</label>
        <input type="text" wire:model="operador_logistico" class="input input-bordered w-full">
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Email</label>
            <input type="email" wire:model="email" class="input input-bordered w-full">
        </div>
        <div>
            <label class="label font-medium">Teléfono</label>
            <input type="text" wire:model="telefono" class="input input-bordered w-full">
        </div>
    </div>
</div>