@props([
    'blocks' => [],
])

@foreach ($blocks as $block)
    @php
        $type = $block['type'] ?? '';
        $data = $block['data'] ?? [];
    @endphp

    @switch($type)
        @case('text')
            <section class="mt-10">
                @if (! empty($data['heading']))
                    <h2 class="mb-5 text-2xl font-black text-jesal-950 sm:text-3xl">{{ $data['heading'] }}</h2>
                @endif
                @if (! empty($data['content']))
                    <div class="prose prose-slate max-w-none text-slate-700">{!! $data['content'] !!}</div>
                @endif
            </section>
            @break

        @case('image')
            @if (! empty($data['image']))
                @php
                    $widthClass = match ($data['width'] ?? 'wide') {
                        'full' => 'max-w-none',
                        'normal' => 'max-w-2xl',
                        default => 'max-w-4xl',
                    };
                @endphp
                <figure class="{{ $widthClass }} mx-auto mt-10">
                    <button class="block w-full cursor-zoom-in" type="button" data-gallery-open aria-label="Ampliar imagen">
                        <img class="aspect-[16/9] w-full rounded-3xl object-cover" src="{{ asset('storage/' . $data['image']) }}" alt="{{ $data['caption'] ?? '' }}" loading="lazy">
                    </button>
                    @if (! empty($data['caption']))
                        <figcaption class="mt-3 text-center text-sm text-slate-500">{{ $data['caption'] }}</figcaption>
                    @endif
                </figure>
            @endif
            @break

        @case('gallery')
            @if (! empty($data['images']))
                <section class="mt-10">
                    @if (! empty($data['title']))
                        <h2 class="mb-5 text-2xl font-black text-jesal-950 sm:text-3xl">{{ $data['title'] }}</h2>
                    @endif
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($data['images'] as $imageIndex => $imagePath)
                            <button class="group cursor-zoom-in overflow-hidden rounded-2xl" type="button" data-gallery-open aria-label="Ampliar imagen {{ $imageIndex + 1 }}">
                                <img class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-105" src="{{ asset('storage/' . $imagePath) }}" alt="Imagen {{ $imageIndex + 1 }} de la galería" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </section>
            @endif
            @break

        @case('video')
            @if (! empty($data['url']))
                @php
                    $videoUrl = (string) $data['url'];
                    $videoId = null;

                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/', $videoUrl, $matches)) {
                        $videoId = $matches[1];
                    }

                    $vimeoId = preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $videoUrl, $matches) ? $matches[1] : null;
                @endphp
                <section class="mt-10">
                    @if (! empty($data['title']))
                        <h2 class="mb-5 text-2xl font-black text-jesal-950 sm:text-3xl">{{ $data['title'] }}</h2>
                    @endif
                    @if ($videoId)
                        <div class="aspect-video overflow-hidden rounded-3xl bg-slate-950">
                            <iframe class="size-full" src="https://www.youtube-nocookie.com/embed/{{ $videoId }}" title="{{ $data['title'] ?? 'Video' }}" loading="lazy" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    @elseif ($vimeoId)
                        <div class="aspect-video overflow-hidden rounded-3xl bg-slate-950">
                            <iframe class="size-full" src="https://player.vimeo.com/video/{{ $vimeoId }}" title="{{ $data['title'] ?? 'Video' }}" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    @endif
                </section>
            @endif
            @break

        @case('document')
            @if (! empty($data['file']))
                @php
                    $fileUrl = asset('storage/' . $data['file']);
                    $extension = strtoupper(pathinfo((string) $data['file'], PATHINFO_EXTENSION));
                @endphp
                <a class="mt-6 flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-amber-300 hover:bg-amber-50" href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer">
                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-jesal-950 text-sm font-black text-white">{{ $extension ?: 'DOC' }}</span>
                    <span class="min-w-0">
                        <span class="block font-extrabold text-jesal-950">{{ $data['title'] }}</span>
                        @if (! empty($data['description']))
                            <span class="mt-1 block text-sm text-slate-600">{{ $data['description'] }}</span>
                        @endif
                    </span>
                    <span class="ml-auto shrink-0 text-xl text-copper" aria-hidden="true">↓</span>
                </a>
            @endif
            @break

        @case('cta')
            @php
                $style = $data['style'] ?? 'primary';
                $buttonClass = match ($style) {
                    'whatsapp' => 'bg-emerald-500 text-white hover:bg-emerald-600',
                    'outline' => 'border border-jesal-950 text-jesal-950 hover:bg-jesal-950 hover:text-white',
                    default => 'bg-amber-400 text-jesal-950 hover:bg-amber-300',
                };
                $buttonUrl = str_starts_with((string) ($data['button_url'] ?? ''), '/') ? url($data['button_url']) : ($data['button_url'] ?? '');
            @endphp
            <section class="mt-10 rounded-3xl bg-jesal-950 p-6 text-center text-white sm:p-8">
                <h2 class="text-2xl font-black">{{ $data['title'] }}</h2>
                @if (! empty($data['description']))
                    <p class="mx-auto mt-3 max-w-2xl leading-7 text-blue-100/80">{{ $data['description'] }}</p>
                @endif
                @if (! empty($data['button_text']) && ! empty($buttonUrl))
                    <a class="{{ $buttonClass }} mt-6 inline-flex rounded-full px-6 py-3 font-extrabold transition" href="{{ $buttonUrl }}">
                        {{ $data['button_text'] }}
                    </a>
                @endif
            </section>
            @break

        @case('faq')
            @if (! empty($data['items']))
                <section class="mt-10">
                    <h2 class="mb-5 text-2xl font-black text-jesal-950 sm:text-3xl">{{ $data['title'] ?: 'Preguntas frecuentes' }}</h2>
                    <div class="grid gap-3">
                        @foreach ($data['items'] as $item)
                            <details class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                                <summary class="cursor-pointer font-extrabold text-jesal-950">{{ $item['question'] }}</summary>
                                <p class="mt-3 leading-7 text-slate-600">{{ $item['answer'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
            @break
    @endswitch
@endforeach
