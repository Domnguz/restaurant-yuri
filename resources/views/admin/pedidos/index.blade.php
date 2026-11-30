<x-app-layout>
    <x-slot name="header">
        <div>
            <p>El servicio, en marcha</p>
            <h2>Pedidos y mesas</h2>
            <p class="text-sm mt-1">De la cocina a la mesa, cada pedido y cuenta en tiempo real.</p>
        </div>
    </x-slot>
    @php
        $orderData = $pedidos->map(fn($p) => ['id'=>$p->id,'mesa_id'=>$p->mesa_id,'mesa_numero'=>$p->mesa->numero,'zona'=>$p->mesa->zona,'estado'=>$p->estado,'total'=>(float)$p->total,'mesero'=>$p->usuario->name,'productos'=>$p->detalles->count(),'hora'=>$p->updated_at->format('H:i')])->values();
        $tableData = $mesas->map(fn($m)=>['id'=>$m->id,'numero'=>$m->numero,'zona'=>$m->zona,'estado'=>$m->estado])->values();
    @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4" x-data="orderBoard(@js($orderData), @js($tableData), @js(url('/admin/pedidos')))">
        <x-flash-messages />
        <p x-show="$store.restaurant.error" x-cloak role="alert" class="text-sm text-red-700 bg-red-50 p-4 rounded-xl mb-4" x-text="$store.restaurant.error"></p>

        <div class="compact-metrics-bar mb-5">
            <div class="compact-metric">
                <span class="compact-metric-dot bg-gray-800"></span>
                <div>
                    <strong class="text-gray-900" x-text="orders.length"></strong>
                    <span>Pedidos activos</span>
                </div>
            </div>
            <div class="compact-metric">
                <span class="compact-metric-dot bg-amber-500"></span>
                <div>
                    <strong class="text-amber-700" x-text="orders.filter(o => o.estado === 'pendiente').length"></strong>
                    <span>En preparación</span>
                </div>
            </div>
            <div class="compact-metric">
                <span class="compact-metric-dot bg-emerald-600"></span>
                <div>
                    <strong class="text-emerald-700" x-text="orders.filter(o => o.estado === 'listo').length"></strong>
                    <span>Listos</span>
                </div>
            </div>
            <div class="compact-metric">
                <span class="compact-metric-dot bg-green-600"></span>
                <div>
                    <strong class="text-green-700" x-text="tables.filter(t => t.estado === 'disponible').length"></strong>
                    <span>Mesas libres</span>
                </div>
            </div>
        </div>

        <section class="panel !p-4 sm:!p-5 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base sm:text-lg font-bold">Plano del salón</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Supervisa la disponibilidad y entra al pedido activo de cada mesa.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex gap-1">
                        <button type="button" class="filter-chip !py-1.5 !px-2.5 !text-xs" :class="{ selected: zone === 'all' }" @click="zone = 'all'">Todas</button>
                        <button type="button" class="filter-chip !py-1.5 !px-2.5 !text-xs" :class="{ selected: zone === 'interior' }" @click="zone = 'interior'">Interior</button>
                        <button type="button" class="filter-chip !py-1.5 !px-2.5 !text-xs" :class="{ selected: zone === 'exterior' }" @click="zone = 'exterior'">Exterior</button>
                    </div>
                </div>
            </div>

            <div class="admin-salon-grid">
                <template x-for="table in filteredTables" :key="table.id">
                    <div
                        class="table-tile"
                        :class="{
                            occupied: table.estado === 'ocupada' && orderFor(table.id)?.estado !== 'listo',
                            'is-ready': orderFor(table.id)?.estado === 'listo'
                        }"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="font-bold text-base sm:text-lg leading-tight">Mesa <span x-text="table.numero"></span></p>
                                <span class="text-[11px] text-gray-500" x-text="zoneLabel(table.zona)"></span>
                            </div>
                            <div class="floor-table-visual is-compact" aria-hidden="true">
                                <span class="chair chair-top"></span>
                                <span class="chair chair-bottom"></span>
                                <span class="chair chair-left"></span>
                                <span class="chair chair-right"></span>
                                <div class="table-surface">
                                    <span x-text="table.numero"></span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-black/5">
                            <template x-if="orderFor(table.id)">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span
                                            class="text-xs font-semibold"
                                            :class="orderFor(table.id)?.estado === 'listo' ? 'text-emerald-700' : 'text-orange-800'"
                                            x-text="label(orderFor(table.id)?.estado)"
                                        ></span>
                                        <strong class="text-xs font-bold text-gray-900" x-text="'S/ ' + Number(orderFor(table.id)?.total || 0).toFixed(2)"></strong>
                                    </div>
                                    <div class="mt-1.5 flex items-center justify-between gap-2">
                                        <span class="text-[11px] text-gray-500 truncate" x-text="orderFor(table.id)?.mesero"></span>
                                        <a :href="baseUrl + '/' + orderFor(table.id).id" class="text-xs font-bold hover:underline whitespace-nowrap" :class="orderFor(table.id)?.estado === 'listo' ? 'text-emerald-800' : 'text-orange-700'">Ver pedido →</a>
                                    </div>
                                </div>
                            </template>

                            <template x-if="!orderFor(table.id)">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                                            <span x-text="table.estado === 'reservada' ? 'Reservada' : 'Disponible'"></span>
                                        </span>
                                        <span class="text-[11px] text-gray-400">Libre</span>
                                    </div>
                                    <div class="mt-1.5 text-[11px] text-gray-400">Sin cuenta activa</div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
            <p class="text-sm text-gray-500" x-show="tables.length === 0">No hay mesas registradas.</p>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <h3 class="text-lg font-bold">Pedidos activos</h3>
                <p class="text-xs text-gray-500 mt-0.5">Actualiza el estado de cocina o registra el cobro de cada mesa.</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2.5 mb-4">
            <label for="buscar-pedidos" class="sr-only">Buscar por mesa, pedido o mesero</label>
            <input id="buscar-pedidos" class="search-input !min-h-10 !py-2 text-sm" type="search" x-model="search" placeholder="Buscar por mesa, N.° de pedido o mesero…">
            <label for="estado-pedidos" class="sr-only">Filtrar estado</label>
            <select id="estado-pedidos" class="search-input !min-h-10 !py-2 text-sm sm:!w-52" x-model="status">
                <option value="all">Todos los estados</option>
                <option value="pendiente">En preparación</option>
                <option value="listo">Listos para servir</option>
                <option value="entregado">Servidos en mesa</option>
            </select>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <template x-for="order in filtered" :key="order.id">
                <article class="panel !p-4 sm:!p-5 order-active-card">
                    <div class="flex justify-between items-start gap-3">
                        <div class="flex items-center gap-3">
                            <div class="floor-table-visual is-compact" aria-hidden="true">
                                <span class="chair chair-top"></span>
                                <span class="chair chair-bottom"></span>
                                <span class="chair chair-left"></span>
                                <span class="chair chair-right"></span>
                                <div class="table-surface">
                                    <span x-text="order.mesa_numero"></span>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-base sm:text-lg font-bold">Mesa <span x-text="order.mesa_numero"></span></h4>
                                    <span class="text-xs text-gray-500 capitalize" x-text="'· ' + (order.zona || 'interior')"></span>
                                </div>
                                <p class="text-xs text-gray-500">Pedido #<span x-text="String(order.id).padStart(4, '0')"></span> · <span x-text="order.hora"></span></p>
                            </div>
                        </div>
                        <span class="status-badge" :class="'status-' + order.estado" x-text="label(order.estado)"></span>
                    </div>

                    <div class="grid grid-cols-3 gap-3 py-3.5 my-3 border-y border-gray-100">
                        <div>
                            <p class="eyebrow mb-0.5">MESERO</p>
                            <p class="text-sm font-semibold truncate" x-text="order.mesero"></p>
                        </div>
                        <div>
                            <p class="eyebrow mb-0.5">PRODUCTOS</p>
                            <p class="text-sm font-semibold" x-text="order.productos + (order.productos === 1 ? ' ítem' : ' ítems')"></p>
                        </div>
                        <div class="text-right">
                            <p class="eyebrow mb-0.5">TOTAL</p>
                            <strong class="text-lg font-bold text-gray-900" x-text="'S/ ' + Number(order.total).toFixed(2)"></strong>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <a :href="baseUrl + '/' + order.id" class="ui-button secondary !min-h-10 !py-2 !text-xs sm:!text-sm flex-1">
                            <span>Ver detalle</span>
                            <x-icon name="arrow" />
                        </a>
                        <form @submit.prevent="$store.restaurant.submit($event.target)" method="POST" :action="baseUrl + '/' + order.id + '/estado'" class="flex-1" x-show="order.estado !== 'entregado'">
                            @csrf @method('PATCH')
                            <input type="hidden" name="total_revisado" :value="order.total">
                            <input type="hidden" name="estado" :value="order.estado === 'pendiente' ? 'listo' : 'entregado'">
                            <button type="submit" :disabled="$store.restaurant.busy" class="ui-button !min-h-10 !py-2 !text-xs sm:!text-sm w-full" x-text="order.estado === 'pendiente' ? 'Marcar listo' : 'Marcar servido'"></button>
                        </form>
                        <a x-show="order.estado === 'entregado'" :href="baseUrl + '/' + order.id + '#cobro'" class="ui-button !min-h-10 !py-2 !text-xs sm:!text-sm flex-1">
                            <span>Registrar cobro</span>
                        </a>
                    </div>
                </article>
            </template>
        </div>

        <div class="panel empty-state" x-show="filtered.length === 0">
            <x-icon name="orders" />
            <strong x-text="orders.length ? 'No encontramos ese pedido' : 'Todo está al día'">Todo está al día</strong>
            <p class="text-sm" x-text="orders.length ? 'Prueba otra búsqueda o cambia el filtro.' : 'Los pedidos que registre el mesero aparecerán aquí.'"></p>
        </div>
    </div>
</x-app-layout>
