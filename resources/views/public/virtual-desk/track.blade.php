@extends('layouts.public')

@section('title', 'Consulta de expediente | I.E.P. JESAL')
@section('meta_description', 'Consulta el estado de un expediente presentado en la mesa de partes virtual de I.E.P. JESAL.')

@section('content')
    <section class="bg-jesal-950 text-white">
        <div class="mx-auto max-w-5xl px-5 py-12 sm:py-16">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-300">Entorno virtual</p>
            <h1 class="mt-3 text-3xl font-black sm:text-5xl">Consulta de expediente</h1>
            <p class="mt-4 max-w-3xl text-blue-100/80">Ingresa el código de expediente y el correo electrónico registrado al presentar tu solicitud.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-5xl gap-8 px-5 py-10 lg:grid-cols-[minmax(0,1fr)_18rem] lg:py-14">
        <div class="space-y-6">
            @if (session('submittedTicketCode'))
                <div class="rounded-2xl border border-green-200 bg-green-50 p-5 text-green-950" role="status">
                    <h2 class="font-bold">Tu expediente fue recibido</h2>
                    <p class="mt-1">Guarda este código para consultar el estado:</p>
                    <p class="mt-2 break-all text-xl font-black">{{ session('submittedTicketCode') }}</p>
                    @if (session('mailDeliveryFailed'))
                        <p class="mt-3 text-sm">No se pudo enviar el correo de confirmación. Guarda el código mostrado para futuras consultas.</p>
                    @else
                        <p class="mt-3 text-sm">También enviamos una constancia al correo que registraste.</p>
                    @endif
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if ($deskRequest)
                <article class="rounded-3xl border border-border bg-surface p-6 shadow-sm sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-text-secondary">Expediente</p>
                            <h2 class="mt-1 text-2xl font-black text-jesal-950">{{ $deskRequest->code }}</h2>
                        </div>
                        <span class="rounded-full bg-soft-blue px-4 py-2 text-sm font-bold text-jesal-950">{{ $deskRequest->status->label() }}</span>
                    </div>
                    <dl class="mt-6 grid gap-4 border-t border-border pt-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm text-text-secondary">Asunto</dt>
                            <dd class="mt-1 font-semibold">{{ $deskRequest->subject }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-text-secondary">Fecha de recepción</dt>
                            <dd class="mt-1 font-semibold">{{ $deskRequest->received_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>

                    @if ($deskRequest->activities->isNotEmpty())
                        <div class="mt-8 border-t border-border pt-6">
                            <h3 class="font-bold text-jesal-950">Historial de atención</h3>
                            <ol class="mt-4 space-y-4">
                                @foreach ($deskRequest->activities as $activity)
                                    <li class="flex gap-3 text-sm">
                                        <span class="mt-1.5 size-2 shrink-0 rounded-full bg-secondary"></span>
                                        <div>
                                            <p class="font-semibold">{{ $activity->to_status?->label() ?? 'Actualización del expediente' }}</p>
                                            <time class="text-text-secondary" datetime="{{ $activity->created_at->toAtomString() }}">{{ $activity->created_at->format('d/m/Y H:i') }}</time>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </article>
            @endif

            <form class="rounded-3xl border border-border bg-surface p-6 shadow-sm sm:p-8" method="POST" action="{{ route('public.virtual-desk.lookup') }}">
                @csrf
                <h2 class="text-xl font-bold text-jesal-950">Buscar expediente</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold" for="code">Código de expediente</label>
                        <input class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="code" name="code" value="{{ old('code', session('submittedTicketCode')) }}" autocomplete="off" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold" for="email">Correo electrónico</label>
                        <input class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                    </div>
                </div>
                <button class="mt-5 rounded-xl bg-secondary px-5 py-3 font-semibold text-white transition hover:bg-primary-hover" type="submit">Consultar estado</button>
            </form>
        </div>

        <aside class="h-fit rounded-3xl bg-soft-blue p-6">
            <h2 class="text-lg font-bold text-jesal-950">¿Aún no tienes expediente?</h2>
            <p class="mt-2 text-sm leading-6 text-text-secondary">Presenta tu solicitud y adjunta el documento en formato PDF.</p>
            <a class="mt-5 inline-flex rounded-xl bg-secondary px-5 py-3 font-semibold text-white transition hover:bg-primary-hover" href="{{ route('public.virtual-desk.create') }}">Presentar documento</a>
        </aside>
    </section>
@endsection
