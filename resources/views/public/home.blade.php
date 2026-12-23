@extends('layouts.public')

@section('title', 'I.E.P. JESAL | Educación con valores en Curahuasi')
@section('meta_description', 'I.E.P. Jesús el Salvador: Inicial, Primaria y Secundaria en Curahuasi. Formación integral, acompañamiento personalizado y educación de calidad.')
@section('og_title', 'I.E.P. JESAL | Jesús el Salvador')
@section('og_description', 'Formación en valores, acompañamiento personalizado y educación de calidad en Curahuasi.')

@section('content')
    <section class="relative isolate overflow-hidden bg-jesal-950 text-white">
        <div class="absolute -right-32 -top-32 -z-10 size-[30rem] rounded-full bg-jesal-800/40 blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 pb-20 pt-14 sm:pt-20 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:pb-24 lg:pt-24">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-amber-300">
                    <span class="size-2 rounded-full bg-amber-400"></span>
                    Inicial · Primaria · Secundaria
                </p>
                <h1 class="mt-7 text-4xl font-black leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Crecemos con valores.<br>
                    <span class="text-amber-300">Aprendemos para la vida.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-blue-100/85 sm:text-lg sm:leading-8">
                    En I.E.P. Jesús el Salvador acompañamos cada etapa con formación integral, atención cercana y una educación de calidad con exigencia.
                </p>
                <p class="mt-3 text-sm font-medium text-white/65">Respaldada por la Academia Pre Ingenieros Curahuasi</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a class="inline-flex min-h-13 items-center justify-center gap-2 rounded-full bg-amber-400 px-7 py-3.5 font-extrabold text-white shadow-lg shadow-jesal-950/20 transition hover:-translate-y-0.5 hover:bg-primary-hover" href="{{ route('public.pages.show', ['slug' => 'admision-2027-i']) }}">
                        Conoce Admisión 2027-I
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="inline-flex min-h-13 items-center justify-center rounded-full border border-white/25 px-7 py-3.5 font-bold text-white transition hover:bg-white/10" href="https://wa.me/51992123985?text=Hola%2C%20quisiera%20informes%20de%20I.E.P.%20JESAL.">
                        Solicitar informes
                    </a>
                </div>
                <div class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-white/15 pt-6 text-sm text-white/70">
                    <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-amber-400"></span>Formación en valores</span>
                    <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-amber-400"></span>Acompañamiento cercano</span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl" data-hero-carousel role="region" aria-roledescription="carrusel" aria-label="Imagen institucional y logros estudiantiles">
                <div class="absolute -left-5 top-8 h-32 w-32 rounded-[2rem] border border-amber-300/40 sm:-left-8"></div>
                <div class="grid">
                    <article class="relative col-start-1 row-start-1" data-carousel-slide aria-hidden="false">
                        <img
                            class="relative aspect-[4/3] w-full rounded-[2rem] object-cover shadow-2xl shadow-black/30"
                            src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1400&q=85"
                            alt="Estudiantes aprendiendo juntos en el aula"
                            fetchpriority="high"
                        >
                        <div class="absolute -bottom-6 left-4 right-4 rounded-2xl border border-white/70 bg-white p-4 text-jesal-950 shadow-xl sm:left-auto sm:right-6 sm:max-w-xs sm:p-5">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-copper">Una comunidad que acompaña</p>
                            <p class="mt-2 text-lg font-extrabold leading-snug">Cada estudiante importa. Cada paso cuenta.</p>
                        </div>
                        <div class="absolute -right-2 -top-5 hidden rounded-2xl bg-amber-400 px-4 py-3 text-white shadow-lg sm:block">
                            <p class="text-[10px] font-extrabold uppercase tracking-widest">Informes abiertos</p>
                            <p class="mt-0.5 text-sm font-black">Admisión 2027-I</p>
                        </div>
                    </article>

                    @foreach ($studentAchievements as $studentAchievement)
                        <article class="relative col-start-1 row-start-1" data-carousel-slide aria-hidden="true" hidden>
                            <div class="relative aspect-[4/3] overflow-hidden rounded-[2rem] bg-jesal-900 shadow-2xl shadow-black/30">
                                <img
                                    class="absolute inset-0 size-full object-cover"
                                    src="{{ $studentAchievement->photo_path ? asset('storage/' . $studentAchievement->photo_path) : ($studentAchievement->photo_url ?: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=85') }}"
                                    alt="{{ $studentAchievement->photo_alt ?: 'Fotografía de ' . $studentAchievement->student_name }}"
                                    loading="lazy"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-jesal-950 via-jesal-950/65 to-jesal-950/5"></div>
                                <div class="absolute inset-x-5 top-5 flex items-start justify-between gap-3 sm:inset-x-7 sm:top-7">
                                    <span class="rounded-full border border-white/25 bg-jesal-950/50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.16em] text-white backdrop-blur">
                                        {{ $studentAchievement->cohort_year }}
                                    </span>
                                    @if ($studentAchievement->is_demo)
                                        <span class="rounded-full bg-amber-400 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.12em] text-jesal-950 shadow-lg">
                                            Ejemplo de diseño
                                        </span>
                                    @endif
                                </div>
                                <div class="absolute inset-x-5 bottom-5 sm:inset-x-7 sm:bottom-7">
                                    <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-300 sm:text-sm">Orgullo JESALIANO</p>
                                    <h2 class="mt-2 text-2xl font-black leading-tight text-white sm:text-3xl">
                                        {{ $studentAchievement->student_name }}
                                    </h2>
                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-extrabold text-jesal-950">
                                            {{ $studentAchievement->achievementLabel() }}
                                        </span>
                                        @if ($studentAchievement->score)
                                            <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-bold text-white backdrop-blur">
                                                Puntaje: {{ $studentAchievement->score }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-3 text-sm font-bold text-white sm:text-base">{{ $studentAchievement->career }}</p>
                                    <p class="mt-1 text-xs leading-5 text-blue-100 sm:text-sm">{{ $studentAchievement->university }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($studentAchievements->isNotEmpty())
                    <div class="mt-24 flex items-center justify-between gap-4" data-carousel-controls hidden>
                        <button
                            class="grid size-10 shrink-0 place-items-center rounded-full border border-white/25 text-lg font-bold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
                            type="button"
                            aria-label="Mostrar diapositiva anterior"
                            data-carousel-previous
                        >←</button>
                        <div class="flex items-center justify-center gap-2" role="group" aria-label="Seleccionar diapositiva">
                            <button
                                class="h-2 w-2 rounded-full bg-white/50 transition-all data-[active=true]:w-7 data-[active=true]:bg-amber-400 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-amber-300"
                                type="button"
                                aria-label="Mostrar imagen institucional"
                                aria-pressed="true"
                                data-carousel-indicator="0"
                                data-active="true"
                            ></button>
                            @foreach ($studentAchievements as $index => $studentAchievement)
                                <button
                                    class="h-2 w-2 rounded-full bg-white/50 transition-all data-[active=true]:w-7 data-[active=true]:bg-amber-400 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-amber-300"
                                    type="button"
                                    aria-label="Mostrar logro de {{ $studentAchievement->student_name }}"
                                    aria-pressed="false"
                                    data-carousel-indicator="{{ $index + 1 }}"
                                    data-active="false"
                                ></button>
                            @endforeach
                        </div>
                        <button
                            class="grid size-10 shrink-0 place-items-center rounded-full border border-white/25 text-lg font-bold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
                            type="button"
                            aria-label="Mostrar diapositiva siguiente"
                            data-carousel-next
                        >→</button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section id="nosotros" class="scroll-mt-24 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-5">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-copper">Nuestra propuesta educativa</p>
                <h2 class="mt-4 text-3xl font-black tracking-tight text-jesal-950 sm:text-4xl">Una educación que forma personas</h2>
                <p class="mt-4 text-base leading-7 text-slate-600">Aprender, convivir y descubrir el propio potencial en un entorno cercano y exigente.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid size-12 place-items-center rounded-2xl bg-amber-100 text-xl font-black text-copper">01</span>
                    <h3 class="mt-6 text-xl font-extrabold text-jesal-950">Formación en valores e integral</h3>
                    <p class="mt-3 leading-7 text-slate-600">Promovemos el respeto, la responsabilidad y el desarrollo de cada estudiante.</p>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid size-12 place-items-center rounded-2xl bg-soft-blue text-xl font-black text-blue-medium">02</span>
                    <h3 class="mt-6 text-xl font-extrabold text-jesal-950">Acompañamiento personalizado</h3>
                    <p class="mt-3 leading-7 text-slate-600">Seguimos de cerca el proceso de aprendizaje y crecimiento de cada alumno.</p>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid size-12 place-items-center rounded-2xl bg-soft-blue text-xl font-black text-copper">03</span>
                    <h3 class="mt-6 text-xl font-extrabold text-jesal-950">Calidad con exigencia</h3>
                    <p class="mt-3 leading-7 text-slate-600">Impulsamos hábitos de estudio, curiosidad y perseverancia para aprender mejor.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="niveles" class="scroll-mt-24 bg-slate-50 py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-copper">Aprendizaje en cada etapa</p>
                <h2 class="mt-4 max-w-lg text-3xl font-black tracking-tight text-jesal-950 sm:text-4xl">Un camino para descubrir y avanzar</h2>
                <p class="mt-5 max-w-xl leading-7 text-slate-600">Acompañamos a nuestros estudiantes desde sus primeros aprendizajes hasta la preparación para los desafíos que siguen.</p>
                <a class="mt-7 inline-flex items-center gap-2 font-bold text-jesal-800 transition hover:text-primary-hover" href="{{ route('public.pages.show', ['slug' => 'programa-de-estudios']) }}">
                    Explorar el programa de estudios <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <article class="group overflow-hidden rounded-3xl bg-white shadow-sm">
                    <img class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105" src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=700&q=80" alt="Aprendizaje y descubrimiento en los primeros años" loading="lazy">
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-copper">Primeros pasos</p>
                        <h3 class="mt-2 text-lg font-extrabold text-jesal-950">Inicial</h3>
                    </div>
                </article>
                <article class="group overflow-hidden rounded-3xl bg-white shadow-sm sm:translate-y-8">
                    <img class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105" src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=700&q=80" alt="Estudiantes trabajando en equipo" loading="lazy">
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-jesal-800">Aprender haciendo</p>
                        <h3 class="mt-2 text-lg font-extrabold text-jesal-950">Primaria</h3>
                    </div>
                </article>
                <article class="group overflow-hidden rounded-3xl bg-white shadow-sm">
                    <img class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105" src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80" alt="Estudiantes aprendiendo en un aula de secundaria" loading="lazy">
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-copper">Nuevos desafíos</p>
                        <h3 class="mt-2 text-lg font-extrabold text-jesal-950">Secundaria</h3>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="vida-escolar" class="scroll-mt-24 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-5">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-copper">Vida escolar</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight text-jesal-950 sm:text-4xl">Noticias, actividades y logros</h2>
                    <p class="mt-4 leading-7 text-slate-600">Conoce las novedades de nuestra comunidad educativa.</p>
                </div>
                <a class="font-bold text-jesal-800 hover:text-jesal-950" href="{{ route('public.pages.show', ['slug' => 'logros-estudiantes']) }}">Ver logros estudiantiles →</a>
            </div>

            @if ($announcements->isNotEmpty())
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <a class="block overflow-hidden" href="{{ route('public.announcements.show', ['slug' => $announcement->slug]) }}">
                                <img
                                    class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105"
                                    src="{{ $announcement->cover_image ? asset('storage/' . $announcement->cover_image) : 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=900&q=80' }}"
                                    alt="{{ $announcement->title }}"
                                    loading="lazy"
                                >
                            </a>
                            <div class="p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-copper">{{ \App\Models\Announcement::CATEGORIES[$announcement->category] ?? $announcement->category }}</span>
                                    @if ($announcement->published_at)
                                        <time class="text-xs text-slate-500" datetime="{{ $announcement->published_at->toAtomString() }}">{{ $announcement->published_at->format('d/m/Y') }}</time>
                                    @endif
                                </div>
                                <h3 class="mt-4 text-xl font-extrabold leading-snug text-jesal-950">
                                    <a class="hover:text-primary-hover" href="{{ route('public.announcements.show', ['slug' => $announcement->slug]) }}">{{ $announcement->title }}</a>
                                </h3>
                                @if ($announcement->excerpt)
                                    <p class="mt-3 line-clamp-3 leading-6 text-slate-600">{{ $announcement->excerpt }}</p>
                                @endif
                                <a class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-jesal-800" href="{{ route('public.announcements.show', ['slug' => $announcement->slug]) }}">Leer más <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center">
                    <p class="text-lg font-bold text-jesal-950">Pronto compartiremos novedades de nuestra comunidad.</p>
                    <p class="mt-2 text-sm text-slate-600">Mientras tanto, conoce nuestra propuesta educativa y el proceso de admisión.</p>
                    <a class="mt-5 inline-flex rounded-full bg-jesal-950 px-5 py-3 text-sm font-bold text-white hover:bg-primary-hover" href="{{ route('public.pages.show', ['slug' => 'admision-2027-i']) }}">Información de admisión</a>
                </div>
            @endif
        </div>
    </section>

    <section id="admision" class="scroll-mt-24 bg-soft-blue">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 py-14 sm:py-16 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-copper">Da el siguiente paso</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-jesal-950 sm:text-4xl">Admisión 2027-I</h2>
                <p class="mt-3 leading-7 text-jesal-950/75">Consulta los requisitos y recibe orientación personalizada para tu familia.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a class="inline-flex items-center justify-center rounded-full bg-jesal-950 px-7 py-3.5 font-extrabold text-white transition hover:bg-primary-hover" href="{{ route('public.pages.show', ['slug' => 'admision-2027-i']) }}">Ver información</a>
                <a class="inline-flex items-center justify-center rounded-full border border-jesal-950/25 px-7 py-3.5 font-extrabold text-jesal-950 transition hover:bg-white/30" href="https://wa.me/51992123985?text=Hola%2C%20quisiera%20informes%20sobre%20la%20Admisi%C3%B3n%202027-I.">Consultar por WhatsApp</a>
            </div>
        </div>
    </section>

    <section id="entorno" class="scroll-mt-24 bg-jesal-950 py-20 text-white sm:py-24">
        <div class="mx-auto max-w-7xl px-5">
            <div class="max-w-2xl">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-amber-300">Servicios para la comunidad</p>
                <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">Tu entorno virtual JESAL</h2>
                <p class="mt-4 leading-7 text-blue-100/75">Accede a los recursos digitales y canales de atención de la institución.</p>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-2">
                <a class="group flex flex-col gap-5 rounded-3xl border border-white/15 bg-white/5 p-7 transition hover:border-amber-300/60 hover:bg-white/10 sm:flex-row sm:items-center" href="{{ route('public.pages.show', ['slug' => 'mesa-de-partes-virtual']) }}">
                    <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-amber-400 text-2xl text-white">✉</span>
                    <span class="flex-1">
                        <span class="block text-xl font-extrabold">Mesa de partes virtual</span>
                        <span class="mt-2 block text-sm leading-6 text-blue-100/70">Canal institucional para presentar documentos y realizar consultas.</span>
                    </span>
                    <span class="font-bold text-amber-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
                <a class="group flex flex-col gap-5 rounded-3xl border border-white/15 bg-white/5 p-7 transition hover:border-amber-300/60 hover:bg-white/10 sm:flex-row sm:items-center" href="{{ route('public.pages.show', ['slug' => 'biblioteca-virtual']) }}">
                    <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-blue-200 text-2xl text-jesal-950">▤</span>
                    <span class="flex-1">
                        <span class="block text-xl font-extrabold">Biblioteca virtual</span>
                        <span class="mt-2 block text-sm leading-6 text-blue-100/70">Materiales de consulta para acompañar el aprendizaje desde casa.</span>
                    </span>
                    <span class="font-bold text-amber-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section id="contacto" class="scroll-mt-24 bg-slate-50 py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 md:grid-cols-[1fr_auto] md:items-center">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-copper">Estamos en Curahuasi</p>
                <h2 class="mt-3 text-2xl font-black text-jesal-950 sm:text-3xl">Conversemos sobre el futuro de tu hijo o hija.</h2>
                <p class="mt-3 leading-7 text-slate-600">Jr. Amancaes Mz. J Lote #4, detrás del Mercado John F. Kennedy.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a class="rounded-full bg-jesal-950 px-6 py-3.5 text-center font-bold text-white transition hover:bg-primary-hover" href="tel:+51992123985">Llamar: 992 123 985</a>
                <a class="rounded-full border border-jesal-950/20 px-6 py-3.5 text-center font-bold text-jesal-950 transition hover:bg-white" href="tel:+51906928177">Llamar: 906 928 177</a>
            </div>
        </div>
    </section>
@endsection
