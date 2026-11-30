<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p>Equipo del restaurante</p>
                <h2>Usuarios y roles</h2>
                <p class="text-sm mt-1">Administra las cuentas, contraseñas y roles de administradores y meseros.</p>
            </div>
            <a href="{{ route('admin.usuarios.create') }}" class="ui-button">
                <x-icon name="plus" />
                <span>Nuevo usuario</span>
            </a>
        </div>
    </x-slot>

    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 py-5"
        x-data="{
            search: '',
            roleFilter: 'all',
            normalize(v) { return String(v).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase(); },
            matches(text, role) {
                return this.normalize(text).includes(this.normalize(this.search)) && (this.roleFilter === 'all' || this.roleFilter === role);
            }
        }"
    >
        <x-flash-messages />

        <div class="compact-metrics-bar mb-5">
            <button type="button" @click="roleFilter = 'all'" class="compact-metric" :class="{ 'is-active-green': roleFilter === 'all' }">
                <span class="compact-metric-dot bg-gray-800"></span>
                <div>
                    <strong class="text-gray-900">{{ $usuarios->count() }}</strong>
                    <span>Total usuarios</span>
                </div>
            </button>
            <button type="button" @click="roleFilter = roleFilter === 'admin' ? 'all' : 'admin'" class="compact-metric" :class="{ 'is-active-green': roleFilter === 'admin' }">
                <span class="compact-metric-dot bg-emerald-600"></span>
                <div>
                    <strong class="text-emerald-800">{{ $usuarios->where('role', 'admin')->count() }}</strong>
                    <span>Administradores</span>
                </div>
            </button>
            <button type="button" @click="roleFilter = roleFilter === 'mesero' ? 'all' : 'mesero'" class="compact-metric" :class="{ 'is-active-orange': roleFilter === 'mesero' }">
                <span class="compact-metric-dot bg-amber-600"></span>
                <div>
                    <strong class="text-amber-800">{{ $usuarios->where('role', 'mesero')->count() }}</strong>
                    <span>Meseros</span>
                </div>
            </button>
            <a href="{{ route('admin.usuarios.create') }}" class="compact-metric hover:border-emerald-600">
                <span class="compact-metric-dot bg-emerald-600"></span>
                <div>
                    <strong class="text-emerald-800">+ Añadir</strong>
                    <span>Crear nueva cuenta</span>
                </div>
            </a>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mb-5">
            <label for="buscar-usuarios" class="sr-only">Buscar por nombre o correo</label>
            <input id="buscar-usuarios" x-model="search" type="search" class="search-input flex-1" placeholder="Buscar usuario por nombre o correo electrónico…">
            <label for="filtrar-rol" class="sr-only">Filtrar por rol</label>
            <select id="filtrar-rol" x-model="roleFilter" class="search-input sm:!w-52">
                <option value="all">Todos los roles</option>
                <option value="admin">Solo administradores</option>
                <option value="mesero">Solo meseros</option>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($usuarios as $u)
                <article
                    class="panel !p-5 flex flex-col justify-between gap-4"
                    x-show="matches(@js($u->name.' '.$u->email), @js($u->role))"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="avatar !w-11 !h-11 text-base">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-gray-900 truncate">
                                    {{ $u->name }}
                                    @if(auth()->id() === $u->id)
                                        <span class="text-xs font-normal text-gray-400">(Tú)</span>
                                    @endif
                                </h3>
                                <p class="text-xs text-gray-500 truncate mt-0.5">{{ $u->email }}</p>
                            </div>
                        </div>
                        <span class="status-badge shrink-0 {{ $u->role === 'admin' ? 'status-listo' : 'status-pendiente' }}">
                            {{ $u->role === 'admin' ? 'Administrador' : 'Mesero' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-xs text-gray-500 pt-3 border-t border-gray-100">
                        <span>Pedidos atendidos: <strong class="text-gray-800">{{ $u->pedidos_count }}</strong></span>
                        @if($u->hasActiveSession())
                            <span class="inline-flex items-center gap-1.5 text-emerald-700 font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                Sesión activa
                            </span>
                        @else
                            <span>Desde {{ $u->created_at?->format('d/m/Y') ?? '—' }}</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <a href="{{ route('admin.usuarios.edit', $u) }}" class="ui-button secondary flex-1 !min-h-10 !py-2 !text-xs">
                            <span>Editar datos y rol</span>
                        </a>
                        @if(auth()->id() !== $u->id && $u->hasActiveSession())
                            <form method="POST" action="{{ route('admin.usuarios.cerrar-sesion', $u) }}">
                                @csrf
                                <button type="submit" class="ui-button secondary !min-h-10 !py-2 !px-3 !text-xs !text-amber-800 hover:!bg-amber-50 !border-amber-200">
                                    Liberar sesión
                                </button>
                            </form>
                        @endif
                        @if(auth()->id() !== $u->id && $u->pedidos_count === 0)
                            <form method="POST" action="{{ route('admin.usuarios.destroy', $u) }}" onsubmit="return confirm('¿Eliminar la cuenta de {{ addslashes($u->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ui-button secondary !min-h-10 !py-2 !px-3 !text-xs !text-red-700 hover:!bg-red-50 !border-red-200" aria-label="Eliminar {{ $u->name }}">
                                    Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-app-layout>
