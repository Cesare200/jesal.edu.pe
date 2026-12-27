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
            <img class="mb-10 aspect-[16/9] w-full rounded-3xl object-cover" src="{{ $image }}" alt="{{ $announcement->title }}">
            @if ($announcement->excerpt)
                <p class="mb-7 text-xl font-semibold leading-8 text-jesal-950">{{ $announcement->excerpt }}</p>
            @endif
            <p class="whitespace-pre-line text-lg leading-8 text-slate-700">{{ $announcement->body }}</p>
            @if ($galleryImages->isNotEmpty())
                <div class="mt-10 grid gap-4 sm:grid-cols-2">
                    @foreach ($galleryImages as $galleryIndex => $galleryImage)
                        <img
                            class="aspect-[4/3] w-full rounded-2xl object-cover"
                            src="{{ $galleryImage }}"
                            alt="{{ $announcement->title }} - imagen {{ $galleryIndex + 1 }}"
                            loading="lazy"
                        >
                    @endforeach
                </div>
            @endif
        </div>
    </article>
@endsection
