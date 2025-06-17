<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VinculacionRegistrada extends Mailable
{
    use Queueable, SerializesModels;

    public $nombre;
    public $proyecto;
    public $mensaje;

    /**
     * Create a new message instance.
     */
    public function __construct($nombre, $proyecto, $mensaje)
    {
        $this->nombre = $nombre;
        $this->proyecto = $proyecto;
        $this->mensaje = $mensaje;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->markdown('emails.vinculacion.registrada')
            ->subject('Nueva vinculación registrada')
            ->with([
                'nombre' => $this->nombre,
                'proyecto' => $this->proyecto,
                'mensaje' => $this->mensaje,
            ]);
    }
}
