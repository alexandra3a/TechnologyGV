<table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                            <thead class="thead-ergo" style="height: 50px">
                                <tr class="tr-ergo">
                                    <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                    <th class="px-3 py-3 text-center" style="width: 24%">Empresa</th>
                                    <th class="px-3 py-3 text-center" style="width: 24%">Descripcion</th>
                                    <th class="px-3 py-3 text-center" style="width: 18%">Fecha</th>
                                    <th class="px-3 py-3 text-center" style="width: 14%">Estado</th>
                                    <th class="px-3 py-3 text-center" style="width: 12%">Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id="listaOportunidades">
                                @php
                                    $i = $oportunidades->firstItem() - 1;
                                @endphp
                                @forelse ($oportunidades as $o)
                                    @php
                                        $i++;
                                    @endphp
                                    <tr class="ergo-border-top-width tr-ergo" id="oportunidad-{{ $o->id }}">
                                        <td class="ergo-table-cell text-center">{{ $i }}</td>
                                        <td class="ergo-table-cell"><p class="font-semibold text-slate-800">{{ $o->Clientes->razon_social ?? 'Sin empresa' }}</p></td>
                                        <td class="ergo-table-cell">{{ $o->descripcion }}</td>
                                        <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $o->created_at }}</td>
                                        <td class="ergo-table-cell text-center">
                                            <span class="ergo-status-pill">
                                                @isset($o->Estados)
                                                    <i class="fa fa-circle" style="color:{{ $o->Estados->color }} !important"></i>
                                                    {{ $o->Estados->estado }}
                                                @else
                                                    Sin estado
                                                @endisset
                                            </span>
                                        </td>
                                        <td class="ergo-table-cell text-center">
                                            <div class="ergo-action-group">
                                                <a class="ergo-icon-btn" href="{{ url('detalleOportunidad', array($o->id)) }}">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarOportunidad({{ $o->id }});" type="button">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="ergo-empty-state">No hay oportunidades registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
