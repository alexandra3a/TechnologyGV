<div class="ergo-page-shell reactive-page" x-data="{ tab: 'registro' }"><div class="ergo-page-content">
    <div class="ergo-toolbar"><h1 class="ergo-page-title">Oportunidad {{ $opportunity->numero ?: $opportunity->id }}</h1><a href="{{ route('oportunidades') }}" class="ergo-btn-secondary">Volver al listado</a></div>
    @if($message)<p role="status">{{ $message }}</p>@endif
    <div class="ergo-toolbar-actions mt-5"><button type="button" @click="tab = 'registro'" class="ergo-btn-secondary">Registro</button><button type="button" @click="tab = 'cotizaciones'" class="ergo-btn-secondary">Cotizaciones</button></div>
    <form x-show="tab === 'registro'" wire:submit.prevent="save" class="ergo-panel-card mt-5">@include('livewire.comercial.fields')<button type="submit" wire:loading.attr="disabled" class="ergo-btn-primary mt-4">Guardar oportunidad</button></form>
    <section x-show="tab === 'cotizaciones'" x-cloak class="ergo-panel-card mt-5"><button type="button" wire:click="createQuotation" class="ergo-btn-primary" wire:loading.attr="disabled">Nueva cotización</button>@foreach($quotes as $quote)<p class="mt-3"><a href="{{ route('showCotizacion', ['id' => $opportunityId, 'cotizacion_id' => $quote->id]) }}">{{ $quote->numero ?: $quote->id }} · {{ $quote->descripcion }}</a></p>@endforeach</section>
    @if($errors->any())<div class="text-red-700" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
</div></div>
