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
            
            <div class="min-h-[200px]">
                @if($currentStep == 1)
                    <p>Formulario de Información Inicial...</p>
                @elseif($currentStep == 2)
                    <p>Formulario de Información General...</p>
                @elseif($currentStep == 3)
                    <p>Formulario de Dimensiones...</p>
                @endif
            </div>
            
            <div class="mt-6 flex justify-between">
                <button wire:click="prevStep" class="btn {{ $currentStep == 1 ? 'invisible' : '' }}">Atrás</button>
                <button wire:click="nextStep" class="btn btn-primary">
                    {{ $currentStep == count($steps) ? 'Guardar' : 'Siguiente' }}
                </button>
            </div>
        </div>
    </div>
</div>