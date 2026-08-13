<div class="space-y-6">
    @if($tipo_propulsion == 'diesel_electrico')
        <!-- SECCIÓN 1: PLANTA DE ENERGÍA PRINCIPAL -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg">Planta de energía principal (propulsión y servicios)</h3>
            <p class="text-gray-500 text-sm">Ingrese los datos de los motores diésel que actúan como generadores para alimentar los motores eléctricos de navegación y todos los sistemas del buque (Planta centralizada).</p>
            
            @foreach($plantas_energia_principal as $index => $planta)
                <div class="p-4 bg-base-200 rounded-lg mb-4 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-sm">Planta Generadora N°{{ $index + 1 }}</span>
                        <button type="button" wire:click="removePlantaEnergiaPrincipal({{ $index }})" class="btn btn-error btn-sm">Eliminar</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="label font-medium">RPM fijas de operación</label>
                            <input type="number" wire:model="plantas_energia_principal.{{ $index }}.rpm" onwheel="this.blur()" placeholder="Ej: 1800" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Consumo a carga mínima (Lt/Hr)</label>
                            <input type="number" step="0.1" wire:model="plantas_energia_principal.{{ $index }}.consumo_minima" onwheel="this.blur()" placeholder="Ej: 50" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Consumo a máxima carga eléctrica (Lt/Hr)</label>
                            <input type="number" step="0.1" wire:model="plantas_energia_principal.{{ $index }}.consumo_maxima_electrica" onwheel="this.blur()" placeholder="Ej: 150" class="input input-bordered w-full">
                        </div>
                    </div>
                </div>
            @endforeach
            
            <button type="button" wire:click="addPlantaEnergiaPrincipal" class="btn btn-secondary btn-sm">+ Agregar planta generadora</button>
        </div>
    @else
        <!-- SECCIÓN 2: GENERADORES AUXILIARES / SECUNDARIOS -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg">Generadores auxiliares / secundarios</h3>
            <p class="text-gray-500 text-sm">Ingrese los datos de los generadores independientes utilizados exclusivamente para servicios domésticos (luces, cocina, aire acondicionado) y equipos de cubierta (grúas, winches), cuando el motor principal es convencional.</p>
            
            @foreach($generadores_auxiliares as $index => $gen)
                <div class="p-4 bg-base-200 rounded-lg mb-4 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-sm">Generador Auxiliar N°{{ $index + 1 }}</span>
                        <button type="button" wire:click="removeGeneradorAuxiliar({{ $index }})" class="btn btn-error btn-sm">Eliminar</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="label font-medium">RPM de operación</label>
                            <input type="number" wire:model="generadores_auxiliares.{{ $index }}.rpm" onwheel="this.blur()" placeholder="Ej: 1500" class="input input-bordered w-full">
                        </div>
                        <div>
                            <label class="label font-medium">Consumo Lt/Hr</label>
                            <input type="number" step="0.1" wire:model="generadores_auxiliares.{{ $index }}.consumo" onwheel="this.blur()" placeholder="Ej: 30" class="input input-bordered w-full">
                        </div>
                    </div>
                </div>
            @endforeach
            
            <button type="button" wire:click="addGeneradorAuxiliar" class="btn btn-secondary btn-sm">+ Agregar nuevo generador auxiliar</button>
        </div>
    @endif
</div>