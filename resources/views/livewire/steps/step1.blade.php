<div class="space-y-6">
    <!-- Campos con mayúsculas automáticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Nombre de la nave</label>
            <input type="text" wire:model.live="nombre_nave" class="input input-bordered w-full uppercase">
        </div>
        <div>
            <label class="label font-medium">Señal de llamada</label>
            <input type="text" wire:model.live="senal_llamada" placeholder="Ej: CA1234" class="input input-bordered w-full uppercase">
        </div>
    </div>

    <!-- Nuevo campo Armador -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Razón Social -->
        <div>
            <label class="label font-medium">Razón Social</label>
            <input type="text" wire:model.live="razon_social" class="input input-bordered w-full uppercase">
        </div>

        <!-- RUT -->
        <div>
            <label class="label font-medium">RUT (Ej: 12345678-9)</label>
            <input type="text"
                wire:model.live.debounce.500ms="rut_armador"
                placeholder="12345678-9"
                maxlength="10"
                class="input input-bordered w-full {{ !empty($rut_error) ? 'input-error' : '' }}">

            @if(!empty($rut_error))
            <p class="text-error text-xs mt-1 font-bold">{{ $rut_error }}</p>
            @endif
        </div>
    </div>

    <!-- POSAT -->
    <div>
        <label class="label font-medium">Proveedor de POSAT</label>
        <select wire:model.live="proveedor_posat" class="select select-bordered w-full">
            <option value="">Seleccione...</option>
            <option value="CUNLOGAN">CUNLOGAN</option>
            <option value="MARIMSYS">MARIMSYS</option>
            <option value="TECSAT">TECSAT</option>
            <option value="GLOBALSTAR">GLOBALSTAR</option>
            <option value="Otro">Otro</option>
        </select>
    </div>

    @if($proveedor_posat == 'Otro')
    <div>
        <label class="label font-medium">Especifique nombre del Proveedor</label>
        <input type="text" wire:model="otro_proveedor_posat" class="input input-bordered w-full uppercase">
    </div>
    @endif

    <!-- Contactos -->
    <div class="space-y-4 border-t pt-4">
        <h3 class="font-bold text-lg">Contactos</h3>
        
        @foreach($contactos as $index => $contacto)
        <div class="p-4 bg-base-200 rounded-lg space-y-3">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-sm">Contacto N°{{ $index + 1 }}</span>
                @if($index > 0)
                <button type="button" wire:click="removeContacto({{ $index }})" class="btn btn-error btn-sm">Eliminar</button>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label font-medium">Email contacto</label>
                    <input type="email" wire:model="contactos.{{ $index }}.email" placeholder="correo@ejemplo.com" class="input input-bordered w-full">
                </div>
                <div>
                    <label class="label font-medium">Teléfono contacto</label>
                    <input type="text" wire:model="contactos.{{ $index }}.telefono" placeholder="+56..." class="input input-bordered w-full">
                </div>
            </div>
        </div>
        @endforeach

        <button type="button" wire:click="addContacto" class="btn btn-secondary btn-sm">+ Agregar Contacto</button>
    </div>
</div>