<?php

namespace App\Http\Livewire;

use App\Services\CommercialDashboard as Dashboard;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;

class CommercialDashboard extends Component
{
    use WithPagination;

    public $period = 'month';
    public $currency;
    public $from;
    public $to;
    public $detail = 'follow';

    public function mount()
    {
        $this->currency = DB::table('monedas')->where('state', 1)->orderBy('id')->value('id');
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->toDateString();
    }

    public function updated($property)
    {
        $this->resetPage();
    }

    public function showDetail($detail)
    {
        if (in_array($detail, ['all', 'pending', 'approved', 'follow', 'urgent', 'orders', 'sales'])) {
            $this->detail = $detail;
            $this->resetPage();
        }
    }

    public function render()
    {
        $validator = Validator::make([
            'period' => $this->period, 'from' => $this->from, 'to' => $this->to, 'currency' => $this->currency,
        ], [
            'period' => 'in:today,week,month,previous,custom',
            'from' => 'required|date_format:Y-m-d',
            'to' => 'required|date_format:Y-m-d|after_or_equal:from|before_or_equal:'.now()->toDateString(),
            'currency' => 'nullable|integer|exists:monedas,id',
        ]);
        $this->setErrorBag($validator->errors());
        // Keep the panel usable while a custom date is incomplete or invalid.
        $validDates = !$validator->errors()->has('from') && !$validator->errors()->has('to');
        [$from, $to] = match ($this->period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            'previous' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            'custom' => $validDates ? [Carbon::parse($this->from)->startOfDay(), Carbon::parse($this->to)->endOfDay()] : [now()->startOfMonth(), now()->endOfDay()],
            default => [now()->startOfMonth(), now()->endOfDay()],
        };
        $service = app(Dashboard::class);
        $user = (int) auth()->id();
        $currency = $validator->errors()->has('currency') ? 0 : (int) $this->currency;
        $stats = $service->summary($user, $currency, $from, $to);
        $q = $service->quotations($user, $currency);
        if (in_array($this->detail, ['follow', 'urgent'])) {
            $q = $service->pending($q)->where('q.created_at', '<=', now()->subDays(config('commercial.follow_up_days', 3)));
            if ($this->detail === 'urgent') $q->where('q.created_at', '<', now()->subDays(config('commercial.priority_days', 5)));
        } else {
            $q = $service->period($q, 'q.created_at', $from, $to);
            if ($this->detail === 'pending') $q = $service->pending($q);
            if ($this->detail === 'approved') $q->whereIn(DB::raw('LOWER(TRIM(s.estado))'), ['aprobado', 'aprobada']);
        }
        if (in_array($this->detail, ['orders', 'sales'])) {
            $q = $service->period($service->orders($user, $currency), 'v.created_at', $from, $to)
                ->selectRaw('v.id, v.numero, v.created_at, vs.estado, c.razon_social, COALESCE(totals.amount, 0) as amount')->orderByDesc('v.id');
            if ($this->detail === 'sales') $q = $service->confirmed($q);
        } else {
            $q->selectRaw('q.id, q.numero, q.created_at, s.estado, c.razon_social, COALESCE(totals.amount, 0) as amount')->orderBy('q.created_at');
        }
        $records = $q->paginate(8);
        $currencies = DB::table('monedas')->where('state', 1)->orderBy('id')->get();
        $symbol = $currencies->firstWhere('id', $currency)->simbolo ?? '';
        $target = $from->isSameMonth($to) ? config("commercial.targets.$user.".$from->format('Y-m').".$currency") : null;
        return view('livewire.commercial-dashboard', compact('stats', 'records', 'currencies', 'symbol', 'target') + ['rangeStart' => $from, 'rangeEnd' => $to]);
    }
}
