<div class="ergo-page-shell" x-data="{ formulario: @entangle('showForm') }">
    <div class="ergo-page-content">
        <div class="ergo-toolbar"><h1 class="ergo-page-title">{{ $definition['title'] }}</h1><button type="button" wire:click="create" class="ergo-btn-primary">Nuevo registro</button></div>
        @if($message)<p class="mt-4" role="status">{{ $message }}</p>@endif
        <input type="search" wire:model.debounce.350ms="search" class="ergo-field-input w-full mt-5" placeholder="Buscar..." aria-label="Buscar {{ $definition['title'] }}">
        <span wire:loading role="status">Actualizando...</span>
        <div class="ergo-table-card mt-5"><div class="ergo-table-scroll"><table class="w-full ergo-table-modern">
            <thead class="thead-ergo"><tr><th class="ergo-table-cell">N.º</th>@foreach(array_slice($definition['fields'], 0, 4, true) as $field => $info)<th class="ergo-table-cell">{{ $info[0] }}</th>@endforeach<th class="ergo-table-cell">Acciones</th></tr></thead>
            <tbody>@forelse($records as $record)<tr wire:key="registro-{{ $record->id }}"><td class="ergo-table-cell">{{ $record->id }}</td>
                @foreach(array_slice($definition['fields'], 0, 4, true) as $field => $info)<td class="ergo-table-cell">{{ isset($info[2]) ? ($options[$info[2]][$record->$field] ?? 'Sin asignar') : $record->$field }}</td>@endforeach
                <td class="ergo-table-cell"><div class="ergo-action-group"><button type="button" class="ergo-icon-btn" wire:click="edit({{ $record->id }}, true)" aria-label="Ver registro">Ver</button><button type="button" class="ergo-icon-btn" wire:click="edit({{ $record->id }})" aria-label="Editar registro">Editar</button><button type="button" class="ergo-icon-btn ergo-icon-btn-danger" wire:click="confirmDelete({{ $record->id }})">Eliminar</button></div></td></tr>
            @empty<tr><td colspan="6" class="ergo-empty-state">No se encontraron registros.</td></tr>@endforelse</tbody>
        </table></div><div class="p-4">{{ $records->links() }}</div></div>
        @if($confirmId)<div class="ergo-panel-card mt-4" role="alertdialog" aria-label="Confirmar eliminación"><p>¿Deseas desactivar este registro?</p><button type="button" wire:click="delete" class="ergo-btn-primary">Confirmar</button><button type="button" wire:click="$set('confirmId', null)" class="ergo-btn-secondary">Cancelar</button></div>@endif
        <div x-show="formulario" x-cloak class="reactive-modal" @keydown.escape.window="formulario = false">
            <section class="reactive-modal-content" role="dialog" aria-modal="true" aria-label="Formulario de {{ $definition['title'] }}">
                <form wire:submit.prevent="save"><h2 class="ergo-panel-title">{{ $readOnly ? 'Consultar' : ($editingId ? 'Editar' : 'Nuevo registro') }}</h2>
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach($definition['fields'] as $field => $info)<div><label class="ergo-field-label" for="catalogo-{{ $field }}">{{ $info[0] }}</label>
                            @if(isset($info[2]))<select id="catalogo-{{ $field }}" class="ergo-field-input w-full" wire:model.defer="form.{{ $field }}" @disabled($readOnly)><option value="">Selecciona...</option>@foreach($options[$info[2]] as $id => $label)<option value="{{ $id }}">{{ $label }}</option>@endforeach</select>
                            @else<input id="catalogo-{{ $field }}" class="ergo-field-input w-full" wire:model.defer="form.{{ $field }}" @readonly($readOnly)>@endif
                            @error('form.'.$field)<p role="alert" class="text-red-700">{{ $message }}</p>@enderror</div>@endforeach
                    </div>
                    @if(isset($form['cuentas']))<h3 class="ergo-panel-title mt-6">Cuentas bancarias</h3>
                        @foreach($form['cuentas'] as $index => $account)<div class="ergo-panel-card mt-3" wire:key="cuenta-{{ $index }}"><div class="grid gap-3 md:grid-cols-2">
                            <label>Moneda<select class="ergo-field-input w-full" wire:model.defer="form.cuentas.{{ $index }}.moneda_id" @disabled($readOnly)><option value="">Selecciona...</option>@foreach($options['monedas'] as $id => $label)<option value="{{ $id }}">{{ $label }}</option>@endforeach</select></label>
                            @foreach(['banco' => 'Banco', 'numero_cuenta' => 'Número de cuenta', 'cci' => 'CCI (20 dígitos)'] as $field => $label)<label>{{ $label }}<input class="ergo-field-input w-full" wire:model.defer="form.cuentas.{{ $index }}.{{ $field }}" @readonly($readOnly)></label>@endforeach
                        </div>@unless($readOnly)<button type="button" wire:click="removeAccount({{ $index }})" class="ergo-btn-secondary mt-3">Quitar cuenta</button>@endunless</div>@endforeach
                        @error('form.cuentas')<p class="text-red-700">{{ $message }}</p>@enderror
                        @unless($readOnly)<button type="button" wire:click="addAccount" class="ergo-btn-secondary mt-3">Añadir cuenta</button>@endunless
                    @endif
                    @if($errors->any())<div role="alert" class="text-red-700 mt-3">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
                    <div class="ergo-toolbar-actions mt-6">@unless($readOnly)<button class="ergo-btn-primary" type="submit" wire:loading.attr="disabled">Guardar</button>@endunless<button type="button" class="ergo-btn-secondary" @click="formulario = false">Cerrar</button></div>
                </form>
            </section>
        </div>
    </div>
</div>
