<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnviarCotizacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mensaje;
    public $asunto;
    public $titulo;
    public $archivo;

    public function __construct($mensaje,$asunto,$titulo,$archivo)
    {
        $this->mensaje  = $mensaje;
        $this->asunto   = $asunto;
        $this->titulo   = $titulo;
        $this->archivo  = $archivo;
        
    }

    public function build()
    {
        $mensaje        = $this->mensaje;
        $asunto         = $this->asunto;
        $titulo         = $this->titulo;
        $archivo        = $this->archivo;

        $MailSalidaTotal=$this->subject($asunto)
        ->withSwiftMessage(function($mensaje) { $mensaje->setPriority(1); })
        ->view('email.Cotizacion', compact('asunto', 'mensaje','titulo'));
        $MailSalidaTotal= $MailSalidaTotal
            ->attachData($archivo->output(), $asunto.'.pdf', ['mime' => 'application/pdf',]);

        return $MailSalidaTotal;
    }
}
