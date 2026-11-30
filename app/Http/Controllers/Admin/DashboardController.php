<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $inicioHoy = today();
        $finHoy = $inicioHoy->copy()->addDay();
        $hoyKey = $inicioHoy->format('Y-m-d');
        $ayerKey = $inicioHoy->copy()->subDay()->format('Y-m-d');

        $pagosSemanaRaw = Pedido::where('pagado_at', '>=', $inicioHoy->copy()->subDays(6))
            ->where('pagado_at', '<', $finHoy)
            ->where('estado', 'pagado')
            ->selectRaw('DATE(pagado_at) as fecha, metodo_pago, COUNT(*) as cantidad, SUM(total) as ventas')
            ->groupByRaw('DATE(pagado_at), metodo_pago')
            ->get();

        $ventasPorDia = $pagosSemanaRaw->groupBy('fecha')
            ->map(fn ($rows) => (float) $rows->sum('ventas'));

        $ventasHoy = (float) ($ventasPorDia[$hoyKey] ?? 0);
        $ventasAyer = (float) ($ventasPorDia[$ayerKey] ?? 0);

        $pagosHoyRows = $pagosSemanaRaw->where('fecha', $hoyKey);
        $pagadosHoy = (int) $pagosHoyRows->sum('cantidad');
        $ticketPromedio = $pagadosHoy > 0 ? round($ventasHoy / $pagadosHoy, 2) : 0.0;

        $metodosPago = collect(['efectivo', 'yape', 'plin', 'tarjeta'])->mapWithKeys(function ($metodo) use ($pagosHoyRows) {
            $rows = $pagosHoyRows->filter(fn ($row) => ($row->metodo_pago ?: 'efectivo') === $metodo);

            return [
                $metodo => [
                    'cantidad' => (int) $rows->sum('cantidad'),
                    'total' => (float) $rows->sum('ventas'),
                ],
            ];
        })->all();

        $pedidosHoy = Pedido::where('created_at', '>=', $inicioHoy)
            ->where('created_at', '<', $finHoy)
            ->count();

        $mesas = Mesa::orderBy('numero')->get(['id', 'numero', 'zona', 'estado']);
        $mesasOcupadas = $mesas->where('estado', 'ocupada')->count();
        $totalMesas = $mesas->count();

        $activos = Pedido::whereNotIn('estado', ['pagado', 'cancelado'])
            ->latest()
            ->get(['id', 'mesa_id', 'user_id', 'estado', 'total', 'updated_at']);

        $pedidosActivos = $activos->count();
        $porCobrar = (float) $activos->sum('total');
        $estadosActivos = [
            'pendiente' => $activos->where('estado', 'pendiente')->count(),
            'listo' => $activos->where('estado', 'listo')->count(),
            'entregado' => $activos->where('estado', 'entregado')->count(),
        ];

        $ultimosPedidos = Pedido::with(['mesa', 'usuario', 'detalles.productos', 'detalles.componentesMixto'])
            ->latest()
            ->take(5)
            ->get();

        // Ventas de los últimos 7 días
        $ventasSemana = collect();

        for ($i = 6; $i >= 0; $i--) {
            $fecha = today()->subDays($i);

            $ventasSemana->push([
                'fecha' => $fecha->format('d/m'),
                'ventas' => (float) ($ventasPorDia[$fecha->format('Y-m-d')] ?? 0),
            ]);
        }

        return view('admin.dashboard', compact(
            'ventasHoy',
            'ventasAyer',
            'pagadosHoy',
            'ticketPromedio',
            'metodosPago',
            'pedidosHoy',
            'mesas',
            'mesasOcupadas',
            'totalMesas',
            'activos',
            'pedidosActivos',
            'porCobrar',
            'estadosActivos',
            'ultimosPedidos',
            'ventasSemana'
        ));
    }
}
