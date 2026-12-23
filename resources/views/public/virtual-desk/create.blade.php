@extends('layouts.public')

@section('title', 'Mesa de partes virtual | I.E.P. JESAL')
@section('meta_description', 'Presenta documentos a la I.E.P. JESAL y consulta el estado de tu expediente virtual.')

@section('content')
    <section class="bg-jesal-950 text-white">
        <div class="mx-auto max-w-5xl px-5 py-12 sm:py-16">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-300">Entorno virtual</p>
            <h1 class="mt-3 text-3xl font-black sm:text-5xl">Mesa de partes virtual</h1>
            <p class="mt-4 max-w-3xl text-blue-100/80">Envía tu documento a la institución. Al finalizar recibirás un código para consultar el estado de tu expediente.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-5xl gap-8 px-5 py-10 lg:grid-cols-[minmax(0,1fr)_18rem] lg:py-14">
        <div class="rounded-3xl border border-border bg-surface p-6 shadow-sm sm:p-8">
            <h2 class="text-2xl font-bold text-jesal-950">Presentar un documento</h2>
            <p class="mt-2 text-sm text-text-secondary">Completa tus datos y adjunta un archivo PDF de hasta 5 MB.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Revisa los datos del formulario:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="mt-7 space-y-5" method="POST" action="{{ route('public.virtual-desk.store') }}" enctype="multipart/form-data">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="full_name">Nombres y apellidos</label>
                    <input class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="full_name" name="full_name" value="{{ old('full_name') }}" autocomplete="name" required>
                    @error('full_name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold" for="email">Correo electrónico</label>
                        <input class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold" for="phone">Teléfono (opcional)</label>
                        <input class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel">
                        @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="subject">Asunto</label>
                    <input class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="subject" name="subject" value="{{ old('subject') }}" maxlength="191" required>
                    @error('subject') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="description">Descripción de la solicitud</label>
                    <textarea class="w-full rounded-xl border border-border bg-white px-4 py-3 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" id="description" name="description" rows="5" maxlength="5000" required>{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="document">Documento PDF</label>
                    <input class="block w-full rounded-xl border border-border bg-white file:mr-4 file:rounded-lg file:border-0 file:bg-soft-blue file:px-4 file:py-2 file:font-semibold file:text-jesal-950" id="document" name="document" type="file" accept="application/pdf,.pdf" required>
                    @error('document') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="flex items-start gap-3 text-sm leading-6 text-text-secondary">
                        <input class="mt-1 rounded border-border text-secondary focus:ring-secondary" name="privacy" type="checkbox" value="1" @checked(old('privacy')) required>
                        <span>Autorizo el tratamiento de mis datos personales para la recepción y atención de este expediente.</span>
                    </label>
                    @error('privacy') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <button class="w-full rounded-xl bg-accent px-6 py-3.5 font-bold text-jesal-950 transition hover:brightness-95 sm:w-auto" type="submit">Enviar documento</button>
            </form>
        </div>

        <aside class="h-fit rounded-3xl bg-soft-blue p-6">
            <h2 class="text-lg font-bold text-jesal-950">¿Ya tienes un expediente?</h2>
            <p class="mt-2 text-sm leading-6 text-text-secondary">Consulta su estado con el código recibido y el mismo correo electrónico que usaste al presentar el documento.</p>
            <a class="mt-5 inline-flex rounded-xl bg-secondary px-5 py-3 font-semibold text-white transition hover:bg-primary-hover" href="{{ route('public.virtual-desk.track') }}">Consultar expediente</a>
        </aside>
    </section>
@endsection
