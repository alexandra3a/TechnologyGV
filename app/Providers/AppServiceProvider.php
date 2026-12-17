<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::share('appUrl', config('app.url'));
        foreach (['Marcas', 'UnidadesMedidas', 'Productos', 'Clientes', 'Proveedores', 'Oportunidades', 'Cotizaciones', 'OrdenVenta', 'OrdenCompra'] as $module) {
            \Livewire\Livewire::component('modules.'.strtolower($module), 'App\\Http\\Livewire\\Modules\\'.$module);
        }
        
        /*$this->app->bind('', function(){
        	return base_path().'/../public_html/TechnologyGV/';
         });*/
    }
}
