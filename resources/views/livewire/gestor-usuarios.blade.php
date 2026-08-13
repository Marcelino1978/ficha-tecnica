<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Crear Nuevo Usuario</h2>

    @if (session()->has('message'))
        <div class="mb-4 p-2 bg-green-100 text-green-700 rounded text-sm">{{ session('message') }}</div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium">Nombre Completo</label>
            <input type="text" wire:model="name" class="w-full border rounded p-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Email / Usuario</label>
            <input type="email" wire:model="email" class="w-full border rounded p-2">
        </div>
        
        <div>
            <label class="block text-sm font-medium">Crear contraseña automáticamente?</label>
            <select wire:model.live="autoPassword" class="w-full border rounded p-2">
                <option value="si">Sí</option>
                <option value="no">No</option>
            </select>
        </div>

        @if($autoPassword == 'no')
            <div>
                <label class="block text-sm font-medium">Contraseña Manual</label>
                <input type="password" wire:model="password" class="w-full border rounded p-2">
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium">Empresa</label>
            <select wire:model="empresa_id" class="w-full border rounded p-2">
                <option value="">Seleccione una empresa</option>
                @foreach($empresas as $empresa)
                    <option value="{{ $empresa->id }}">{{ $empresa->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Perfil</label>
            <select wire:model="perfil" class="w-full border rounded p-2">
                <option value="usuario">Usuario Normal</option>
                <option value="admin">Administrador</option>
            </select>
        </div>

        <button wire:click="guardarUsuario" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Crear Usuario
        </button>
    </div>
</div>