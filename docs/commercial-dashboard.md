# Panel comercial

La ruta principal `/` carga `CommercialDashboard`, un componente Livewire 2. No requiere migraciones ni recompilar CSS. Se conserva el layout del sistema y se carga `public/app/css/dashboard.css` únicamente en el inicio.

## Reglas de cálculo

- Se muestran documentos de oportunidades activas cuyo `ejecutiva_ventas_id` corresponde al usuario autenticado. La cartera se deriva de esas oportunidades porque no existe una asignación independiente de clientes.
- Cada moneda se consulta por separado. No se realiza conversión de divisas.
- Las ventas usan la fecha de creación de órdenes activas aprobadas, confirmadas, completadas o finalizadas. Se excluyen cotizaciones anuladas/canceladas. El importe incluye IGV y proviene de las líneas activas de la cotización, sin duplicar el importe por cada producto de la orden.
- Los importes reflejan las líneas actuales; el sistema todavía no conserva una instantánea independiente del precio de venta confirmado.
- La conversión cuenta cotizaciones emitidas en el periodo que tienen al menos una orden aprobada, aunque esa orden sea posterior al periodo. Cada cotización cuenta una sola vez.
- El comparativo usa el periodo inmediatamente anterior con igual número de días. Si su venta es cero, no se presenta una variación porcentual.
- El seguimiento incluye pendientes de cualquier fecha para no ocultar propuestas antiguas al cambiar el periodo. La prioridad se calcula desde la creación, no desde el último contacto. Los pendientes del periodo excluyen estados aprobados, rechazados, anulados, cancelados o vencidos, y cotizaciones con una orden activa.
- La gráfica presenta los días que tienen ventas. La versión inicial no calcula vencimiento por validez ni registra contactos, facturación o cobranzas.
- Los indicadores consultan agregados SQL y el detalle se pagina en grupos de ocho documentos. Livewire actualiza el panel cada dos minutos y al cambiar filtros; el botón Actualizar permite refrescarlo manualmente.

## Configuración

Editar `config/commercial.php` para establecer umbrales y metas. Las metas se indexan por usuario, mes y moneda:

```php
'targets' => [
    7 => [ // ID del ejecutivo
        '2026-12' => [
            1 => 50000, // ID de moneda => meta mensual
        ],
    ],
],
'follow_up_days' => 3,
'priority_days' => 5,
```

Los IDs y montos del ejemplo son ilustrativos. La configuración entregada no contiene metas inventadas. Mantener `priority_days` mayor o igual que `follow_up_days`. Cuando el rango abarca varios meses, no se presenta una meta mensual. Para rangos parciales de un mes, se compara lo vendido en ese rango contra la meta del mes completo.

Si el entorno utiliza configuración cacheada, ejecutar `php artisan config:cache` después de configurar las metas o `php artisan config:clear` durante desarrollo. No existe aún una pantalla administrativa para editarlas.

## Verificación

```text
php vendor/bin/phpunit tests/Feature/CommercialDashboardTest.php
node tests/dashboard-browser.cjs
```

El navegador usa SQLite aislado en el directorio temporal y no conecta a los datos operativos. Requiere Chrome o Edge instalado; se puede indicar su ruta mediante `ORDERS_TEST_BROWSER`. Las capturas de datos ficticios se guardan en `storage/app/dashboard-preview/`.
