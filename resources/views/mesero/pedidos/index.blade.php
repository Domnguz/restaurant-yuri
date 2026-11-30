<x-mesero-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p>Atención al cliente</p>
                <h2>Mesas del restaurante</h2>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-50 text-green-800 font-semibold border border-green-200/70">
                    <span class="w-2 h-2 rounded-full bg-green-600"></span>
                    <span x-text="($store.restaurant.snapshot?.mesas || []).filter(m => m.estado === 'disponible').length || {{ $mesas->where('estado','disponible')->count() }}"></span> libres
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-50 text-orange-800 font-semibold border border-orange-200/70">
                    <span class="w-2 h-2 rounded-full bg-orange-600"></span>
                    <span x-text="($store.restaurant.snapshot?.mesas || []).filter(m => m.estado === 'ocupada').length || {{ $mesas->where('estado','ocupada')->count() }}"></span> ocupadas
                </span>
            </div>
        </div>
    </x-slot>
    @php
        $tableData = $mesas->map(fn($table) => $table->only(['id','numero','zona','estado']))->values();
        $orderData = $mesas->flatMap(fn($table) => $table->pedidos->map(fn($order) => app(\App\Services\RestaurantSnapshot::class)->order($order)))->values();
    @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4" x-data="waiterTables(@js($tableData), @js($orderData), @js(url('/admin/mesero/pedidos')))">
        <x-flash-messages />

        <div class="compact-metrics-bar mb-4">
            <button type="button" @click="status = status === 'disponible' ? 'all' : 'disponible'" class="compact-metric" :class="{ 'is-active-green': status === 'disponible' }">
                <span class="compact-metric-dot bg-green-600"></span>
                <div>
                    <strong class="text-green-700" x-text="available">{{ $mesas->where('estado','disponible')->count() }}</strong>
                    <span>Disponibles</span>
                </div>
            </button>
            <button type="button" @click="status = status === 'ocupada' ? 'all' : 'ocupada'" class="compact-metric" :class="{ 'is-active-orange': status === 'ocupada' }">
                <span class="compact-metric-dot bg-orange-600"></span>
                <div>
                    <strong class="text-orange-700" x-text="occupied">{{ $mesas->where('estado','ocupada')->count() }}</strong>
                    <span>Ocupadas</span>
                </div>
            </button>
            <div class="compact-metric">
                <span class="compact-metric-dot" :class="readyToServe > 0 ? 'bg-emerald-600 animate-pulse' : 'bg-gray-300'"></span>
                <div>
                    <strong :class="readyToServe > 0 ? 'text-emerald-700' : 'text-gray-800'" x-text="readyToServe">0</strong>
                    <span>Listos</span>
                </div>
            </div>
            <button type="button" @click="status = 'all'; zone = 'all'; search = ''" class="compact-metric">
                <span class="compact-metric-dot bg-gray-400"></span>
                <div>
                    <strong class="text-gray-900" x-text="tables.length">{{ $mesas->count() }}</strong>
                    <span>Total mesas</span>
                </div>
            </button>
        </div>

        <div class="compact-filter-bar mb-5">
            <div class="flex items-center gap-1.5 overflow-x-auto">
                <button type="button" class="filter-chip !py-2 !px-3 !text-xs" :class="{ selected: zone === 'all' }" @click="zone = 'all'">Todas</button>
                <button type="button" class="filter-chip !py-2 !px-3 !text-xs" :class="{ selected: zone === 'interior' }" @click="zone = 'interior'">Interior</button>
                <button type="button" class="filter-chip !py-2 !px-3 !text-xs" :class="{ selected: zone === 'exterior' }" @click="zone = 'exterior'">Exterior</button>
            </div>
            <div class="flex items-center gap-2 flex-1 sm:flex-initial sm:min-w-[280px]">
                <label for="buscar-mesa-mesero" class="sr-only">Buscar mesa</label>
                <input id="buscar-mesa-mesero" type="search" x-model="search" class="search-input !min-h-9 !py-1.5 !px-3 !text-xs" placeholder="Buscar mesa…">
                <label for="estado-mesas" class="sr-only">Estado de la mesa</label>
                <select id="estado-mesas" class="search-input !min-h-9 !py-1.5 !px-2.5 !text-xs !w-auto shrink-0" x-model="status">
                    <option value="all">Todas</option>
                    <option value="disponible">Libres</option>
                    <option value="ocupada">Ocupadas</option>
                </select>
            </div>
        </div>

        <div class="floor-tables-grid">
            <template x-for="table in filtered" :key="table.id">
                <article
                    class="floor-table-card"
                    :data-table="table.numero"
                    :class="{
                        'is-occupied': table.estado === 'ocupada' && orderFor(table.id)?.estado !== 'listo',
                        'is-ready': orderFor(table.id)?.estado === 'listo',
                        'is-available': table.estado === 'disponible'
                    }"
                >
                    <div class="floor-table-top">
                        <div>
                            <h3 class="floor-table-title">Mesa <span x-text="table.numero"></span></h3>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="zoneLabel(table.zona)"></p>
                        </div>

                        <div class="floor-table-visual" aria-hidden="true">
                            <span class="chair chair-top"></span>
                            <span class="chair chair-bottom"></span>
                            <span class="chair chair-left"></span>
                            <span class="chair chair-right"></span>
                            <div class="table-surface">
                                <span x-text="table.numero"></span>
                            </div>
                        </div>
                    </div>

                    <template x-if="orderFor(table.id)">
                        <div class="floor-order-box" :class="{ 'is-ready-box': orderFor(table.id)?.estado === 'listo' }">
                            <div class="flex items-center justify-between gap-2">
                                <span
                                    class="status-badge !text-[11px] !py-0.5 !px-2"
                                    :class="'status-' + orderFor(table.id)?.estado"
                                    x-text="$store.restaurant.stateLabel(orderFor(table.id)?.estado)"
                                ></span>
                                <span class="text-[11px] font-medium text-gray-500" x-text="'#' + String(orderFor(table.id)?.id || '').padStart(4, '0') + ' · ' + (orderFor(table.id)?.hora || '')"></span>
                            </div>
                            <div class="flex items-baseline justify-between gap-2 mt-2.5 pt-2 border-t border-black/5">
                                <span class="text-xs text-gray-600" x-text="(orderFor(table.id)?.productos || 0) + ((orderFor(table.id)?.productos === 1) ? ' producto' : ' productos')"></span>
                                <strong class="text-lg font-bold text-gray-900" x-text="$store.restaurant.money(orderFor(table.id)?.total)"></strong>
                            </div>
                        </div>
                    </template>

                    <template x-if="!orderFor(table.id)">
                        <div class="floor-available-row">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700">
                                <span class="w-2 h-2 rounded-full bg-green-600"></span>
                                Disponible
                            </span>
                            <span class="text-xs text-gray-400">Sin cuenta activa</span>
                        </div>
                    </template>

                    <div class="floor-table-footer">
                        <a
                            x-show="table.estado === 'disponible'"
                            :href="baseUrl + '/' + table.id + '/crear'"
                            class="ui-button btn-take-order w-full !min-h-10 !py-2 !text-xs sm:!text-sm"
                        >
                            <x-icon name="plus" />
                            <span>Tomar pedido</span>
                        </a>
                        <a
                            x-show="orderFor(table.id)"
                            :href="baseUrl + '/' + table.id + '/agregar'"
                            class="ui-button btn-view-order w-full !min-h-10 !py-2 !text-xs sm:!text-sm"
                            :class="orderFor(table.id)?.estado === 'listo' ? 'is-ready' : 'is-busy'"
                        >
                            <span>Ver y agregar</span>
                            <x-icon name="arrow" />
                        </a>
                    </div>
                </article>
            </template>
        </div>

        <div class="panel empty-state mt-4" x-show="filtered.length === 0">
            <x-icon name="table" />
            <strong>No hay mesas para este filtro</strong>
            <p class="text-sm">Elige otra zona o cambia el filtro de estado.</p>
        </div>
    </div>
</x-mesero-layout>
