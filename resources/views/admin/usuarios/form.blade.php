@php $editing = isset($usuario); @endphp
<x-app-layout>
    <x-slot name="header">
        <div>
            <p>Equipo del restaurante</p>
            <h2>{{ $editing ? 'Editar usuario y rol' : 'Añadir nuevo usuario' }}</h2>
            <p class="text-sm mt-1">{{ $editing ? 'Actualiza el nombre, correo, rol o contraseña de esta cuenta.' : 'Crea una cuenta para un nuevo mesero o administrador del restaurante.' }}</p>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-6" x-data="{ role: @js(old('role', $usuario->role ?? 'mesero')) }">
        <a href="{{ route('admin.usuarios.index') }}" class="inline-block text-sm text-gray-500 mb-5">← Volver a usuarios y roles</a>
        <x-flash-messages />

        <form method="POST" action="{{ $editing ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif

            <section class="panel space-y-5">
                <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                    <span class="stat-icon"><x-icon name="user" /></span>
                    <div>
                        <h3 class="text-lg font-bold">Datos de la cuenta</h3>
                        <p class="text-xs text-gray-500">Solo el administrador puede crear cuentas o modificar estos datos.</p>
                    </div>
                </div>

                <div>
                    <label for="name" class="text-sm font-semibold block mb-1.5">Nombre completo <span class="text-emerald-800">*</span></label>
                    <input name="name" id="name" required maxlength="120" value="{{ old('name', $usuario->name ?? '') }}" class="search-input" placeholder="Por ejemplo: Yanet o Carlos Mesero">
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <label for="email" class="text-sm font-semibold block mb-1.5">Correo electrónico de acceso <span class="text-emerald-800">*</span></label>
                    <input name="email" id="email" type="email" required maxlength="160" value="{{ old('email', $usuario->email ?? '') }}" class="search-input" placeholder="Por ejemplo: mesero2@restaurantyuri.com">
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold mb-2">Rol en el sistema <span class="text-emerald-800">*</span></legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="payment-option !justify-start gap-3 !p-3.5" :class="{ selected: role === 'mesero' }">
                            <input type="radio" name="role" value="mesero" x-model="role" class="sr-only" required>
                            <div>
                                <strong class="block text-sm font-bold">Mesero</strong>
                                <span class="block text-xs text-gray-500 font-normal mt-0.5">Toma pedidos en mesas desde celular o tablet.</span>
                            </div>
                        </label>
                        <label class="payment-option !justify-start gap-3 !p-3.5" :class="{ selected: role === 'admin' }">
                            <input type="radio" name="role" value="admin" x-model="role" class="sr-only" required>
                            <div>
                                <strong class="block text-sm font-bold">Administrador</strong>
                                <span class="block text-xs text-gray-500 font-normal mt-0.5">Control total de dashboard, caja, carta y usuarios.</span>
                            </div>
                        </label>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('role')" />
                </fieldset>

                <div class="pt-4 border-t border-gray-100 space-y-4">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900">{{ $editing ? 'Cambiar contraseña (opcional)' : 'Contraseña de acceso' }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $editing ? 'Déjalo en blanco si deseas conservar su contraseña actual.' : 'Mínimo 6 caracteres.' }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="password" class="text-sm font-semibold block mb-1.5">{{ $editing ? 'Nueva contraseña' : 'Contraseña *' }}</label>
                            <input name="password" id="password" type="password" {{ $editing ? '' : 'required' }} minlength="6" autocomplete="new-password" class="search-input" placeholder="Mínimo 6 caracteres">
                            <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>
                        <div>
                            <label for="password_confirmation" class="text-sm font-semibold block mb-1.5">Confirmar contraseña</label>
                            <input name="password_confirmation" id="password_confirmation" type="password" {{ $editing ? '' : 'required' }} minlength="6" autocomplete="new-password" class="search-input" placeholder="Repite la contraseña">
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-5">
                <a href="{{ route('admin.usuarios.index') }}" class="ui-button secondary">Cancelar</a>
                <button class="ui-button" type="submit">
                    <x-icon name="check" />
                    <span>{{ $editing ? 'Guardar cambios' : 'Crear usuario' }}</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
