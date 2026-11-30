export default function waiterTables(tables, orders, baseUrl) {
    return {
        tables,
        orders,
        baseUrl,
        zone: 'all',
        status: 'all',
        search: '',
        init() {
            this.sync(this.$store.restaurant.snapshot);
            this.$watch('$store.restaurant.snapshot', data => this.sync(data));
        },
        sync(data) {
            if (data) {
                this.tables = data.mesas;
                this.orders = data.pedidos;
            }
        },
        orderFor(id) {
            return this.orders.find(order => order.mesa_id === id);
        },
        zoneLabel(zone) {
            return zone === 'exterior' ? 'Terraza exterior' : 'Salón interior';
        },
        get filtered() {
            const term = this.search.trim().toLowerCase();
            return this.tables.filter(table => {
                if (this.zone !== 'all' && this.zone !== table.zona) return false;
                if (this.status !== 'all' && this.status !== table.estado) return false;
                if (!term) return true;
                const order = this.orderFor(table.id);
                const text = `mesa ${table.numero} ${table.zona} ${table.estado} ${order?.estado || ''}`.toLowerCase();
                return text.includes(term);
            });
        },
        get available() {
            return this.tables.filter(table => table.estado === 'disponible').length;
        },
        get occupied() {
            return this.tables.filter(table => table.estado === 'ocupada').length;
        },
        get readyToServe() {
            return this.orders.filter(order => order.estado === 'listo').length;
        },
    };
}
