<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;


$namespace = 'App\\Http\\Controllers\\';
// $locale = App::currentLocale();
// dd($locale);
// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('setlocale/{locale}', function ($locale) {
    if (in_array($locale, \Config::get('app.locales'))) {
            Session::put('locale', $locale);
            App::setLocale($locale);
    }
    return redirect()->back();
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::put('/session', $namespace.'SessionController@put');

Route::middleware(['auth:sanctum', 'verified'])->group(function () use($namespace) {
    //Route::get('/', $namespace.'DashboardController@index')->name('dashboard');
    Route::get('/', $namespace.'DashboardController@index')->name('dashboard');

    //MONEDA
    Route::post('/listMoneda', $namespace.'MonedasController@list')->name('listmoneda');

    //MARCA
    Route::get('/Marcas', $namespace.'MarcasController@index')->name('marcas');
    Route::post('/storeMarca', $namespace.'MarcasController@store')->name('storemarca');
    Route::post('/showMarca', $namespace.'MarcasController@show')->name('showmarca');
    Route::post('/updateMarca', $namespace.'MarcasController@update')->name('updatemarca');
    Route::post('/deleteMarca', $namespace.'MarcasController@delete')->name('deletemarca');

    //UNIDAD MEDIDA
    Route::get('/UnidadesMedidas', $namespace.'UnidadesMedidasController@index')->name('unidadesmedidas');
    Route::post('/storeUnidadMedida', $namespace.'UnidadesMedidasController@store')->name('storeunidadmedida');
    Route::post('/showUnidadMedida', $namespace.'UnidadesMedidasController@show')->name('showunidadmedida');
    Route::post('/updateUnidadMedida', $namespace.'UnidadesMedidasController@update')->name('updateunidadmedida');
    Route::post('/deleteUnidadMedida', $namespace.'UnidadesMedidasController@delete')->name('deleteunidadmedida');

    //PRODUCTO
    Route::get('/Productos', $namespace.'ProductosController@index')->name('productos');
    Route::post('/storeProducto', $namespace.'ProductosController@store')->name('storeproducto');
    Route::post('/showProducto', $namespace.'ProductosController@show')->name('showproducto');
    Route::post('/searchProducto', $namespace.'ProductosController@search')->name('searchproducto');
    Route::post('/updateProducto', $namespace.'ProductosController@update')->name('updateproducto');
    Route::post('/deleteProducto', $namespace.'ProductosController@delete')->name('deleteproducto');

    //CLIENTES
    Route::get('/Clientes', $namespace.'ClientesController@index')->name('clientes');
    Route::post('/storeCliente', $namespace.'ClientesController@store')->name('storecliente');
    Route::post('/searchCliente', $namespace.'ClientesController@search')->name('searchcliente');
    Route::post('/showCliente', $namespace.'ClientesController@show')->name('showcliente');
    Route::post('/updateCliente', $namespace.'ClientesController@update')->name('updatecliente');
    Route::post('/deleteCliente', $namespace.'ClientesController@delete')->name('deletecliente');
    Route::post('/listCliente', $namespace.'ClientesController@list')->name('listcliente');

    //PROVEEDORES
    Route::get('/Proveedores/{id}/datos-compra', $namespace.'ProveedoresController@purchaseData')->name('proveedores.purchase-data');
    Route::get('/Proveedores', $namespace.'ProveedoresController@index')->name('proveedores');
    Route::post('/storeProveedor', $namespace.'ProveedoresController@store')->name('storeproveedor');
    Route::post('/showProveedor', $namespace.'ProveedoresController@show')->name('showproveedor');
    Route::post('/searchProveedor', $namespace.'ProveedoresController@search')->name('searchproveedor');
    Route::post('/updateProveedor', $namespace.'ProveedoresController@update')->name('updateproveedor');
    Route::post('/deleteProveedor', $namespace.'ProveedoresController@delete')->name('deleteproveedor');

    //PERSONAS
    Route::get('/Personas', $namespace.'PersonasController@index')->name('personas');
    Route::post('/storePersona', $namespace.'PersonasController@store')->name('storepersona');
    Route::post('/showPersona', $namespace.'PersonasController@show')->name('showpersona');
    Route::post('/updatePersona', $namespace.'PersonasController@update')->name('updatepersona');
    Route::post('/deletePersona', $namespace.'PersonasController@delete')->name('deletepersona');
    Route::post('/listPersona', $namespace.'PersonasController@list')->name('listpersona');

    //OPORTUNIDADES
    Route::get('/Oportunidades', $namespace.'OportunidadesController@index')->name('oportunidades');
    Route::post('/storeOportunidad', $namespace.'OportunidadesController@store')->name('storeoportunidad');
    Route::match(['GET', 'POST'],'/searchOportunidad', $namespace.'OportunidadesController@search')->name('searchoportunidad');
    Route::post('/updateOportunidad', $namespace.'OportunidadesController@update')->name('updateoportunidad');
    Route::post('/deleteOportunidad', $namespace.'OportunidadesController@delete')->name('deleteoportunidad');
    Route::get('/detalleOportunidad/{id}', $namespace.'OportunidadesController@show')->name('showoportunidad');

    //COTIZACIONES
    Route::get('/Cotizaciones/copiar/{sourceId}', function ($sourceId) {
        app(\App\Services\QuotationCopies::class)->source((int) $sourceId);
        return view('cotizaciones.copy', compact('sourceId'));
    })->whereNumber('sourceId')->name('cotizaciones.copy');
    Route::match(['GET', 'POST'],'/Cotizaciones', $namespace.'CotizacionesController@index')->name('cotizaciones');
    Route::get('/detalleCotizacion/{id}', $namespace.'CotizacionesController@show')->name('showCotizacion');
    Route::post('/storeCotizacion', $namespace.'CotizacionesController@store')->name('storecotizacion');
    Route::match(['GET', 'POST'],'/searchCotizacion', $namespace.'CotizacionesController@search')->name('searchcotizacion');
    Route::post('/copyCotizacion', $namespace.'CotizacionesController@copy')->name('copycotizacion');
    Route::post('/updateCotizacion', $namespace.'CotizacionesController@update')->name('updatecotizacion');
    Route::post('/deleteCotizacion', $namespace.'CotizacionesController@delete')->name('deletecotizacion');
    Route::post('/sendCotizacion', $namespace.'CotizacionesController@send')->name('sendcotizacion');

    //COTIZACIONPRODUCTO
    Route::post('/storeCotizacionProducto', $namespace.'CotizacionesProductosController@store')->name('storecotizacionproducto');
    Route::match(['GET', 'POST'],'/vistaPreviaCotizacion/{oportunidad_id}/{cotizacion_id}', $namespace.'CotizacionesProductosController@preview')->name('previewcotizacion');
    Route::post('/showCotizacionProducto', $namespace.'CotizacionesProductosController@show')->name('showcotizacionesproductos');
    //Route::post('/editCotizacionProducto', $namespace.'CotizacionesProductosController@edit')->name('editcotizacionesproductos');
    Route::post('/deleteCotizacionProducto', $namespace.'CotizacionesProductosController@delete')->name('deletecotizacionesproductos');
    Route::post('/updateCotizacionProducto', $namespace.'CotizacionesProductosController@update')->name('updatecotizacionesproductos');
    Route::post('/comentCotizacionProducto', $namespace.'CotizacionesProductosController@coment')->name('comentcotizacionesproductos');

    //ORDENVENTA
    Route::get('/OrdenVenta', $namespace.'OrdenVentaController@index')->name('ordenventa');
    // Route::match(['GET', 'POST'],'/OrdenVenta', $namespace.'OrdenVentaController@index')->name('ordenventa');
    Route::post('/formOrdenVenta', $namespace.'OrdenVentaController@form')->name('formordenventa');
    Route::post('/searchOrdenVenta', $namespace.'OrdenVentaController@search')->name('searchordenventa');
    Route::post('/storeOrdenVenta', $namespace.'OrdenVentaController@store')->name('storeordenventa');
    Route::post('/updateOrdenVenta', $namespace.'OrdenVentaController@update')->name('updateordenventa');
    Route::post('/getOrdenProductos', $namespace.'OrdenCompraController@selected')->name('listproductosordenventa');
    Route::post('/storeOrdenCompra', $namespace.'OrdenCompraController@store')->name('storeordencompra');
    Route::get('/detalleOrdenVenta/{id}', $namespace.'OrdenVentaController@show')->name('showOrdenVenta');
    Route::get('/vistaPreviaOrdenVenta/{id}', $namespace.'OrdenVentaController@preview')->name('previewordenventa');
    
    
    Route::get('/ProductosComprarProveedores', $namespace.'OrdenVentaController@listProductosComprar')->name('productoscomprarproveedores');
    
    
    //ORDENCOMPRA
    Route::get('/OrdenCompra', $namespace.'OrdenCompraController@index')->name('ordencompra');
    Route::get('/OrdenCompra/nueva', $namespace.'OrdenCompraController@create')->name('ordencompra.create');
    Route::get('/OrdenCompra/pendientes', $namespace.'OrdenCompraController@pendingProducts')->name('ordencompra.pending');
    Route::post('/OrdenCompra/{id}', $namespace.'OrdenCompraController@updateOrder')->name('ordencompra.update');
    Route::get('/detalleOrdenCompra/{id}', $namespace.'OrdenCompraController@show')->name('showOrdenCompra');
    Route::post('/updateOrdenCompraProducto', $namespace.'OrdenCompraController@update')->name('updatecotizacionesproductos');
    Route::get('/vistaPreviaOrdenCompra/{orden_compra_id}', $namespace.'OrdenCompraController@preview')->name('previewordencompra');

    //USUARIOS
    Route::get('/usuarios', $namespace.'UsuariosController@index')->name('usuarios');

});
