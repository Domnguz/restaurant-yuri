<x-app-layout>
    <x-slot name="header"><div><p>Detalle de atención</p><h2>Pedido #{{ str_pad($pedido->id,4,'0',STR_PAD_LEFT) }}</h2><p class="text-sm mt-2">Mesa {{ $pedido->mesa->numero }} · {{ ucfirst($pedido->mesa->zona) }} · {{ $pedido->created_at->format('d/m/Y · H:i') }}</p></div></x-slot>
    <div data-live-order="{{ $pedido->id }}" class="max-w-7xl mx-auto px-4 sm:px-6 py-6" x-data="orderDetail(@js(app(\App\Services\RestaurantSnapshot::class)->order($pedido, true)), @js(old('metodo_pago','efectivo')), @js(old('monto_recibido', number_format((float) $pedido->total, 2, '.', ''))), @js(old('comprobante_tipo','rapido')), @js(old('cliente_nombre','')), @js(old('cliente_documento','')), @js(old('cliente_direccion','')))">
        <a href="{{ route('admin.pedidos.index') }}" class="inline-block text-sm text-gray-500 mb-5">← Volver a pedidos y mesas</a><x-flash-messages />
        <p role="alert" x-show="$store.restaurant.error" x-cloak class="text-sm text-red-700 bg-red-50 p-4 rounded-xl mb-5" x-text="$store.restaurant.error"></p>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <section class="panel lg:col-span-2 !p-0 overflow-hidden">
                <div class="p-6 flex flex-wrap justify-between items-center gap-4"><div><h3 class="text-xl font-bold">El pedido de esta mesa</h3><p class="text-xs text-gray-500 mt-2">Atendido por <span x-text="order.mesero"></span> · <span x-text="order.productos"></span> productos</p></div><span class="status-badge" :class="'status-' + order.estado" x-text="label(order.estado)"></span></div>
                <template x-for="detail in order.detalles" :key="detail.id"><div class="px-6 py-5 border-t border-gray-100 flex justify-between items-start gap-4"><div class="min-w-0"><h4 class="font-semibold" x-text="detail.nombre"></h4><p x-show="detail.componentes" class="text-xs text-gray-500 mt-2" x-text="detail.componentes"></p><p x-show="detail.observaciones" class="text-sm text-amber-800 bg-amber-50 rounded-lg p-3 mt-3" x-text="detail.observaciones"></p></div><strong class="whitespace-nowrap text-base" x-text="money(detail.precio)"></strong></div></template>
                <div class="empty-state" x-show="order.detalles.length === 0">Este pedido no tiene productos registrados.</div>
                <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-between items-center"><span class="font-semibold text-gray-600">Total del pedido</span><strong class="text-3xl tracking-tight" x-text="money(order.total)"></strong></div>
            </section>
            <div class="space-y-5">
                <div x-show="!closed" class="space-y-5">
                    <section class="panel"><h3 class="text-lg font-bold mb-2">Estado de atención</h3><p class="text-xs text-gray-500 mb-5">Marca los platos listos y confirma cuando los hayas servido.</p>
                        <div class="flex flex-wrap gap-2 mb-5">@foreach(['pendiente'=>'Preparación','listo'=>'Listo para servir','entregado'=>'Servido'] as $state=>$label)<span class="status-badge" :class="order.estado === @js($state) ? 'status-' + order.estado : '!text-gray-400'">{{ $label }}</span>@endforeach</div>
                        <form x-show="order.estado !== 'entregado'" @submit.prevent="submit($event.target)" method="POST" action="{{ route('admin.pedidos.estado',$pedido) }}">@csrf @method('PATCH')<input type="hidden" name="total_revisado" :value="order.total"><input type="hidden" name="estado" :value="order.estado === 'pendiente' ? 'listo' : 'entregado'"><button class="ui-button secondary w-full" :disabled="$store.restaurant.busy" type="submit"><x-icon name="check" /><span x-text="order.estado === 'pendiente' ? 'Marcar listo' : 'Marcar servido'"></span></button></form>
                        <p x-show="order.estado === 'entregado'" class="text-sm text-green-700">Pedido servido. Puedes registrar el cobro.</p>
                    </section>
                    <section id="cobro" class="panel"><h3 class="text-lg font-bold">Registrar cobro</h3><p class="text-xs text-gray-500 mt-2 mb-5">Al confirmar el pago, la mesa quedará disponible.</p>
                        <form @submit.prevent="submit($event.target)" method="POST" action="{{ route('admin.pedidos.pago',$pedido) }}">@csrf<input type="hidden" name="total_revisado" :value="order.total">
                            <fieldset><legend class="text-sm font-semibold mb-3">Método de pago</legend><div class="grid grid-cols-2 gap-2">@foreach(['efectivo'=>'Efectivo','yape'=>'Yape','plin'=>'Plin','tarjeta'=>'Tarjeta'] as $value=>$label)<label class="payment-option" :class="{ selected: method === @js($value) }"><input type="radio" name="metodo_pago" value="{{ $value }}" x-model="method" class="sr-only" required><span>{{ $label }}</span></label>@endforeach</div></fieldset>
                            <fieldset class="mt-6">
                                <legend class="text-sm font-semibold mb-3">Comprobante para el cliente</legend>
                                <div class="grid grid-cols-3 gap-2">
                                    <label class="payment-option" :class="{ selected: receiptType === 'rapido' }">
                                        <input type="radio" name="comprobante_tipo" value="rapido" x-model="receiptType" class="sr-only" required>
                                        <span>Rápido</span>
                                    </label>
                                    <label class="payment-option" :class="{ selected: receiptType === 'boleta' }">
                                        <input type="radio" name="comprobante_tipo" value="boleta" x-model="receiptType" class="sr-only" required>
                                        <span>Boleta</span>
                                    </label>
                                    <label class="payment-option" :class="{ selected: receiptType === 'factura' }">
                                        <input type="radio" name="comprobante_tipo" value="factura" x-model="receiptType" class="sr-only" required>
                                        <span>Factura</span>
                                    </label>
                                </div>
                            </fieldset>
                            <div class="mt-4 space-y-3">
                                <div>
                                    <label for="cliente_nombre" class="text-sm font-semibold block mb-1" x-text="receiptType === 'factura' ? 'Razón social' : 'Nombre del cliente'"></label>
                                    <input id="cliente_nombre" name="cliente_nombre" x-model="customerName" :required="receiptType === 'factura'" maxlength="160" class="search-input" :placeholder="receiptType === 'factura' ? 'Nombre o razón social' : 'Escribe el nombre del cliente'">
                                </div>
                                <div x-show="receiptType === 'boleta' || receiptType === 'factura'" x-cloak>
                                    <label for="cliente_documento" class="text-sm font-semibold block mb-1" x-text="receiptType === 'factura' ? 'RUC (11 dígitos)' : 'DNI o documento (opcional)'"></label>
                                    <input id="cliente_documento" name="cliente_documento" x-model="customerDocument" :required="receiptType === 'factura'" :disabled="receiptType === 'rapido'" :pattern="receiptType === 'factura' ? '[0-9]{11}' : '[0-9]{8,11}'" maxlength="11" inputmode="numeric" class="search-input" placeholder="Documento del cliente">
                                </div>
                                <div x-show="receiptType === 'factura'" x-cloak>
                                    <label for="cliente_direccion" class="text-sm font-semibold block mb-1">Dirección fiscal</label>
                                    <input id="cliente_direccion" name="cliente_direccion" x-model="customerAddress" :required="receiptType === 'factura'" :disabled="receiptType !== 'factura'" maxlength="255" class="search-input" placeholder="Dirección fiscal del cliente">
                                </div>
                            </div>
                            <div class="mt-5">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="monto_recibido" class="text-sm font-semibold">Monto recibido (S/)</label>
                                    <div class="flex flex-wrap gap-1">
                                        <button type="button" @click="setQuickAmount(order.total)" class="text-xs font-semibold px-2 py-1 rounded border border-gray-200 bg-gray-50 hover:border-orange-400">Exacto</button>
                                        <button type="button" x-show="order.total <= 20" @click="setQuickAmount(20)" class="text-xs font-semibold px-2 py-1 rounded border border-gray-200 bg-gray-50 hover:border-orange-400">S/ 20</button>
                                        <button type="button" x-show="order.total <= 50" @click="setQuickAmount(50)" class="text-xs font-semibold px-2 py-1 rounded border border-gray-200 bg-gray-50 hover:border-orange-400">S/ 50</button>
                                        <button type="button" x-show="order.total <= 100" @click="setQuickAmount(100)" class="text-xs font-semibold px-2 py-1 rounded border border-gray-200 bg-gray-50 hover:border-orange-400">S/ 100</button>
                                    </div>
                                </div>
                                <input id="monto_recibido" name="monto_recibido" type="number" step="0.01" :min="order.total" x-model="received" required class="search-input" placeholder="0.00">
                                <div class="rounded-lg p-3 mt-3 text-sm font-semibold" :class="difference >= 0 ? 'bg-green-50 text-green-800' : 'bg-amber-50 text-amber-800'">
                                    <span x-text="difference >= 0 ? 'Vuelto: ' + money(difference) : 'Faltan ' + money(Math.abs(difference))"></span>
                                </div>
                            </div>
                            <div class="flex justify-between text-lg font-bold border-t border-gray-100 mt-5 pt-5 mb-5"><span>Total a cobrar</span><span x-text="money(order.total)"></span></div><button type="submit" class="ui-button w-full" :disabled="!valid || $store.restaurant.busy || $store.restaurant.expired"><x-icon name="check" />Confirmar pago</button>
                        </form>
                    </section>
                    <section class="panel !border-red-100"><h3 class="text-sm font-semibold mb-2">Cancelar este pedido</h3><p class="text-xs text-gray-500 mb-4">El pedido se marcará como cancelado y liberará la mesa.</p><form @submit.prevent="cancel($event.target)" method="POST" action="{{ route('admin.pedidos.cancelar',$pedido) }}">@csrf @method('PATCH')<button type="submit" :disabled="$store.restaurant.busy" class="text-sm text-red-700 font-semibold underline">Cancelar pedido</button></form></section>
                </div>
                <section class="panel" x-show="order.estado === 'pagado'" x-cloak><span class="stat-icon !bg-green-50 !text-green-700 mb-4"><x-icon name="check" /></span><h3 class="text-xl font-bold">Pago registrado</h3><p class="text-xs text-gray-500 mt-2" x-text="order.pago?.fecha"></p><dl class="space-y-4 mt-6 text-sm"><div class="flex justify-between"><dt class="text-gray-500">Cliente</dt><dd class="font-semibold" x-text="order.pago?.cliente_nombre || 'Cliente'"></dd></div><div class="flex justify-between"><dt class="text-gray-500">Método</dt><dd class="font-semibold capitalize" x-text="order.pago?.metodo"></dd></div><div class="flex justify-between"><dt class="text-gray-500">Total pagado</dt><dd class="font-semibold" x-text="money(order.total)"></dd></div><div class="flex justify-between"><dt class="text-gray-500">Monto recibido</dt><dd class="font-semibold" x-text="money(order.pago?.recibido ?? order.total)"></dd></div><div class="flex justify-between"><dt class="text-gray-500">Vuelto</dt><dd class="font-semibold text-green-700" x-text="money(order.pago?.vuelto ?? 0)"></dd></div></dl><a href="{{ route('admin.pedidos.comprobante', $pedido) }}" target="_blank" class="ui-button w-full mt-6">Ver e imprimir comprobante</a></section>
                <section class="panel" x-show="order.estado === 'cancelado'" x-cloak><h3 class="text-lg font-bold">Pedido cancelado</h3><p class="text-sm text-gray-500 mt-2">La mesa está disponible para una nueva atención.</p></section>
            </div>
        </div>
    </div>
</x-app-layout>
