export default function restaurantDashboard(initial, initialTables = [], initialOrders = [], ordersBaseUrl = '/admin/pedidos') {
    return {
        initial,
        initialTables,
        initialOrders,
        ordersBaseUrl,
        salonZone: 'all',
        activeDayIndex: 6,
        get summary() {
            return this.$store.restaurant.snapshot?.resumen || this.initial;
        },
        get tables() {
            return this.$store.restaurant.snapshot?.mesas || this.initialTables;
        },
        get orders() {
            return this.$store.restaurant.snapshot?.pedidos || this.initialOrders;
        },
        get filteredTables() {
            return this.tables.filter(t => this.salonZone === 'all' || t.zona === this.salonZone);
        },
        get freeTables() {
            return Math.max(0, Number(this.summary.totalMesas || 0) - Number(this.summary.mesasOcupadas || 0));
        },
        get occupancyPercent() {
            const total = Number(this.summary.totalMesas || 0);
            if (total <= 0) return 0;
            return Math.round((Number(this.summary.mesasOcupadas || 0) / total) * 100);
        },
        get ringDashOffset() {
            const circumference = 2 * Math.PI * 38;
            return circumference * (1 - this.occupancyPercent / 100);
        },
        get weekTotal() {
            return (this.summary.ventasSemana || []).reduce((sum, day) => sum + Number(day.ventas || 0), 0);
        },
        get weekAvg() {
            const days = (this.summary.ventasSemana || []).length || 7;
            return this.weekTotal / days;
        },
        get weekMax() {
            return Math.max(1, ...(this.summary.ventasSemana || []).map(day => Number(day.ventas || 0)));
        },
        get bestDay() {
            const list = this.summary.ventasSemana || [];
            if (!list.length) return { fecha: 'Hoy', ventas: 0 };
            return list.reduce((best, day) => (Number(day.ventas || 0) > Number(best.ventas || 0) ? day : best), list[0]);
        },
        get selectedDay() {
            const list = this.summary.ventasSemana || [];
            return list[this.activeDayIndex] || list[list.length - 1] || { fecha: 'Hoy', ventas: 0 };
        },
        get dayDeltaLabel() {
            const hoy = Number(this.summary.ventasHoy || 0);
            const ayer = Number(this.summary.ventasAyer || 0);
            if (hoy === 0 && ayer === 0) return 'Sin cobros registrados aún';
            if (ayer === 0) return 'Primeros ingresos del día';
            const diff = Math.round(((hoy - ayer) / ayer) * 100);
            return diff >= 0 ? `+${diff}% vs ayer` : `${diff}% vs ayer`;
        },
        get paymentMethods() {
            const raw = this.summary.metodosPago || {};
            const totalCobrado = Math.max(
                0,
                ['efectivo', 'yape', 'plin', 'tarjeta'].reduce((sum, key) => sum + Number(raw[key]?.total || 0), 0)
            );
            const specs = [
                { key: 'efectivo', label: 'Efectivo', barColor: '#2f7d5c', badgeBg: '#eaf5ee', badgeText: '#226146' },
                { key: 'yape', label: 'Yape', barColor: '#7c3aed', badgeBg: '#f3e8ff', badgeText: '#6b21a8' },
                { key: 'plin', label: 'Plin', barColor: '#0284c7', badgeBg: '#e0f2fe', badgeText: '#075985' },
                { key: 'tarjeta', label: 'Tarjeta', barColor: '#475569', badgeBg: '#f1f5f9', badgeText: '#334155' },
            ];
            return specs.map(spec => {
                const entry = raw[spec.key] || { cantidad: 0, total: 0 };
                const total = Number(entry.total || 0);
                const cantidad = Number(entry.cantidad || 0);
                const percent = totalCobrado > 0 ? Math.round((total / totalCobrado) * 100) : 0;
                return { ...spec, total, cantidad, percent };
            });
        },
        orderFor(tableId) {
            return this.orders.find(order => order.mesa_id === tableId);
        },
        tableHref(table) {
            const order = this.orderFor(table.id);
            return order ? `${this.ordersBaseUrl}/${order.id}` : this.ordersBaseUrl;
        },
        shortAmount(value) {
            const n = Number(value || 0);
            if (n === 0) return '0';
            return Number.isInteger(n) ? `${n}` : n.toFixed(1);
        },
        money(value) {
            return this.$store.restaurant.money(value);
        },
    };
}
