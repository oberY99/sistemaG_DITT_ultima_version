@component('mail::message')
# ¡Hola {{ $nombre }}!

Se ha registrado una nueva vinculación para el proyecto **{{ $proyecto }}**.

{{ $mensaje }}

Gracias,<br>
{{ config('app.name') }}
@endcomponent
