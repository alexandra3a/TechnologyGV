<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CommercialDashboard
{
    public function quotations(int $user, int $currency)
    {
        $totals = DB::table('cotizaciones_productos')->where('state', 1)
            ->selectRaw('cotizaciones_id, SUM(importe_total) as amount')->groupBy('cotizaciones_id');

        return DB::table('cotizaciones as q')
            ->join('oportunidades as o', 'o.id', '=', 'q.oportunidades_id')
            ->join('empresas as c', 'c.id', '=', 'o.clientes_id')
            ->join('estados as s', 's.id', '=', 'q.estados_id')
            ->leftJoinSub($totals, 'totals', 'totals.cotizaciones_id', '=', 'q.id')
            ->where('q.state', 1)->where('o.state', 1)->where('c.state', 1)
            ->where('o.ejecutiva_ventas_id', $user)->where('o.monedas_id', $currency);
    }

    public function orders(int $user, int $currency)
    {
        return $this->quotations($user, $currency)
            ->join('orden_venta as v', 'v.cotizaciones_id', '=', 'q.id')
            ->join('estados as vs', 'vs.id', '=', 'v.estados_id')->where('v.state', 1);
    }

    public function pending($query)
    {
        return $query->whereNotIn(DB::raw('LOWER(TRIM(s.estado))'),
            ['aprobado', 'aprobada', 'rechazado', 'rechazada', 'anulado', 'anulada', 'cancelado', 'cancelada', 'vencido', 'vencida'])
            ->whereNotExists(function ($orders) {
                $orders->selectRaw('1')->from('orden_venta as pending_order')
                    ->whereColumn('pending_order.cotizaciones_id', 'q.id')->where('pending_order.state', 1);
            });
    }

    public function confirmed($query)
    {
        return $query->whereIn(DB::raw('LOWER(TRIM(vs.estado))'), ['aprobado', 'aprobada', 'confirmado', 'confirmada', 'completado', 'completada', 'finalizado', 'finalizada'])
            ->whereNotIn(DB::raw('LOWER(TRIM(s.estado))'), ['anulado', 'anulada', 'cancelado', 'cancelada']);
    }

    public function period($query, string $column, Carbon $from, Carbon $to)
    {
        return $query->where($column, '>=', $from)->where($column, '<', $to->copy()->addDay()->startOfDay());
    }

    public function summary(int $user, int $currency, Carbon $from, Carbon $to): array
    {
        $q = $this->period($this->quotations($user, $currency), 'q.created_at', $from, $to);
        $orders = $this->period($this->orders($user, $currency), 'v.created_at', $from, $to);
        $sales = $this->confirmed(clone $orders);
        $amount = (float) (clone $sales)->sum('totals.amount');
        $confirmedCount = (clone $sales)->count();
        $count = (clone $q)->count();
        $converted = (clone $q)->whereExists(function ($query) {
            $query->selectRaw('1')->from('orden_venta as converted')->join('estados as cs', 'cs.id', '=', 'converted.estados_id')
                ->whereColumn('converted.cotizaciones_id', 'q.id')->where('converted.state', 1)
                ->whereIn(DB::raw('LOWER(TRIM(cs.estado))'), ['aprobado', 'aprobada', 'confirmado', 'confirmada', 'completado', 'completada', 'finalizado', 'finalizada']);
        })->whereNotIn(DB::raw('LOWER(TRIM(s.estado))'), ['anulado', 'anulada', 'cancelado', 'cancelada'])->count();
        $pending = $this->pending(clone $q);
        $follow = $this->pending($this->quotations($user, $currency))
            ->where('q.created_at', '<=', now()->subDays(config('commercial.follow_up_days', 3)));
        $previousEnd = $from->copy()->subDay()->endOfDay();
        $previousStart = $from->copy()->subDays($from->diffInDays($to) + 1);
        $previous = (float) $this->confirmed($this->period($this->orders($user, $currency), 'v.created_at', $previousStart, $previousEnd))->sum('totals.amount');
        $trend = (clone $sales)->selectRaw('DATE(v.created_at) as day, SUM(COALESCE(totals.amount, 0)) as amount')
            ->groupByRaw('DATE(v.created_at)')->orderBy('day')->get();
        $topClients = (clone $sales)->selectRaw('c.id, c.razon_social, SUM(COALESCE(totals.amount, 0)) as amount, COUNT(*) as orders')
            ->groupBy('c.id', 'c.razon_social')->orderByDesc('amount')->limit(5)->get();
        $portfolio = DB::table('empresas')->where('state', 1)->where('tipos_empresas_id', 2)
            ->whereIn('id', DB::table('oportunidades')->select('clientes_id')->where('state', 1)->where('ejecutiva_ventas_id', $user));
        return compact('amount', 'count', 'converted', 'trend', 'topClients') + [
            'approved' => (clone $q)->whereIn(DB::raw('LOWER(TRIM(s.estado))'), ['aprobado', 'aprobada'])->count(),
            'pending' => (clone $pending)->count(), 'pipeline' => (float) (clone $pending)->sum('totals.amount'),
            'follow' => (clone $follow)->count(),
            'urgent' => (clone $follow)->where('q.created_at', '<', now()->subDays(config('commercial.priority_days', 5)))->count(),
            'orders' => (clone $orders)->count(), 'confirmed' => $confirmedCount,
            'conversion' => $count ? round($converted / $count * 100, 1) : 0,
            'growth' => $previous > 0 ? round(($amount - $previous) / $previous * 100, 1) : null,
            'activeClients' => (clone $sales)->distinct()->count('c.id'),
            'clients' => (clone $portfolio)->count(),
            'newClients' => $this->period(clone $portfolio, 'created_at', $from, $to)->count(),
            'ticket' => $confirmedCount ? $amount / $confirmedCount : 0,
        ];
    }
}
