<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Principal') }}
        </h2>
    </x-slot>

    <div class="p-10 bg-gray-50 min-h-screen">
        <h1 class="text-3xl font-bold mb-8">Panel de Gestión</h1>

        <div class="grid grid-cols-12 gap-6">
            <!-- Menú Lateral Izquierdo -->
            <div class="col-span-3 bg-white p-6 rounded-lg shadow space-y-4">
                <div class="border-b pb-4">
                    <h3 class="font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Empresa: <span class="font-semibold">{{ Auth::user()->empresa->nombre ?? 'Sin empresa' }}</span></p>
                    <p class="text-xs text-gray-500">Perfil: <span class="font-semibold uppercase">{{ Auth::user()->perfil }}</span></p>
                </div>

                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard', ['seccion' => 'buscar']) }}" 
                           class="flex items-center gap-2 p-2 rounded-md {{ request('seccion') == 'buscar' ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <span>🚢</span> Registrar / Buscar Nave
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard', ['seccion' => 'naves-registradas']) }}" 
                           class="flex items-center gap-2 p-2 rounded-md {{ request('seccion') == 'naves-registradas' ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <span>📋</span> Naves Registradas
                        </a>
                    </li>

                    @if(Auth::user()->perfil === 'admin')
                    <div class="pt-4 border-t mt-4">
                        <p class="text-xs font-bold text-purple-700 uppercase mb-2">Administración</p>
                        <ul class="space-y-1 text-sm">
                            <li><a href="#" class="block p-2 rounded hover:bg-purple-50 text-purple-900">Crear Tipos de Nave</a></li>
                            <li>
                                <a href="{{ route('dashboard', ['seccion' => 'empresas']) }}" class="block p-2 rounded {{ request('seccion') == 'empresas' ? 'bg-purple-100 font-bold text-purple-900' : 'hover:bg-purple-50 text-purple-900' }}">
                                    Crear Empresas
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('dashboard', ['seccion' => 'usuarios']) }}" class="block p-2 rounded {{ request('seccion') == 'usuarios' ? 'bg-purple-100 font-bold text-purple-900' : 'hover:bg-purple-50 text-purple-900' }}">
                                    Crear Usuarios
                                </a>
                            </li>
                            <li><a href="#" class="block p-2 rounded hover:bg-purple-50 text-purple-900">Proveedores POSAT</a></li>
                        </ul>
                    </div>
                    @endif
                </ul>
            </div>

            <!-- Área Central de Contenido Dinámico -->
            <div class="col-span-9 bg-white p-6 rounded-lg shadow min-h-[400px]">
                
                @if(request('seccion') == 'buscar')
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Ingrese la Señal de Llamada</h3>
                            <p class="text-sm text-gray-600 mt-1">El sistema verificará la nave. La ficha se abrirá en una pestaña nueva.</p>
                        </div>

                        <form action="{{ route('naves.procesar-busqueda') }}" method="POST" target="_blank" class="space-y-4 max-w-lg">
                            @csrf
                            <div>
                                <label for="senal_llamada" class="block text-sm font-medium text-gray-700">Señal de Llamada</label>
                                <input type="text" name="senal_llamada" id="senal_llamada" required placeholder="Ej: CB1234" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2 uppercase">
                            </div>

                            <div class="flex justify-end gap-3">
                                <button type="submit" class="btn bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">Continuar / Buscar</button>
                            </div>
                        </form>
                    </div>

                @elseif(request('seccion') == 'naves-registradas')
                    <h3 class="text-xl font-semibold mb-4 text-gray-900">Naves Registradas en el Sistema</h3>
                    <p class="text-sm text-gray-600 mb-6">Aquí se listarán las naves correspondientes según los permisos de tu empresa.</p>

                @elseif(request('seccion') == 'empresas')
                    @if(Auth::user()->perfil === 'admin')
                        <livewire:gestor-empresas />
                    @else
                        <p class="text-red-500">No tienes permisos para acceder a esta sección.</p>
                    @endif

                @elseif(request('seccion') == 'usuarios')
                    @if(Auth::user()->perfil === 'admin')
                        <livewire:gestor-usuarios />
                    @else
                        <p class="text-red-500">No tienes permisos para acceder a esta sección.</p>
                    @endif

                @else
                    <h2 class="text-xl font-semibold mb-4">Bienvenido al Sistema de Fichas Técnicas</h2>
                    <p class="text-gray-600 mb-6">Selecciona una opción en el menú lateral izquierdo para comenzar.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 border rounded-lg bg-gray-50">
                            <h4 class="font-bold text-gray-800">¿Cómo funciona?</h4>
                            <p class="text-sm text-gray-600 mt-1">Al buscar, si la nave existe te llevará a su ficha; si es nueva, la creará y autocompletará la información inicial.</p>
                        </div>
                        <div class="p-4 border rounded-lg bg-gray-50">
                            <h4 class="font-bold text-gray-800">Navegación limpia</h4>
                            <p class="text-sm text-gray-600 mt-1">Tu panel de administración se mantiene activo mientras trabajas en las fichas en pestañas paralelas.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>