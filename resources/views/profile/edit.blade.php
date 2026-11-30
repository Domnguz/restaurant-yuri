<x-app-layout>
    <x-slot name="header">
        <div>
            <p>Tu cuenta</p>
            <h2>Mi perfil</h2>
            <p class="text-sm mt-1">
                {{ auth()->user()->role === 'admin' ? 'Actualiza tus datos y administra las cuentas y roles del personal.' : 'Información de tu cuenta de trabajo en Mr. Yuri.' }}
            </p>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 space-y-6">
        @if(auth()->user()->role === 'admin')
            <section class="panel flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <span class="stat-icon"><x-icon name="user" /></span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold">Gestión de usuarios y roles</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Añade nuevos meseros o administradores y modifica sus datos o contraseñas.</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.usuarios.index') }}" class="ui-button secondary !min-h-10 !py-2 !text-xs sm:!text-sm">
                        <span>Ver todos los usuarios</span>
                    </a>
                    <a href="{{ route('admin.usuarios.create') }}" class="ui-button !min-h-10 !py-2 !text-xs sm:!text-sm">
                        <x-icon name="plus" />
                        <span>Añadir usuario</span>
                    </a>
                </div>
            </section>

            <div class="panel">@include('profile.partials.update-profile-information-form')</div>
            <div class="panel">@include('profile.partials.update-password-form')</div>
            <div class="panel !border-red-100">@include('profile.partials.delete-user-form')</div>
        @else
            <section class="panel space-y-5">
                <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                    <span class="avatar !w-12 !h-12 text-lg">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
                        <span class="status-badge status-pendiente mt-1">Rol: Mesero</span>
                    </div>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                        <dt class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Nombre</dt>
                        <dd class="font-bold text-gray-900 mt-1">{{ $user->name }}</dd>
                    </div>
                    <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                        <dt class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Correo electrónico</dt>
                        <dd class="font-bold text-gray-900 mt-1 break-all">{{ $user->email }}</dd>
                    </div>
                </dl>

                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200/80 text-xs sm:text-sm text-amber-900">
                    <strong>Cuenta administrada por el restaurante:</strong> Solo el Administrador puede modificar el nombre, correo electrónico, contraseña o rol de los usuarios.
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
