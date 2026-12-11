<table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
    <thead class="thead-ergo" style="height: 50px">
        <tr class="tr-ergo">
            <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
            <th class="px-3 py-3 text-center" style="width: 28%">Razón Social</th>
            <th class="px-3 py-3 text-center" style="width: 14%">RUC</th>
            <th class="px-3 py-3 text-center" style="width: 25%">Dirección/th>
            <th class="px-3 py-3 text-center" style="width: 10%">Teléfono</th>
            <th class="px-3 py-3 text-center" style="width: 15%">Opciones</th>
        </tr>
    </thead>
    <tbody class="tbody-ergo" id="listaClientes">
        @php
            use Carbon\Carbon;
            $i = $clientes->firstItem();
        @endphp
        @isset($clientes)
            @forelse ($clientes as $c)
                
                <tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="cliente-{{ $c->id }}">
                    <td class="ergo-table-cell">
                        {{ $i }}
                    </td>
                    <td class="ergo-table-cell">
                        <p class="font-semibold text-slate-800">{{ $c->razon_social }}</p>
                    </td>
                    <td class="ergo-table-cell">
                        <p class="text-slate-700">{{ $c->ruc_dni }}</p>
                    </td>
                    <td class="ergo-table-cell">
                        <p class="text-slate-700">{{ $c->direccion }}</p>
                    </td>
                    <td class="ergo-table-cell text-center">
                        <p class="text-slate-700">{{ $c->telefono }}</p>
                    </td>
                    <td class="ergo-table-cell text-center">
                        <div class="ergo-action-group">
                            <button class="ergo-icon-btn" onclick="mostrarCliente({{ $c->id }});" title="Ver cliente" type="button"><i class="fi fi-rr-eye"></i></button>
                            <button class="ergo-icon-btn" onclick="actualizarCliente({{ $c->id }});" title="Editar cliente" type="button"><i class="fi fi-rr-pencil"></i></button>
                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCliente({{ $c->id }});" title="Eliminar cliente" type="button"><i class="fi fi-rr-trash"></i></button>
                            <button class="ergo-icon-btn" onclick="mostrarContactos({{ $c->id }})" title="Ver contactos" type="button"><i class="fi fi-rr-users"></i></button>
                            <button class="ergo-icon-btn" onclick="nuevaPersona({{ $c->id }})" title="Nuevo contacto" type="button"><i class="fi fi-rr-user-add"></i></button>
                        </div>
                    </td>
                </tr>
                @php
                    $i++;
                @endphp
            @empty
                <tr>
                    <td colspan="7" class="ergo-empty-state">
                        No se encontraron cotizaciones con los filtros actuales.
                    </td>
                </tr>
            @endforelse
        @endisset
    </tbody>
</table>