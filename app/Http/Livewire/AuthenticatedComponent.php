<?php

namespace App\Http\Livewire;

use Livewire\Component;

abstract class AuthenticatedComponent extends Component
{
    public function booted(): void
    {
        abort_unless(auth()->check(), 403);
    }
}
