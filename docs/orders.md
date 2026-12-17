# Órdenes de venta y compras a proveedores

## Alcance

Ventas conserva el listado actual y añade paginación con búsqueda, estado y rango de fechas. Tanto `GET /OrdenVenta` como el endpoint existente `POST /searchOrdenVenta` devuelven la misma tabla y paginación para solicitudes AJAX. Los filtros viajan en cada solicitud y en los enlaces de paginación.

Compras utiliza `OrdenCompraController`, el servicio `PurchaseOrders`, los modelos existentes de proveedores y productos, el diseño `ergo-*`, `x-app-layout`, `x-button-form` y componentes Livewire para listados, formularios y edición. Ver `livewire-modules.md`. `/ProductosComprarProveedores` muestra un componente Livewire con búsqueda, selección entre páginas y actualización cada diez segundos, que se puede pausar con Alpine. La selección pasa al formulario de una nueva compra.

Una línea es elegible cuando está activa, su producto y orden de venta están activos, la cotización está activa en estado **Aprobado**, y la orden de venta tiene número y archivo de OC del cliente. Se comprueba otra vez al guardar. Las líneas con compras históricas asignadas o sin saldo no aparecen.

Registrar la OC del cliente desde la cotización exige número, dirección y archivo PDF/JPG/PNG de hasta 10 MB. La operación aprueba la cotización y crea la orden de venta junto con una demanda por cada línea activa, incluso si un producto se repite. Una segunda solicitud para la misma cotización se rechaza sin duplicar demanda. El archivo se elimina si la transacción falla.

Los pendientes muestran producto, orden de venta, cliente, OC del cliente, proveedor cotizado, costo y moneda cotizados, cantidad solicitada, comprada y pendiente. El proveedor cotizado se registra debajo de la descripción del producto en el editor de cotizaciones. Si falta el dato, se indica explícitamente. Las referencias de venta y OC del cliente también aparecen en el detalle y PDF de la compra.

### Cuentas bancarias y contactos

El registro y edición de proveedores requieren al menos una cuenta con moneda activa, banco, número de cuenta y CCI de 20 dígitos. Se permiten varias cuentas por moneda. Los números se conservan como texto para mantener ceros iniciales. Quitar una cuenta la inactiva; no elimina datos de compras anteriores.

En la nueva OC, cambiar proveedor o moneda actualiza las opciones bancarias en Livewire. El endpoint `/Proveedores/{id}/datos-compra` se conserva para compatibilidad. Solo se muestran sus cuentas activas en esa moneda; se completa banco, cuenta y CCI, y el usuario puede elegir otra cuenta de la lista. Si no tiene cuentas en esa moneda, se informa y no se utiliza una cuenta de otra moneda. El servidor comprueba proveedor y moneda y toma los datos bancarios de la cuenta registrada. La compra conserva su propia copia de esos datos, que también aparece en el PDF.

El contacto permite seleccionar un nombre de `personas` activo y vinculado al proveedor, o escribir un nombre libre. El nombre se guarda en la orden. Al cambiar proveedor se vacían las sugerencias y el contacto anterior. Las respuestas antiguas de solicitudes bancarias no reemplazan una selección más reciente.

## Funcionalidades completadas

- Listado de compras con búsqueda por proveedor, RUC, contacto o número, paginación y filtros por estado, proveedor y fechas.
- Creación con proveedor activo, moneda, contacto, cuenta y observaciones. El nombre y RUC se guardan como una instantánea del proveedor seleccionado; no se confía en nombres enviados por el navegador.
- Catálogo paginado de productos pendientes de cotizaciones aprobadas con OC del cliente. Buscar o cambiar de página conserva la selección y los valores ingresados.
- Cantidades parciales y costos unitarios por compra/proveedor. Los saldos se calculan sin modificar la cantidad solicitada en ventas.
- Subtotal, IGV del 18% y total por línea y por orden, recalculados en el servidor dentro de una transacción.
- Detalle editable, estado, observaciones, historial de cambios y PDF con las mismas líneas e importes.
- Validaciones de pertenencia, líneas repetidas, saldo disponible, cantidades positivas de hasta tres decimales y costos positivos de hasta cinco decimales. La compra tiene su propia moneda y puede agrupar ventas cotizadas en distintas monedas. Los costos se ingresan en la moneda de compra; no se realizan conversiones automáticas. Cambiar la moneda vacía los costos para que se vuelvan a ingresar.
- Bloqueo de las líneas de origen durante creación/edición para serializar asignaciones concurrentes. Antes de guardar se vuelve a comprobar el saldo bajo esos bloqueos.
- Los errores de validación mantienen el formulario abierto y conservan los valores; el botón se deshabilita mientras se guarda.

## Conservación de datos

Las compras antiguas continúan leyendo sus líneas de `orden_venta_productos.orden_compra_id`. No se migran, eliminan ni reasignan esas filas. Las compras nuevas usan `orden_compra_detalles`, que permite dividir una cantidad entre distintas compras y proveedores. Las líneas antiguas ya asignadas no aparecen como pendientes. La cantidad de una línea histórica queda fija; sus costos, observaciones y estado pueden actualizarse.

