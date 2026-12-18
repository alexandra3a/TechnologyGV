<div class="commercial-dashboard" wire:poll.120s>
    @php
        $money = fn ($value) => $symbol.' '.number_format($value, 2, '.', ',');
        $progress = $target > 0 ? round($stats['amount'] / $target * 100, 1) : null;
        $labels = ['all' => 'Cotizaciones generadas', 'pending' => 'Pendientes de aprobación', 'approved' => 'Cotizaciones aprobadas', 'follow' => 'Cotizaciones por seguir', 'urgent' => 'Atención prioritaria', 'orders' => 'Órdenes de venta', 'sales' => 'Ventas aprobadas'];
    @endphp
    <div class="commercial-heading">
        <div><h1>Mi panel comercial</h1><p>Tu actividad, tus oportunidades y el siguiente paso.</p></div>
        <a class="commercial-primary" href="{{ route('cotizaciones') }}"><i class="fi fi-rr-document" aria-hidden="true"></i> Ir a cotizaciones <span aria-hidden="true">→</span></a>
    </div>

    <form class="commercial-filters" wire:submit.prevent="$refresh">
        <div><label for="dashboard-period">Periodo</label><select id="dashboard-period" wire:model="period">
            <option value="today">Hoy</option><option value="week">Últimos 7 días</option><option value="month">Mes actual</option><option value="previous">Mes anterior</option><option value="custom">Rango personalizado</option>
        </select></div>
        @if($period === 'custom')
            <div><label for="dashboard-from">Desde</label><input type="date" id="dashboard-from" wire:model.lazy="from" max="{{ now()->toDateString() }}"></div>
            <div><label for="dashboard-to">Hasta</label><input type="date" id="dashboard-to" wire:model.lazy="to" max="{{ now()->toDateString() }}"></div>
        @endif
        <div><label for="dashboard-currency">Moneda</label><select id="dashboard-currency" wire:model="currency">@foreach($currencies as $item)<option value="{{ $item->id }}">{{ $item->moneda }} ({{ $item->simbolo }})</option>@endforeach</select></div>
        <div class="commercial-date">{{ $rangeStart->format('d/m/Y') }} — {{ $rangeEnd->format('d/m/Y') }}<small>Solo tu gestión comercial · Sin mezclar monedas</small></div>
        <button type="submit" class="commercial-refresh" wire:loading.attr="disabled"><i class="fi fi-rr-refresh" aria-hidden="true"></i> Actualizar</button>
        <span wire:loading class="commercial-loading" role="status">Actualizando indicadores…</span>
        @error('from')<p class="commercial-error">Ingresa una fecha inicial válida.</p>@enderror
        @error('to')<p class="commercial-error">La fecha final debe ser igual o posterior al inicio y no superar hoy.</p>@enderror
    </form>

    <section class="commercial-kpis" aria-label="Resumen comercial">
        <button type="button" wire:click="showDetail('sales')" class="commercial-kpi commercial-sales"><span>Ventas del periodo <i class="fi fi-rr-chart-line-up" aria-hidden="true"></i></span><strong>{{ $money($stats['amount']) }}</strong><small>@if($stats['growth'] !== null){{ $stats['growth'] > 0 ? '+' : '' }}{{ $stats['growth'] }}% frente al periodo anterior equivalente @else Sin base de comparación anterior @endif</small></button>
        <div class="commercial-kpi"><span>Cumplimiento de meta <i class="fi fi-rr-target" aria-hidden="true"></i></span><strong>{{ $progress !== null ? $progress.'%' : '—' }}</strong><small>{{ $target > 0 ? 'Meta mensual: '.$money($target) : 'Sin meta configurada' }}</small></div>
        <button type="button" wire:click="showDetail('all')" class="commercial-kpi"><span>Cotizaciones generadas <i class="fi fi-rr-document" aria-hidden="true"></i></span><strong>{{ $stats['count'] }}</strong><small>{{ $stats['pending'] }} pendientes de aprobación</small></button>
        <button type="button" wire:click="showDetail('orders')" class="commercial-kpi"><span>Órdenes de venta <i class="fi fi-rr-shopping-cart" aria-hidden="true"></i></span><strong>{{ $stats['orders'] }}</strong><small>{{ $stats['confirmed'] }} aprobadas o completadas</small></button>
    </section>

    <div class="commercial-grid">
        <section class="commercial-panel commercial-evolution">
            <div class="commercial-section-heading"><div><h2>Evolución de ventas</h2><p>Importe diario de órdenes aprobadas, con IGV.</p></div><span class="commercial-tag">{{ $symbol }}</span></div>
            @if($stats['trend']->isNotEmpty())
                @php $max = max(1, $stats['trend']->max('amount')); @endphp
                <div class="commercial-chart" role="list" aria-label="Ventas por día">
                    @foreach($stats['trend'] as $day)
                        <div class="commercial-chart-column" role="listitem" title="{{ \Carbon\Carbon::parse($day->day)->format('d/m') }}: {{ $money($day->amount) }}">
                            <span>{{ number_format($day->amount, 0) }}</span><div class="commercial-bar-area"><div class="commercial-bar" style="height: {{ max(2, $day->amount / $max * 100) }}%"></div></div><small>{{ \Carbon\Carbon::parse($day->day)->format('d/m') }}</small>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="commercial-empty"><i class="fi fi-rr-chart-histogram" aria-hidden="true"></i><strong>Aún no hay ventas en este periodo</strong><p>Las órdenes aprobadas aparecerán aquí al registrarse.</p></div>
            @endif
            <div class="commercial-chart-footer"><span>Ticket promedio <strong>{{ $money($stats['ticket']) }}</strong></span><span>Clientes con compras <strong>{{ $stats['activeClients'] }}</strong></span></div>
        </section>

        <section class="commercial-panel">
            <div class="commercial-section-heading"><div><h2>Objetivo comercial</h2><p>Avance del periodo hacia la meta mensual.</p></div></div>
            <div class="commercial-goal"><strong>{{ $money($stats['amount']) }}</strong><span>{{ $progress !== null ? $progress.'%' : 'Sin meta' }}</span></div>
            <div class="commercial-progress" role="progressbar" aria-label="Cumplimiento de meta" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ min(100, max(0, $progress ?? 0)) }}"><span style="width: {{ min(100, max(0, $progress ?? 0)) }}%"></span></div>
            <p class="commercial-goal-caption">{{ $target > 0 ? 'Por alcanzar: '.$money(max(0, $target - $stats['amount'])) : 'Solicita a administración configurar tu meta por mes y moneda.' }}</p>
            <div class="commercial-divider"></div>
            <h3>Gestión de cotizaciones</h3>
            <div class="commercial-quote-stats">
                <button type="button" wire:click="showDetail('approved')"><span><b class="commercial-dot green"></b>Aprobadas</span><strong>{{ $stats['approved'] }}</strong></button>
                <button type="button" wire:click="showDetail('pending')"><span><b class="commercial-dot amber"></b>Pendientes</span><strong>{{ $stats['pending'] }}</strong></button>
                <button type="button" wire:click="showDetail('all')"><span>Tasa de conversión</span><strong>{{ $stats['conversion'] }}%</strong></button>
            </div>
            <p class="commercial-note">{{ $stats['converted'] }} de {{ $stats['count'] }} cotizaciones del periodo tienen una orden aprobada.</p>
        </section>

        <section class="commercial-panel">
            <div class="commercial-section-heading"><div><h2>Mis pendientes comerciales</h2><p>Oportunidades abiertas de cualquier fecha.</p></div><i class="fi fi-rr-bell" aria-hidden="true"></i></div>
            <button type="button" class="commercial-task" wire:click="showDetail('urgent')"><div><strong>{{ $stats['urgent'] }} cotizaciones de atención prioritaria</strong><small>Más de {{ config('commercial.priority_days', 5) }} días sin aprobación</small></div><span class="commercial-badge urgent">Prioridad alta</span></button>
            <button type="button" class="commercial-task" wire:click="showDetail('follow')"><div><strong>{{ $stats['follow'] }} cotizaciones requieren seguimiento</strong><small>Desde {{ config('commercial.follow_up_days', 3) }} días de antigüedad · incluye prioritarias</small></div><span class="commercial-badge attention">Seguimiento</span></button>
            <button type="button" class="commercial-task" wire:click="showDetail('pending')"><div><strong>{{ $money($stats['pipeline']) }} en oportunidades abiertas</strong><small>Cotizaciones pendientes del periodo seleccionado</small></div><span aria-hidden="true">→</span></button>
            <p class="commercial-note">La antigüedad se calcula desde la creación; no representa el último contacto con el cliente.</p>
        </section>

        <section class="commercial-panel">
            <div class="commercial-section-heading"><div><h2>Mi cartera de clientes</h2><p>Clientes vinculados a tus oportunidades.</p></div><i class="fi fi-rr-users" aria-hidden="true"></i></div>
            <dl class="commercial-portfolio"><div><dt>En mi cartera</dt><dd>{{ $stats['clients'] }}</dd></div><div><dt>Con compras en el periodo</dt><dd>{{ $stats['activeClients'] }}</dd></div><div><dt>Nuevos en el periodo</dt><dd>{{ $stats['newClients'] }}</dd></div></dl>
            <h3>Top 5 por ventas</h3>
            @forelse($stats['topClients'] as $client)
                <div class="commercial-client"><span title="{{ $client->razon_social }}">{{ $client->razon_social }}</span><strong>{{ $money($client->amount) }}</strong></div>
            @empty
                <p class="commercial-note">Los clientes con ventas aparecerán aquí.</p>
            @endforelse
        </section>
    </div>

    <section class="commercial-panel commercial-detail" aria-label="Detalle de indicadores" wire:loading.class="commercial-updating">
        <div class="commercial-section-heading"><div><h2>{{ $labels[$detail] ?? 'Cotizaciones' }}</h2><p>{{ in_array($detail, ['follow', 'urgent']) ? 'Pendientes de toda tu cartera, ordenadas por antigüedad.' : 'Documentos del periodo y moneda seleccionados.' }}</p></div><span class="commercial-tag">{{ $records->total() }} registros</span></div>
        <div class="commercial-tabs" role="group" aria-label="Seleccionar detalle">
            @foreach($labels as $key => $label)<button type="button" wire:click="showDetail('{{ $key }}')" aria-pressed="{{ $detail === $key ? 'true' : 'false' }}">{{ $label }}</button>@endforeach
        </div>
        <div class="commercial-table-scroll"><table><thead><tr><th>Documento</th><th>Cliente</th><th>Fecha</th><th>Estado</th><th class="commercial-number">Importe con IGV</th><th><span class="commercial-sr-only">Acción</span></th></tr></thead><tbody>
            @forelse($records as $record)
                <tr wire:key="{{ $detail }}-{{ $record->id }}"><td><strong>{{ $record->numero ?: '#'.$record->id }}</strong></td><td>{{ $record->razon_social }}</td><td>{{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y') }}</td><td><span class="commercial-status">{{ $record->estado }}</span></td><td class="commercial-number">{{ $money($record->amount) }}</td><td><a href="{{ route(in_array($detail, ['orders', 'sales']) ? 'showOrdenVenta' : 'showCotizacion', $record->id) }}" aria-label="Abrir {{ $record->numero ?: $record->id }}">Ver detalle →</a></td></tr>
            @empty
                <tr><td colspan="6" class="commercial-table-empty">No hay documentos para estos filtros.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="commercial-pagination">{{ $records->links() }}</div>
    </section>
    <p class="commercial-footnote">Ventas basadas en órdenes aprobadas o completadas y líneas activas de su cotización, con IGV. Actualización automática cada 2 minutos.</p>
</div>

