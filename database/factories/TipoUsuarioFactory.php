<?php

namespace Database\Factories;

use App\Models\TipoUsuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class TipoUsuarioFactory extends Factory
{
    protected $model = TipoUsuario::class;

    public function definition()
    {
        return [
            'tipo' => $this->faker->unique()->jobTitle(),
            'state' => true,
        ];
    }
}
