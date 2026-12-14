# Órdenes de venta y compras a proveedores

## Alcance

Ventas conserva el listado actual y añade paginación con búsqueda, estado y rango de fechas. Tanto `GET /OrdenVenta` como el endpoint existente `POST /searchOrdenVenta` devuelven la misma tabla y paginación para solicitudes AJAX. Los filtros viajan en cada solicitud y en los enlaces de paginación.

Compras utiliza `OrdenCompraController`, el servicio `PurchaseOrders`, los modelos existentes de proveedores y productos, el diseño `ergo-*`, `x-app-layout`, `x-button-form` y el selector Select2 ya instalado. La pantalla existente de productos pendientes redirige al formulario de compras; la creación ya no reside en el controlador de ventas.

## Funcionalidades completadas

- Listado de compras con búsqueda por proveedor, RUC, contacto o número, paginación y filtros por estado, proveedor y fechas.
- Creación con proveedor activo, moneda, contacto, cuenta y observaciones. El nombre y RUC se guardan como una instantánea del proveedor seleccionado; no se confía en nombres enviados por el navegador.
- Catálogo paginado de productos pendientes de órdenes de venta activas. Buscar o cambiar de página conserva la selección y los valores ingresados.
- Cantidades parciales y costos unitarios por compra/proveedor. Los saldos se calculan sin modificar la cantidad solicitada en ventas.
- Subtotal, IGV del 18% y total por línea y por orden, recalculados en el servidor dentro de una transacción.
- Detalle editable, estado, observaciones, historial de cambios y PDF con las mismas líneas e importes.
- Validaciones de pertenencia, productos repetidos, saldo disponible, cantidades positivas de hasta tres decimales, costos positivos de hasta cinco decimales y moneda consistente. No se hacen conversiones de moneda implícitas.
- Bloqueo de las líneas de origen durante creación/edición para serializar asignaciones concurrentes. Antes de guardar se vuelve a comprobar el saldo bajo esos bloqueos.
- Los errores de validación mantienen el formulario abierto y conservan los valores; el botón se deshabilita mientras se guarda.

## Conservación de datos

Las compras antiguas continúan leyendo sus líneas de `orden_venta_productos.orden_compra_id`. No se migran, eliminan ni reasignan esas filas. Las compras nuevas usan `orden_compra_detalles`, que permite dividir una cantidad entre distintas compras y proveedores. Las líneas antiguas ya asignadas no aparecen como pendientes. La cantidad de una línea histórica queda fija; sus costos, observaciones y estado pueden actualizarse.

La migración añade `proveedores_id` y, si falta, `comentario` en `orden_compra`, junto con las tablas `orden_compra_detalles` y `orden_compra_eventos`. No modifica columnas existentes ni datos históricos. Su reversión es deliberadamente no destructiva: `down()` no borra los detalles ni el historial. Una reversión de datos requiere un procedimiento específico.

## Publicación

Publicar juntos controladores, servicio, requests, modelos, vistas, rutas y JavaScript de esta funcionalidad. Ejecutar la migración específica desde la raíz de Laravel antes de abrir el módulo:

```sh
php artisan migrate --path=database/migrations/2026_12_11_000001_complete_purchase_orders.php --force
php artisan route:clear
php artisan view:clear
```

La migración no se ha ejecutado en la base de datos real desde este entorno. No utilizar `migrate:fresh` ni restaurar volcados para instalar esta funcionalidad.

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

Antes de publicar, verificar en la base PostgreSQL de destino dos sesiones intentando reservar el mismo saldo. Las pruebas SQLite no reproducen el bloqueo de filas de PostgreSQL. La integración con sus datos reales también depende de disponer de las credenciales correctas de conexión.
