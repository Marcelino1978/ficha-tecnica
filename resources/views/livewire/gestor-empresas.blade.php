<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Registrar Nueva Empresa</h2>
    
    @if (session()->has('message'))
        <div class="mb-4 p-2 bg-green-100 text-green-700 rounded">{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-4">
        <div>
            <label class="block text-sm font-medium">Razón Social</label>
            <input type="text" wire:model="nombre" class="w-full border rounded p-2">
            @error('nombre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">RUT</label>
            <input type="text" wire:model="rut" class="w-full border rounded p-2" placeholder="Ej: 12.345.678-9">
            @error('rut') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <button wire:click="guardarEmpresa" class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Crear Empresa
        </button>
    </div>
</div>