<div class="p-10 bg-gray-50 min-h-screen">
    <h1 class="text-3xl font-bold mb-8">Ficha Técnica de Embarcaciones</h1>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-3">
            <ul class="steps steps-vertical">
                @foreach($steps as $key => $label)
                <li class="step {{ $currentStep >= $key ? 'step-primary' : '' }}">{{ $label }}</li>
                @endforeach
            </ul>
        </div>

        <div class="col-span-9 bg-white p-6 rounded-lg shadow">
            <progress class="progress progress-primary w-full mb-6" value="{{ ($currentStep / count($steps)) * 100 }}" max="100"></progress>

            <h2 class="text-xl font-semibold mb-4">{{ $steps[$currentStep] }}</h2>

            <div class="min-h-[300px]">
                @php
                $stepFile = 'livewire.steps.step' . $currentStep;
                @endphp

                @if(view()->exists($stepFile))
                @include($stepFile)
                @else
                <p class="p-4 text-gray-500">El archivo para el paso {{ $currentStep }} no existe. Créalo en resources/views/livewire/steps/</p>
                @endif
            </div>

            <div class="mt-6 flex justify-between">
                <button type="button" wire:click="prevStep" class="btn {{ $currentStep == 1 ? 'invisible' : '' }}">Atrás</button>

                <!-- Si estamos en el último paso (13), mostramos el botón de Finalizar que activa el banner -->
                @if($currentStep == count($steps))
                    <button type="button" wire:click="pedirConfirmacionFinalizar" class="btn btn-success font-bold">
                        Finalizar y Guardar Ficha
                    </button>
                @else
                    <!-- Siguiente para los pasos del 1 al 12 -->
                    <button type="button" wire:click="nextStep" class="btn btn-primary">
                        Siguiente
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>