# Módulos Livewire y Alpine

Las rutas existentes se conservan. Sus vistas de página montan componentes Livewire; búsqueda, paginación, formularios, validación y guardado no usan los scripts jQuery de cada módulo. Alpine controla ventanas, pestañas y visibilidad.

| Módulo | Componente |
| --- | --- |
| Inicio | `Inicio` |
| Marcas, unidades, productos, clientes, proveedores y contactos | `Catalogos/*`, base `Catalogo`, definiciones en `Support/Catalogs` |
| Listados de cotizaciones, oportunidades, ventas y compras | `Comercial/*`, base `Listado` |
| Cotización | `Cotizaciones/Editor` |
| Oportunidad | `Oportunidades/Editor` |
| Orden de venta | `Ventas/Detalle` |
| Productos por comprar | `Compras/Pendientes` |
| Alta y edición de orden de compra | `Compras/Editor` |
| Usuarios | `Usuarios/UsuariosComponent`, que ya existía |

## Operaciones y datos

Los catálogos incluyen búsqueda al escribir, paginación, alta, consulta y edición. La eliminación desactiva mediante `state=0`, conservando referencias e historial. Clientes y proveedores se filtran por tipo de empresa en el servidor. Proveedores reutiliza `Suppliers` y `SupplierRequest` para validar y guardar cuentas bancarias.

Los listados comerciales incluyen estado y fechas. Las cotizaciones se copian con sus líneas activas, precios y proveedor cotizado. No se permite desactivar una cotización u oportunidad con ventas activas.

`Quotations` guarda oportunidades y cotizaciones dentro de transacciones, bloqueando su secuencia. Editar una oportunidad actualiza el registro existente. Los contactos se limitan a la empresa elegida.

El editor de cotizaciones utiliza `ProductSelect`, conserva la carga de 100 productos y calcula precio, margen e importe sin recargar. El usuario guarda cada línea. La OC del cliente usa `WithFileUploads` y las mismas validaciones y transacción de `OrdenVentaController`. La escritura admite archivos HTTP y temporales de Livewire. Los PDF y el envío de correo mantienen los endpoints y formato existentes; las pruebas no envían correos reales.

El editor de compras reutiliza `PurchaseOrders` y `PurchaseOrderRequest::rulesFor()`. Conserva compras parciales, bloqueos de saldo, moneda propia de compra, cuentas filtradas por moneda y contacto libre o registrado. Al entrar desde los productos seleccionados, oculta los pendientes. Guardar lleva al detalle, con PDF y regreso al listado de pendientes.

`AuthenticatedComponent` exige sesión en cada ciclo Livewire. Los IDs de los editores no pueden modificarse mediante actualizaciones de propiedades. Las mutaciones de líneas comprueban su pertenencia al documento.

## Compatibilidad

Los endpoints POST anteriores siguen disponibles. `layouts/app` deja de cargar sus scripts de módulo en las páginas migradas. Los estilos compartidos están en `public/app/css/reactive.css` y `orders.css`.

La migración de interfaz no requiere cambios de esquema adicionales. En otra instalación deben aplicarse primero las migraciones de compras y cuentas descritas en `orders.md`.

## Verificación

```powershell
php artisan view:cache
php artisan test --filter='OrdersTest|ReactiveModulesTest|ModuleListingsTest|ProductSelectTest|QuotationPreviewTest|PostgresMigrationConnectionTest'
node tests/orders-browser.cjs
```

El navegador usa Chrome/Edge, solicitudes Livewire reales y una base SQLite temporal generada por `ReactiveModulesTest::test_browser_fixture`. No utiliza la base de desarrollo. El servidor de prueba exige `APP_ENV=testing` y `REACTIVE_BROWSER_DB` y se inicia únicamente en localhost. La preparación se omite intencionalmente en la suite normal.

Se verificaron también las 16 páginas principales con PostgreSQL local. La suite SQLite no reproduce los bloqueos concurrentes de PostgreSQL.
