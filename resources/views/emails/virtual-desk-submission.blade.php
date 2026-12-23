<h1>Expediente recibido</h1>

<p>Hola {{ $deskRequest->full_name }}, recibimos tu solicitud de mesa de partes.</p>

<p><strong>Código de expediente:</strong> {{ $deskRequest->code }}</p>
<p><strong>Asunto:</strong> {{ $deskRequest->subject }}</p>
<p><strong>Estado:</strong> {{ $deskRequest->status->label() }}</p>

<p>
    Consulta el estado ingresando tu código y correo electrónico en
    <a href="{{ route('public.virtual-desk.track') }}">seguimiento de expedientes</a>.
</p>
