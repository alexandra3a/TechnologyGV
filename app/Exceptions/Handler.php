<?php

namespace App\Exceptions;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (QueryException $e, $request) {
            if ($request->isMethod('post') && $request->is('login')) {
                $message = strtolower($e->getMessage());
                $userMessage = __('Ocurrio un error al conectar con la base de datos. Intente nuevamente.');

                if (str_contains($message, 'could not find driver')) {
                    $userMessage = __('No se encontro el driver de base de datos en el servidor.');
                }

                return back()
                    ->withInput($request->only('email', 'remember'))
                    ->with('toast_error', $userMessage);
            }
        });
    }
}
