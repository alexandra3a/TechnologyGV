<?php

namespace App\Http\Livewire\Usuarios;

use App\Models\TipoUsuario;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class UsuariosComponent extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 24],
    ];

    public $search = '';
    public $perPage = 24;
    public $active = null;
    public $view = 'usuarios-crear';
    public $verformulario = false;

    public $user_id;
    public $name = '';
    public $email = '';
    public $tipos_usuarios_id = '';
    public $state = 1;
    public $password = '';
    public $password_confirmation = '';
    public $tiposUsuarios = [];

    public function mount()
    {
        $this->tiposUsuarios = TipoUsuario::where('state', 1)->orderBy('tipo')->get();
    }

    public function render()
    {
        $users = User::with('TipoUsuario')->orderBy('name', 'ASC');

        if ($this->active !== null && $this->active !== '') {
            $users->where('state', (int) $this->active);
        }

        if (trim($this->search) !== '') {
            $term = trim($this->search);
            $users->where(function ($query) use ($term) {
                $query->where('name', 'LIKE', "%{$term}%")
                    ->orWhere('email', 'LIKE', "%{$term}%")
                    ->orWhereHas('TipoUsuario', function ($typeQuery) use ($term) {
                        $typeQuery->where('tipo', 'LIKE', "%{$term}%");
                    });
            });
        }

        return view('livewire.usuarios.usuarios-component', [
            'users' => $users->paginate((int) $this->perPage),
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingActive()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->search = '';
        $this->perPage = 24;
        $this->active = null;
        $this->resetPage();
    }

    public function create()
    {
        $this->resetValidation();
        $this->resetForm();
        $this->view = 'usuarios-crear';
        $this->verformulario = true;
    }

    public function cancelar()
    {
        $this->resetValidation();
        $this->resetForm();
        $this->view = 'usuarios-crear';
        $this->verformulario = false;
    }

    public function toggleEstado()
    {
        $this->state = $this->state ? 0 : 1;
    }

    public function store()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'tipos_usuarios_id' => ['required', 'exists:tipos_usuarios,id'],
            'state' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.unique' => 'El correo ya existe.',
            'tipos_usuarios_id.required' => 'Debe seleccionar un tipo de usuario.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->tipos_usuarios_id = (int) $validated['tipos_usuarios_id'];
        $user->state = (int) $validated['state'];

        if (Auth::check()) {
            $user->created_by = Auth::id();
            $user->updated_by = Auth::id();
        }

        $user->save();

        $this->cancelar();
        $this->dispatchBrowserEvent('successUpdated', ['mensaje' => 'Usuario creado correctamente.']);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $this->resetValidation();
        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->tipos_usuarios_id = $user->tipos_usuarios_id;
        $this->state = (int) $user->state;
        $this->password = '';
        $this->password_confirmation = '';

        $this->view = 'usuarios-editar';
        $this->verformulario = true;
    }

    public function update()
    {
        $user = User::findOrFail($this->user_id);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'tipos_usuarios_id' => ['required', 'exists:tipos_usuarios,id'],
            'state' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.unique' => 'El correo ya existe.',
            'tipos_usuarios_id.required' => 'Debe seleccionar un tipo de usuario.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->tipos_usuarios_id = (int) $validated['tipos_usuarios_id'];
        $user->state = (int) $validated['state'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if (Auth::check()) {
            $user->updated_by = Auth::id();
        }

        $user->save();

        $this->cancelar();
        $this->dispatchBrowserEvent('successUpdated', ['mensaje' => 'Usuario actualizado correctamente.']);
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $newPassword = Str::random(10);

        $user->password = Hash::make($newPassword);

        if (Auth::check()) {
            $user->updated_by = Auth::id();
        }

        $user->save();

        $this->dispatchBrowserEvent('warningUpdated', [
            'mensaje' => 'Contrasena restablecida. Nueva contrasena temporal: ' . $newPassword,
        ]);
    }

    private function resetForm()
    {
        $this->user_id = null;
        $this->name = '';
        $this->email = '';
        $this->tipos_usuarios_id = '';
        $this->state = 1;
        $this->password = '';
        $this->password_confirmation = '';
    }
}
