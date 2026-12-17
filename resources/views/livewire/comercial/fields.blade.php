<div class="grid gap-4 md:grid-cols-2">
    <label>Descripción<input class="ergo-field-input w-full" wire:model.defer="form.descripcion"></label>
    @foreach($options as $field => [$label, $values])<label>{{ $label }}<select class="ergo-field-input w-full" wire:model="form.{{ $field }}"><option value="">Selecciona...</option>@foreach($values as $value => $text)<option value="{{ $value }}">{{ $text }}</option>@endforeach</select></label>@endforeach
</div>
