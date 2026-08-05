<div class="space-y-6">
    <!-- Campos con mayúsculas instantáneas por CSS y sin lag -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Nombre de la nave</label>
            <input type="text"
                wire:model="nombre_nave"
                class="input input-bordered w-full uppercase"
                placeholder="NOMBRE DE LA NAVE">
        </div>
        <div>
            <label class="label font-medium">Señal de llamada</label>
            <input type="text"
                wire:model="senal_llamada"
                placeholder="Ej: CA1234"
                class="input input-bordered w-full uppercase">
        </div>
    </div>

    <!-- Razón Social Armador -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label font-medium">Razón Social Armador</label>
            <input type="text"
                wire:model="razon_social_armador"
                class="input input-bordered w-full uppercase"
                placeholder="RAZÓN SOCIAL S.A.">
        </div>

        <div>
            <label class="label font-medium">RUT (Ej: 12345678-9)</label>
            <input type="text"
                wire:model="rut_armador"
                wire:blur="validarRutCompleto"
                x-data="{
                    formatRut(value) {
                        let clean = value.replace(/[^0-9kK]/g, '').toUpperCase();
                        if (clean.length === 0) return '';
                        let cuerpo = clean.slice(0, -1);
                        let dv = clean.slice(-1);
                        if (cuerpo.length === 0) return dv;
                        return cuerpo + '-' + dv;
                    }
                }"
                x-on:input="$el.value = formatRut($el.value); $dispatch('input', $el.value)"
                placeholder="12345678-9"
                maxlength="12"
                class="input input-bordered w-full uppercase {{ !empty($rut_error) ? 'input-error' : '' }}">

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

    <!-- Contactos del Armador (Estructura unificada) -->
    <div class="space-y-4 border-t pt-4">
        <h3 class="font-bold text-lg">Contactos del Armador</h3>

        @foreach($contactos as $index => $contacto)
        <div class="p-4 bg-base-200 rounded-lg space-y-3">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-sm">Contacto Armador N°{{ $index + 1 }}</span>
                @if($index > 0)
                <button type="button" wire:click="removeContacto({{ $index }})" class="btn btn-error btn-sm">Eliminar</button>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label font-medium">Email contacto armador</label>
                    <input type="email" wire:model="contactos.{{ $index }}.email" placeholder="correo@ejemplo.com" class="input input-bordered w-full">
                </div>
                <div>
                    <label class="label font-medium">Teléfono contacto armador</label>
                    <input type="text" wire:model="contactos.{{ $index }}.telefono" placeholder="+56..." class="input input-bordered w-full">
                </div>
            </div>
        </div>
        @endforeach

        <button type="button" wire:click="addContacto" class="btn btn-secondary btn-sm">+ Agregar Contacto Armador</button>
    </div>
</div>