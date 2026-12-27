@extends('layouts.public')

@php
    $description = $announcement->meta_description ?: ($announcement->excerpt ?: 'Novedades de la comunidad educativa de I.E.P. JESAL.');
    $image = $announcement->cover_image
        ? asset('storage/' . $announcement->cover_image)
        : 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1200&q=85';
    $galleryImages = collect($announcement->images ?? [])
        ->filter()
        ->reject(fn (string $galleryImage): bool => $galleryImage === $announcement->cover_image)
        ->map(fn (string $galleryImage): string => asset('storage/' . $galleryImage))
        ->values();
    $carouselImages = collect([$image])->concat($galleryImages)->values();
@endphp

@section('title', ($announcement->meta_title ?: $announcement->title) . ' | I.E.P. JESAL')
@section('meta_description', $description)
@section('og_title', $announcement->meta_title ?: $announcement->title)
@section('og_description', $description)
@section('og_image', $image)

@section('content')
    <article>
        <header class="bg-jesal-950 text-white">
            <div class="mx-auto max-w-5xl px-5 py-14 sm:py-20">
                <a class="text-sm font-semibold text-blue-100/70 hover:text-white" href="{{ route('home') }}#vida-escolar">← Volver a novedades</a>
                <p class="mt-8 text-xs font-bold uppercase tracking-[0.2em] text-amber-300">{{ \App\Models\Announcement::CATEGORIES[$announcement->category] ?? $announcement->category }}</p>
                <h1 class="mt-4 max-w-4xl text-4xl font-black tracking-tight sm:text-5xl">{{ $announcement->title }}</h1>
                @if ($announcement->published_at)
                    <time class="mt-5 block text-sm text-blue-100/70" datetime="{{ $announcement->published_at->toAtomString() }}">{{ $announcement->published_at->format('d/m/Y') }}</time>
                @endif
            </div>
        </header>
        <div class="mx-auto max-w-4xl px-5 py-12 sm:py-16">
            @if ($announcement->excerpt)
                <p class="mb-7 text-xl font-semibold leading-8 text-jesal-950">{{ $announcement->excerpt }}</p>
            @endif
            @if ($carouselImages->count() > 1)
                <div
                    class="mb-10"
                    data-gallery-carousel
                    role="region"
                    aria-roledescription="carrusel"
                    aria-label="Galería de imágenes"
                >
                    <div class="relative overflow-hidden rounded-3xl bg-slate-100">
                        @foreach ($carouselImages as $carouselIndex => $carouselImage)
                            <figure
                                class="aspect-[16/9]"
                                data-gallery-slide
                                aria-hidden="{{ $carouselIndex === 0 ? 'false' : 'true' }}"
                                @if ($carouselIndex > 0) hidden @endif
                            >
                                <button
                                    class="size-full cursor-zoom-in"
                                    type="button"
                                    data-gallery-open="{{ $carouselIndex }}"
                                    aria-label="Ampliar imagen {{ $carouselIndex + 1 }} de {{ $carouselImages->count() }}"
                                >
                                    <img
                                        class="size-full object-contain"
                                        src="{{ $carouselImage }}"
                                        alt="{{ $announcement->title }} - imagen {{ $carouselIndex + 1 }}"
                                        @if ($carouselIndex === 0) fetchpriority="high" @else loading="lazy" @endif
                                    >
                                </button>
                            </figure>
                        @endforeach

                        <button
                            class="absolute left-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-jesal-950/75 text-xl text-white shadow-lg backdrop-blur transition hover:bg-jesal-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
                            type="button"
                            data-gallery-previous
                            aria-label="Imagen anterior"
                        >←</button>
                        <button
                            class="absolute right-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-jesal-950/75 text-xl text-white shadow-lg backdrop-blur transition hover:bg-jesal-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300"
                            type="button"
                            data-gallery-next
                            aria-label="Imagen siguiente"
                        >→</button>
                        <span class="absolute bottom-3 right-3 rounded-full bg-jesal-950/75 px-3 py-1.5 text-xs font-bold text-white backdrop-blur" data-gallery-counter>
                            1 / {{ $carouselImages->count() }}
                        </span>
                    </div>

                    <div class="mt-3 grid grid-cols-4 gap-2 sm:grid-cols-6" role="group" aria-label="Seleccionar imagen">
                        @foreach ($carouselImages as $carouselIndex => $carouselImage)
                            <button
                                class="aspect-[4/3] overflow-hidden rounded-xl border-2 border-transparent bg-slate-100 transition hover:border-amber-400 data-[active=true]:border-amber-400"
                                type="button"
                                data-gallery-thumbnail="{{ $carouselIndex }}"
                                data-active="{{ $carouselIndex === 0 ? 'true' : 'false' }}"
                                aria-label="Ver imagen {{ $carouselIndex + 1 }} de {{ $carouselImages->count() }}"
                                aria-pressed="{{ $carouselIndex === 0 ? 'true' : 'false' }}"
                            >
                                <img class="size-full object-cover" src="{{ $carouselImage }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>
            @else
                <button class="mb-10 block size-full cursor-zoom-in" type="button" data-gallery-open="0" aria-label="Ampliar imagen">
                    <img class="aspect-[16/9] w-full rounded-3xl object-cover" src="{{ $image }}" alt="{{ $announcement->title }}">
                </button>
            @endif
            <p class="whitespace-pre-line text-lg leading-8 text-slate-700">{{ $announcement->body }}</p>
            <x-public.content-blocks :blocks="$announcement->content_blocks ?? []" />
        </div>
    </article>

    <dialog class="m-auto max-h-[calc(100vh-2rem)] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl bg-transparent p-0 backdrop:bg-jesal-950/90" data-gallery-dialog>
        <button
            class="absolute right-4 top-4 z-10 grid size-11 place-items-center rounded-full bg-jesal-950/80 text-xl text-white shadow-lg backdrop-blur"
            type="button"
            data-gallery-close
            aria-label="Cerrar imagen ampliada"
        >×</button>
        <img class="max-h-[calc(100vh-2rem)] max-w-[calc(100vw-2rem)] object-contain" src="" alt="" data-gallery-dialog-image>
    </dialog>
@endsection