La migración añade `proveedores_id` y, si falta, `comentario` en `orden_compra`, junto con las tablas `orden_compra_detalles` y `orden_compra_eventos`. No modifica columnas existentes ni datos históricos. Su reversión es deliberadamente no destructiva: `down()` no borra los detalles ni el historial. Una reversión de datos requiere un procedimiento específico.

La migración `2026_12_16_000001_link_purchase_demand_to_quotation_lines` añade `cotizacion_producto_id` e índices. Vincula líneas antiguas únicamente cuando hay una sola línea activa del mismo producto en la cotización de origen. Las coincidencias ambiguas conservan el vínculo vacío; no se modifica ninguna asignación de compra histórica.

## Publicación

Publicar juntos controladores, servicio, requests, modelos, vistas, rutas y JavaScript de esta funcionalidad. Ejecutar la migración específica desde la raíz de Laravel antes de abrir el módulo:

```sh
php artisan migrate --path=database/migrations/2026_12_11_000001_complete_purchase_orders.php --force
php artisan migrate --path=database/migrations/2026_12_16_000001_link_purchase_demand_to_quotation_lines.php --force
php artisan migrate --path=database/migrations/2026_12_16_000002_supplier_bank_accounts.php --force
php artisan route:clear
php artisan view:clear
```

Las migraciones se aplicaron en `technology_gv` local. El respaldo importado carecía de generación automática del ID en `migrations`; se añadió una identidad empezando después del ID máximo, conservando sus registros. No utilizar `migrate:fresh` ni restaurar volcados para instalar esta funcionalidad.

### PostgreSQL: «debe ser dueño de la tabla orden_compra» (42501)

`ALTER TABLE` requiere el rol propietario o un rol de mantenimiento con sus permisos. Los permisos normales de lectura/escritura de la aplicación no bastan. Consultar el propietario en la base de datos de destino:

```sql
SELECT schemaname, tablename, tableowner
FROM pg_tables
WHERE tablename = 'orden_compra';
```

La conexión opcional `pgsql_migrations` apunta a la misma base y esquema que `pgsql`, con credenciales separadas para mantenimiento. También respeta el destino definido mediante `DATABASE_URL`, sin heredar las credenciales de ese URL para migraciones. No cambia la conexión habitual de la aplicación ni el propietario de ninguna tabla.

Publicar juntos `config/database.php`, `app/Support/PostgresMigrationConnection.php` y la migración actualizada. Configurar localmente en el `.env` del servidor las credenciales del propietario autorizado (o proporcionarlas como variables de entorno del proceso de mantenimiento):

```dotenv
DB_MIGRATION_USERNAME=propietario_de_la_tabla
DB_MIGRATION_PASSWORD="clave_del_propietario"
```

Ese rol debe poder modificar `orden_compra`, crear tablas en el esquema configurado y registrar la ejecución en `migrations`. Mantener `DB_USERNAME`, `DB_PASSWORD`, `DB_CONNECTION` y `DB_SCHEMA` con la configuración habitual de la aplicación. Ejecutar:

```sh
php artisan config:clear
php artisan migrate --database=pgsql_migrations --path=database/migrations/2026_12_11_000001_complete_purchase_orders.php --force
php artisan migrate --database=pgsql_migrations --path=database/migrations/2026_12_16_000001_link_purchase_demand_to_quotation_lines.php --force
php artisan migrate --database=pgsql_migrations --path=database/migrations/2026_12_16_000002_supplier_bank_accounts.php --force
php artisan route:clear
php artisan view:clear
```

Al usar esta conexión, la migración también concede al usuario habitual de `pgsql` lectura, inserción y actualización de los detalles de compra; lectura e inserción de los eventos; y uso/lectura de sus secuencias. Estos permisos se limitan a los objetos nuevos del módulo. No se conceden privilegios de propietario ni de superusuario a la aplicación. Tras finalizar, retirar las credenciales de mantenimiento y volver a generar la caché de configuración si el despliegue la utiliza.

Referencia: [PostgreSQL: ALTER TABLE](https://www.postgresql.org/docs/current/sql-altertable.html).

## Verificación

```sh
php vendor/bin/phpunit tests/Feature/OrdersTest.php
node --test tests/module-listings.test.cjs tests/purchase-order-math.test.cjs
node tests/orders-browser.cjs
```

Las pruebas PHP usan una base SQLite temporal y aplican la migración sobre datos históricos de ejemplo. Cubren compras parciales a dos proveedores, saldos, validación, rollback de operaciones inválidas, actualización, pertenencia de líneas, compatibilidad histórica, listados filtrados, vistas y PDF. La prueba de navegador usa el formulario Blade y JavaScript reales con respuestas HTTP controladas; la persistencia se comprueba por separado en las pruebas HTTP de Laravel. Necesita Chrome/Edge local o `ORDERS_TEST_BROWSER` apuntando a un ejecutable Chromium.

Se verificó localmente la pantalla de pendientes, la selección en el formulario, la creación en PostgreSQL y la generación del PDF dentro de una transacción revertida al terminar. Antes de publicar, verificar en la base PostgreSQL de destino dos sesiones intentando reservar el mismo saldo. Las pruebas SQLite no reproducen el bloqueo de filas de PostgreSQL.
