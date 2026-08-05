<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold mb-1">Información del Operador Logístico</h2>
        <p class="text-sm text-gray-500">Indique los datos de la empresa que opera comercialmente la nave en esta faena.</p>
    </div>

    <!-- Checkbox de conveniencia -->
    <div>
        <label class="cursor-pointer flex items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <input type="checkbox" wire:model.live="es_mismo_armador" class="checkbox checkbox-primary" />
            <span class="label-text font-medium text-gray-700 dark:text-gray-300">
                El operador logístico es el mismo Armador (Propietario)
            </span>
        </label>
    </div>

    <!-- Campos del Operador Logístico -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Razón Social -->
        <div>
            <label class="label font-medium">
                Razón Social Operador Logístico <span class="text-error">*</span>
            </label>
            <input type="text" 
                   wire:model="razon_social_operador" 
                   class="input input-bordered w-full uppercase {{ $es_mismo_armador ? 'bg-gray-100 dark:bg-gray-800 text-gray-500 cursor-not-allowed' : '' }}" 
                   placeholder="EJ: TRANSPORTES MARÍTIMOS S.A."
                   {{ $es_mismo_armador ? 'disabled' : '' }} />
            @error('razon_social_operador') <span class="text-error text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
        </div>

        <!-- RUT -->
        <div>
            <label class="label font-medium">
                RUT Operador Logístico <span class="text-error">*</span>
            </label>
            <input type="text" 
                   wire:model="rut_operador" 
                   wire:blur="validarRutOperadorCompleto"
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
                   class="input input-bordered w-full uppercase {{ !empty($rut_operador_error) ? 'input-error' : '' }} {{ $es_mismo_armador ? 'bg-gray-100 dark:bg-gray-800 text-gray-500 cursor-not-allowed' : '' }}" 
                   {{ $es_mismo_armador ? 'disabled' : '' }} />
            
            @if(!empty($rut_operador_error))
            <p class="text-error text-xs mt-1 font-bold">{{ $rut_operador_error }}</p>
            @endif
            @error('rut_operador') <span class="text-error text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
        </div>
    </div>

    <!-- Contactos del Operador (Estructura idéntica y eficiente al Step 1) -->
    <div class="border-t pt-4 space-y-4">
        <h3 class="font-bold text-lg">Contactos del Operador</h3>

        @foreach($contactos_operador as $index => $contacto)
        <div class="p-4 bg-base-200 rounded-lg space-y-3">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-sm">Contacto Operativo N°{{ $index + 1 }}</span>
                @if($index > 0)
                <button type="button" wire:click="removeContactoOperador({{ $index }})" class="btn btn-error btn-sm" {{ $es_mismo_armador ? 'disabled' : '' }}>Eliminar</button>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label font-medium">Email contacto operativo</label>
                    <input type="email" 
                           wire:model="contactos_operador.{{ $index }}.email" 
                           placeholder="correo@ejemplo.com" 
                           class="input input-bordered w-full {{ $es_mismo_armador ? 'bg-gray-100 dark:bg-gray-800 text-gray-500 cursor-not-allowed' : '' }}"
                           {{ $es_mismo_armador ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="label font-medium">Teléfono contacto operativo</label>
                    <input type="text" 
                           wire:model="contactos_operador.{{ $index }}.telefono" 
                           placeholder="+56..." 
                           class="input input-bordered w-full {{ $es_mismo_armador ? 'bg-gray-100 dark:bg-gray-800 text-gray-500 cursor-not-allowed' : '' }}"
                           {{ $es_mismo_armador ? 'disabled' : '' }}>
                </div>
            </div>
        </div>
        @endforeach

        <button type="button" 
                wire:click="addContactoOperador" 
                class="btn btn-secondary btn-sm"
                {{ $es_mismo_armador ? 'disabled' : '' }}>
            + Agregar Contacto Operativo
        </button>
    </div>
</div>