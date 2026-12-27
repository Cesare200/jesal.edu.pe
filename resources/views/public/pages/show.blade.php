@extends('layouts.public')

@php
    $title = $page?->title ?? $fallbackTitle;
    $description = $page?->meta_description ?: ($page?->excerpt ?: 'Conoce más sobre I.E.P. Jesús el Salvador, en Curahuasi.');
@endphp

@section('title', ($page?->meta_title ?: $title) . ' | I.E.P. JESAL')
@section('meta_description', $description)
@section('og_title', $page?->meta_title ?: $title)
@section('og_description', $description)
@section('og_image', $page?->attachment ? asset('storage/' . $page->attachment) : 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=85')

@section('content')
    <section class="bg-jesal-950 text-white">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:py-20">
            <a class="text-sm font-semibold text-blue-100/70 hover:text-white" href="{{ route('home') }}">Inicio</a>
            <p class="mt-8 text-xs font-bold uppercase tracking-[0.2em] text-amber-300">I.E.P. JESAL · Jesús el Salvador</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-black tracking-tight sm:text-5xl">{{ $title }}</h1>
            @if ($page?->excerpt)
                <p class="mt-5 max-w-2xl text-lg leading-8 text-blue-100/80">{{ $page->excerpt }}</p>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-5 py-14 sm:py-20">
        @if ($isPlaceholder)
            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 sm:p-8">
                <p class="text-lg font-bold text-jesal-950">Estamos preparando esta información.</p>
                <p class="mt-3 leading-7 text-slate-700">Para consultas inmediatas, comunícate con nuestra institución al 992 123 985 o al 906 928 177.</p>
                <a class="mt-5 inline-flex rounded-full bg-jesal-950 px-5 py-3 font-bold text-white hover:bg-primary-hover" href="https://wa.me/51992123985?text=Hola%2C%20quisiera%20informaci%C3%B3n%20de%20I.E.P.%20JESAL.">Solicitar informes</a>
            </div>
        @else
            <p class="whitespace-pre-line text-lg leading-8 text-slate-700">{{ $page->body }}</p>
            <x-public.content-blocks :blocks="$page->content_blocks ?? []" />
            @if ($page->attachment)
                <a class="mt-8 inline-flex rounded-full bg-jesal-950 px-5 py-3 font-bold text-white hover:bg-primary-hover" href="{{ asset('storage/' . $page->attachment) }}" target="_blank" rel="noopener noreferrer">Abrir archivo adjunto</a>
            @endif
        @endif
    </section>

    @if ($isAnnouncementListing)
        <section class="bg-slate-50 py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-5">
                @if ($announcements->isNotEmpty())
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($announcements as $announcement)
                            @php
                                $image = $announcement->cover_image
                                    ? asset('storage/' . $announcement->cover_image)
                                    : 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=900&q=80';
                            @endphp
                            <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                                <a class="block overflow-hidden" href="{{ route('public.announcements.show', ['slug' => $announcement->slug]) }}">
                                    <img class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $image }}" alt="{{ $announcement->title }}" loading="lazy">
                                </a>
                                <div class="p-6">
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-copper">{{ \App\Models\Announcement::CATEGORIES[$announcement->category] ?? $announcement->category }}</span>
                                    <h2 class="mt-4 text-xl font-extrabold leading-snug text-jesal-950">
                                        <a class="hover:text-primary-hover" href="{{ route('public.announcements.show', ['slug' => $announcement->slug]) }}">{{ $announcement->title }}</a>
                                    </h2>
                                    @if ($announcement->published_at)
                                        <time class="mt-2 block text-xs text-slate-500" datetime="{{ $announcement->published_at->toAtomString() }}">{{ $announcement->published_at->format('d/m/Y') }}</time>
                                    @endif
                                    @if ($announcement->excerpt)
                                        <p class="mt-3 leading-6 text-slate-600">{{ $announcement->excerpt }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">Pronto publicaremos información en esta sección.</p>
                @endif
            </div>
        </section>
    @endif
@endsection
