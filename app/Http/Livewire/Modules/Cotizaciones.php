<?php

namespace App\Http\Livewire\Modules;

class Cotizaciones extends Module
{
    protected $module = 'Cotizaciones';
    protected $folder = 'cotizaciones';
    protected $controller = 'Cotizaciones';
    public $quotationId;

    public function mount($mode = 'index', $recordId = null)
    {
        parent::mount($mode, $recordId);
        $this->quotationId = request('cotizacion_id');
    }

    protected function moduleRequest(string $path, string $method, array $data): \Illuminate\Http\Request
    {
        if ($this->mode === 'detail' && $this->quotationId) $data['cotizacion_id'] = $this->quotationId;
        return parent::moduleRequest($path, $method, $data);
    }
}
