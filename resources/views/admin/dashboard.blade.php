<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p>Tu restaurante, al día</p>
                <h2>Resumen del día</h2>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl px-3 py-1.5">
                <x-icon name="clock" class="!w-3.5 !h-3.5 text-emerald-700" />
                {{ now('America/Lima')->format('d/m/Y') }}
            </span>
        </div>
    </x-slot>

    @php
        $initialSummary = [
            'ventasHoy' => (float) $ventasHoy,
            'ventasAyer' => (float) $ventasAyer,
            'pagadosHoy' => $pagadosHoy,
            'ticketPromedio' => (float) $ticketPromedio,
            'metodosPago' => $metodosPago,
            'pedidosHoy' => $pedidosHoy,
            'mesasOcupadas' => $mesasOcupadas,
            'totalMesas' => $totalMesas,
            'pedidosActivos' => $pedidosActivos,
            'porCobrar' => (float) $porCobrar,
            'estadosActivos' => $estadosActivos,
            'ventasSemana' => $ventasSemana->values()->all(),
            'ultimosPedidos' => $ultimosPedidos->map(fn ($order) => app(\App\Services\RestaurantSnapshot::class)->order($order, true))->values()->all(),
        ];
        $initialTables = $mesas->map(fn ($m) => $m->only(['id', 'numero', 'zona', 'estado']))->values()->all();
        $initialOrders = $activos->map(fn ($o) => [
            'id' => $o->id,
            'mesa_id' => $o->mesa_id,
            'estado' => $o->estado,
            'total' => (float) $o->total,
        ])->values()->all();
    @endphp

    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 py-3 sm:py-5 space-y-4 sm:space-y-5"
        x-data="restaurantDashboard(@js($initialSummary), @js($initialTables), @js($initialOrders), @js(url('/admin/pedidos')))"
    >
        {{-- Banner Principal Cálido (Combina con la paleta crema/arena de toda la web) --}}
        <section class="dash-hero">
            <div class="dash-hero-copy">
                <p class="eyebrow !text-emerald-800">CONTROL DEL SERVICIO · MR. YURI</p>
                <h2>Hola, {{ explode(' ', auth()->user()->name)[0] }}. <span>Todo listo para atender.</span></h2>
                <p class="dash-hero-subtitle">
                    Tienes <strong x-text="summary.pedidosActivos + (summary.pedidosActivos === 1 ? ' pedido activo' : ' pedidos activos')"></strong>
                    (<strong x-text="money(summary.porCobrar)"></strong> por cobrar) y
                    <strong class="text-emerald-800" x-text="freeTables + (freeTables === 1 ? ' mesa libre' : ' mesas libres')"></strong> en el salón.
                </p>

                <div class="dash-hero-actions">
                    <a href="{{ route('admin.pedidos.index') }}" class="ui-button !min-h-10 !py-2 !px-4 !text-xs sm:!text-sm">
                        <x-icon name="orders" />
                        <span>Gestionar pedidos</span>
                    </a>
                    <a href="{{ route('admin.productos.index') }}" class="ui-button secondary !min-h-10 !py-2 !px-4 !text-xs sm:!text-sm">
                        <x-icon name="plate" />
                        <span>Ver carta</span>
                    </a>
                </div>
            </div>

            <div class="dash-hero-gauge" aria-label="Ocupación actual del salón">
                <div class="dash-ring-wrap">
                    <svg class="dash-ring-svg" viewBox="0 0 96 96" aria-hidden="true">
                        <circle cx="48" cy="48" r="38" class="dash-ring-track" />
                        <circle
                            cx="48"
                            cy="48"
                            r="38"
                            class="dash-ring-fill"
                            stroke-dasharray="238.76"
                            :stroke-dashoffset="ringDashOffset"
                        />
                    </svg>
                    <div class="dash-ring-center">
                        <strong x-text="occupancyPercent + '%'">{{ $totalMesas > 0 ? round(($mesasOcupadas / $totalMesas) * 100) : 0 }}%</strong>
                        <span>Salón</span>
                    </div>
                </div>
                <div class="dash-gauge-meta">
                    <small>Mesas ocupadas</small>
                    <strong x-text="summary.mesasOcupadas + ' de ' + summary.totalMesas">{{ $mesasOcupadas }} de {{ $totalMesas }}</strong>
                    <div class="dash-gauge-pills">
                        <span class="text-emerald-800"><strong x-text="freeTables">{{ $totalMesas - $mesasOcupadas }}</strong> libres</span>
                        <span>·</span>
                        <span class="text-amber-800"><strong x-text="summary.estadosActivos?.listo || 0">{{ $estadosActivos['listo'] }}</strong> listos</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4 Tarjetas KPI Alineadas y Compactas --}}
        <div class="dash-kpi-grid">
            <article class="dash-kpi-card">
                <div class="dash-kpi-head">
                    <span class="dash-kpi-label">Ventas de hoy</span>
                    <span class="dash-kpi-icon icon-emerald"><x-icon name="money" /></span>
                </div>
                <p class="dash-kpi-value" x-text="money(summary.ventasHoy)">S/ {{ number_format($ventasHoy, 2) }}</p>
                <div class="dash-kpi-foot">
                    <span>Ticket prom. <strong x-text="money(summary.ticketPromedio)"></strong></span>
                </div>
            </article>

            <article class="dash-kpi-card">
                <div class="dash-kpi-head">
                    <span class="dash-kpi-label">Por cobrar</span>
                    <span class="dash-kpi-icon icon-caramel"><x-icon name="bag" /></span>
                </div>
                <p class="dash-kpi-value" x-text="money(summary.porCobrar)">S/ {{ number_format($porCobrar, 2) }}</p>
                <div class="dash-kpi-foot">
                    <span><strong x-text="summary.pedidosActivos"></strong> cuentas · <strong x-text="summary.pedidosHoy"></strong> hoy</span>
                </div>
            </article>

            <article class="dash-kpi-card">
                <div class="dash-kpi-head">
                    <span class="dash-kpi-label">Mesas ocupadas</span>
                    <span class="dash-kpi-icon icon-emerald"><x-icon name="table" /></span>
                </div>
                <p class="dash-kpi-value">
                    <span x-text="summary.mesasOcupadas"></span><span class="text-base font-normal text-gray-400"> / <span x-text="summary.totalMesas"></span></span>
                </p>
                <div class="dash-kpi-foot">
                    <span class="text-emerald-800 font-medium" x-text="freeTables + (freeTables === 1 ? ' mesa disponible' : ' mesas disponibles')"></span>
                </div>
            </article>

            <article class="dash-kpi-card">
                <div class="dash-kpi-head">
                    <span class="dash-kpi-label">En cocina y sala</span>
                    <span class="dash-kpi-icon icon-slate"><x-icon name="clock" /></span>
                </div>
                <p class="dash-kpi-value" x-text="summary.pedidosActivos">{{ $pedidosActivos }}</p>
                <div class="dash-kpi-foot">
                    <span><strong x-text="summary.estadosActivos?.pendiente || 0"></strong> prep · <strong class="text-emerald-800" x-text="summary.estadosActivos?.listo || 0"></strong> listos · <strong x-text="summary.estadosActivos?.entregado || 0"></strong> serv</span>
                </div>
            </article>
        </div>

        {{-- Analítica: Gráfico Semanal Interactivo + Cobros por Método --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-5">
            <section class="panel !p-4 sm:!p-6 xl:col-span-2 flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="eyebrow">RENDIMIENTO SEMANAL</p>
                        <h3 class="text-base sm:text-lg font-bold mt-0.5">Ventas de los últimos 7 días</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-gray-500 block">Acumulado 7 días</span>
                        <strong class="text-lg sm:text-xl font-bold text-gray-900" x-text="money(weekTotal)">S/ {{ number_format($ventasSemana->sum('ventas'), 2) }}</strong>
                    </div>
                </div>

                <div class="dash-chart-summary-strip mt-3">
                    <div class="dash-chart-stat">
                        <span class="dash-chart-stat-label" x-text="'Día · ' + (activeDayIndex === 6 ? 'Hoy' : selectedDay.fecha)">Día · Hoy</span>
                        <strong class="dash-chart-stat-value !text-emerald-800" x-text="money(selectedDay.ventas)"></strong>
                    </div>
                    <div class="dash-chart-stat">
                        <span class="dash-chart-stat-label">Promedio</span>
                        <strong class="dash-chart-stat-value" x-text="money(weekAvg)"></strong>
                    </div>
                    <div class="dash-chart-stat">
                        <span class="dash-chart-stat-label" x-text="'Mejor · ' + bestDay.fecha">Mejor día</span>
                        <strong class="dash-chart-stat-value" x-text="money(bestDay.ventas)"></strong>
                    </div>
                </div>

                <div class="sales-chart-v2" role="img" :aria-label="'Ventas de los últimos siete días. Total: ' + money(weekTotal)">
                    <div class="sales-gridlines" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <template x-for="(day, index) in summary.ventasSemana" :key="day.fecha">
                        <button
                            type="button"
                            class="sales-col-v2"
                            :class="{ 'is-selected': activeDayIndex === index, 'is-today': index === 6 }"
                            @mouseenter="activeDayIndex = index"
                            @click="activeDayIndex = index"
                        >
                            <span class="sales-val-v2" x-text="day.ventas > 0 ? 'S/' + shortAmount(day.ventas) : '0'"></span>
                            <div class="sales-track-v2">
                                <div
                                    class="sales-bar-v2"
                                    :class="{ 'is-today': index === 6, 'is-selected': activeDayIndex === index }"
                                    :style="{ height: day.ventas > 0 ? Math.max(10, (day.ventas / weekMax) * 100) + '%' : '4px' }"
                                ></div>
                            </div>
                            <span class="sales-day-v2" x-text="index === 6 ? 'Hoy' : day.fecha"></span>
                        </button>
                    </template>
                </div>
            </section>

            <section class="panel !p-4 sm:!p-6 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div>
                            <p class="eyebrow">CAJA DEL DÍA</p>
                            <h3 class="text-base sm:text-lg font-bold mt-0.5">Cobros por método</h3>
                        </div>
                        <span class="status-badge status-listo !text-xs" x-text="summary.pagadosHoy + (summary.pagadosHoy === 1 ? ' cobro' : ' cobros')"></span>
                    </div>

                    <div class="space-y-3">
                        <template x-for="pm in paymentMethods" :key="pm.key">
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full shrink-0" :style="{ backgroundColor: pm.barColor }"></span>
                                        <span class="font-semibold text-gray-800" x-text="pm.label"></span>
                                        <span class="text-gray-400" x-text="'(' + pm.cantidad + ')'"></span>
                                    </div>
                                    <strong class="font-bold text-gray-900" x-text="money(pm.total)"></strong>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300" :style="{ width: Math.max(pm.total > 0 ? 6 : 0, pm.percent) + '%', backgroundColor: pm.barColor }"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100">
                    <p class="eyebrow mb-2.5">ACCESOS RÁPIDOS</p>
                    <div class="grid grid-cols-1 gap-2">
                        <a href="{{ route('admin.pedidos.index') }}" class="dash-mini-link">
                            <span class="dash-kpi-icon !w-8 !h-8 icon-emerald"><x-icon name="orders" /></span>
                            <span class="flex-1 min-w-0">
                                <strong class="block text-xs sm:text-sm font-semibold text-gray-900">Tablero de pedidos</strong>
                                <small class="block text-[11px] text-gray-500">Cocina, mesas y cobros</small>
                            </span>
                            <x-icon name="arrow" class="!w-4 !h-4 text-gray-400" />
                        </a>
                        <a href="{{ route('admin.productos.index') }}" class="dash-mini-link">
                            <span class="dash-kpi-icon !w-8 !h-8 icon-caramel"><x-icon name="plate" /></span>
                            <span class="flex-1 min-w-0">
                                <strong class="block text-xs sm:text-sm font-semibold text-gray-900">Carta de productos</strong>
                                <small class="block text-[11px] text-gray-500">Precios, Mixto y disponibilidad</small>
                            </span>
                            <x-icon name="arrow" class="!w-4 !h-4 text-gray-400" />
                        </a>
                        <a href="{{ route('admin.categorias.index') }}" class="dash-mini-link">
                            <span class="dash-kpi-icon !w-8 !h-8 icon-slate"><x-icon name="categories" /></span>
                            <span class="flex-1 min-w-0">
                                <strong class="block text-xs sm:text-sm font-semibold text-gray-900">Categorías</strong>
                                <small class="block text-[11px] text-gray-500">Organización del menú</small>
                            </span>
                            <x-icon name="arrow" class="!w-4 !h-4 text-gray-400" />
                        </a>
                    </div>
                </div>
            </section>
        </div>

        {{-- Monitor de Mesas en Vivo --}}
        <section class="panel !p-4 sm:!p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                <div>
                    <p class="eyebrow">SALÓN EN TIEMPO REAL</p>
                    <h3 class="text-base sm:text-lg font-bold mt-0.5">Estado de las mesas</h3>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex gap-1">
                        <button type="button" class="filter-chip !py-1 !px-2.5 !text-xs" :class="{ selected: salonZone === 'all' }" @click="salonZone = 'all'">Todas</button>
                        <button type="button" class="filter-chip !py-1 !px-2.5 !text-xs" :class="{ selected: salonZone === 'interior' }" @click="salonZone = 'interior'">Interior</button>
                        <button type="button" class="filter-chip !py-1 !px-2.5 !text-xs" :class="{ selected: salonZone === 'exterior' }" @click="salonZone = 'exterior'">Exterior</button>
                    </div>
                </div>
            </div>

            <div class="dash-tables-strip">
                <template x-for="table in filteredTables" :key="table.id">
                    <a
                        :href="tableHref(table)"
                        class="dash-table-mini"
                        :class="{
                            'is-occupied': table.estado === 'ocupada' && orderFor(table.id)?.estado !== 'listo',
                            'is-ready': orderFor(table.id)?.estado === 'listo'
                        }"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <strong class="text-sm font-bold text-gray-900 block">Mesa <span x-text="table.numero"></span></strong>
                                <span class="text-[11px] text-gray-500 capitalize" x-text="table.zona"></span>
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

                        <div class="mt-2 pt-2 border-t border-black/5 flex items-center justify-between gap-1 text-xs">
                            <template x-if="orderFor(table.id)">
                                <div class="flex items-center justify-between w-full gap-1">
                                    <span class="font-semibold truncate" :class="orderFor(table.id)?.estado === 'listo' ? 'text-emerald-800' : 'text-amber-900'" x-text="$store.restaurant.stateLabel(orderFor(table.id)?.estado)"></span>
                                    <strong class="text-gray-900 shrink-0" x-text="money(orderFor(table.id)?.total)"></strong>
                                </div>
                            </template>
                            <template x-if="!orderFor(table.id)">
                                <div class="flex items-center justify-between w-full gap-1">
                                    <span class="text-emerald-700 font-semibold">Libre</span>
                                    <span class="text-[11px] text-gray-400">Disponible</span>
                                </div>
                            </template>
                        </div>
                    </a>
                </template>
            </div>
        </section>

        {{-- Últimos pedidos --}}
        <section class="panel !p-0 overflow-hidden">
            <div class="p-4 sm:p-5 flex flex-wrap justify-between items-center gap-3 border-b border-gray-100">
                <div>
                    <h3 class="text-base sm:text-lg font-bold">Últimos pedidos</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Actividad reciente del restaurante.</p>
                </div>
                <a href="{{ route('admin.pedidos.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">Ver activos →</a>
            </div>

            <div class="empty-state" x-show="summary.ultimosPedidos.length === 0">
                <x-icon name="orders" />
                <strong>Todo listo para el primer pedido</strong>
                <p class="text-sm">Los pedidos que registre tu equipo aparecerán aquí.</p>
            </div>

            <div class="divide-y divide-gray-100 md:hidden" x-show="summary.ultimosPedidos.length > 0">
                <template x-for="order in summary.ultimosPedidos" :key="order.id">
                    <div class="p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <strong class="text-sm font-bold text-gray-900">#<span x-text="String(order.id).padStart(4, '0')"></span></strong>
                                <span class="text-xs font-semibold text-gray-600">Mesa <span x-text="order.mesa_numero"></span></span>
                                <span class="status-badge !text-[11px] !py-0.5 !px-2" :class="'status-' + order.estado" x-text="$store.restaurant.stateLabel(order.estado)"></span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 truncate">
                                <span x-text="order.mesero"></span> · <span x-text="order.fecha"></span>
                                <span x-show="order.estado === 'pagado' && order.pago?.metodo" class="capitalize" x-text="' · ' + order.pago?.metodo"></span>
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <strong class="block text-sm font-bold text-gray-900" x-text="money(order.total)"></strong>
                            <a :href="@js(url('/admin/pedidos')) + '/' + order.id" class="text-xs font-semibold text-emerald-800 hover:underline mt-0.5 inline-block">Ver →</a>
                        </div>
                    </div>
                </template>
            </div>

            <div class="hidden md:block overflow-x-auto" x-show="summary.ultimosPedidos.length > 0">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>PEDIDO</th>
                            <th>MESA</th>
                            <th>ATENDIDO POR</th>
                            <th>ESTADO</th>
                            <th>COBRO / CLIENTE</th>
                            <th>TOTAL</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="order in summary.ultimosPedidos" :key="order.id">
                            <tr>
                                <td class="font-semibold">
                                    #<span x-text="String(order.id).padStart(4, '0')"></span>
                                    <small class="block text-gray-400 font-normal" x-text="order.fecha"></small>
                                </td>
                                <td>
                                    <span class="font-semibold text-gray-800">Mesa <span x-text="order.mesa_numero"></span></span>
                                    <small class="block text-gray-400 capitalize" x-text="order.zona"></small>
                                </td>
                                <td x-text="order.mesero"></td>
                                <td>
                                    <span class="status-badge" :class="'status-' + order.estado" x-text="$store.restaurant.stateLabel(order.estado)"></span>
                                </td>
                                <td>
                                    <template x-if="order.estado === 'pagado'">
                                        <div class="text-xs">
                                            <span class="font-semibold capitalize text-gray-800" x-text="order.pago?.metodo || 'Pagado'"></span>
                                            <small class="block text-gray-400 truncate max-w-[140px]" x-text="order.pago?.cliente_nombre || 'Cliente'"></small>
                                        </div>
                                    </template>
                                    <template x-if="order.estado !== 'pagado'">
                                        <span class="text-xs text-gray-400">En curso</span>
                                    </template>
                                </td>
                                <td class="font-bold whitespace-nowrap text-gray-900" x-text="money(order.total)"></td>
                                <td class="text-right whitespace-nowrap">
                                    <a :href="@js(url('/admin/pedidos')) + '/' + order.id" class="text-emerald-800 hover:underline text-xs font-bold">Ver detalle →</a>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
