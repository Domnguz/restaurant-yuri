export default function orderDetail(order, method, received, receiptType, customerName, customerDocument, customerAddress) {
    return {
        order,
        method: method || 'efectivo',
        received: received !== '' && received !== null ? received : Number(order?.total || 0).toFixed(2),
        receiptType: receiptType || 'rapido',
        customerName,
        customerDocument,
        customerAddress,
        init() {
            this.sync(this.$store.restaurant.snapshot);
            this.$watch('$store.restaurant.snapshot', data => this.sync(data));
            this.$watch('method', value => {
                if (value !== 'efectivo' || this.received === '' || Number(this.received) < Number(this.order.total)) {
                    this.received = Number(this.order.total).toFixed(2);
                }
            });
        },
        sync(data) {
            if (data?.pedido?.id === this.order.id) {
                const prevTotal = Number(this.order.total);
                this.order = data.pedido;
                if (Number(this.received) === prevTotal || this.method !== 'efectivo') {
                    this.received = Number(this.order.total).toFixed(2);
                }
            }
        },
        setQuickAmount(amount) {
            this.received = Number(amount).toFixed(2);
        },
        get closed() { return ['pagado', 'cancelado'].includes(this.order.estado); },
        get difference() { return Number(this.received || 0) - this.order.total; },
        get valid() { return this.received !== '' && this.difference >= 0; },
        money(value) { return this.$store.restaurant.money(value); },
        label(state) { return this.$store.restaurant.stateLabel(state); },
        async submit(form) {
            const result = await this.$store.restaurant.submit(form);
            if (result?.pedido) this.order = result.pedido;
        },
        cancel(form) { if (confirm('¿Cancelar este pedido y liberar la mesa?')) this.submit(form); },
    };
}
