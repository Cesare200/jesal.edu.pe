<div class="bg-jesal-950 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-1 px-5 py-2 text-center text-xs font-medium sm:flex-row sm:items-center sm:justify-between sm:text-left">
        <p>I.E.P. JESAL · Jesús el Salvador · Curahuasi</p>
        <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
            <a class="transition hover:text-amber-300" href="tel:+51992123985">992 123 985</a>
            <a class="transition hover:text-amber-300" href="tel:+51906928177">906 928 177</a>
            <span class="hidden text-white/50 sm:inline">Jr. Amancaes Mz. J Lote #4</span>
            <a class="hidden text-white/50 sm:inline" href="https://jesal.edu.pe/webmail">Intranet</a>

        </div>
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-3.5">
        <a class="flex shrink-0 items-center gap-3" href="{{ route('home') }}" aria-label="I.E.P. JESAL, ir al inicio">
            <img class="h-12 w-16 object-contain" src="{{ asset('images/jesal-logo.png') }}" alt="Logotipo I.E.P. JESAL" width="64" height="49">
            <span class="hidden leading-tight sm:block">
                <span class="block text-sm font-extrabold tracking-wide text-jesal-950">JESÚS EL SALVADOR</span>
                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">Inicial · Primaria · Secundaria</span>
            </span>
        </a>

        <nav class="hidden items-center gap-4 text-sm font-semibold text-slate-700 xl:flex" aria-label="Navegación principal">
            @foreach (\App\Models\ContentPage::MENU_GROUPS as $groupKey => $groupLabel)
                @php($menuSections = $navigationGroups->get($groupKey))
                @if ($menuSections && $menuSections->flatten(1)->isNotEmpty())
                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center gap-1.5 whitespace-nowrap transition hover:text-primary-hover">
                            {{ $groupLabel }}
                            <svg class="size-3.5 transition-transform" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </summary>
                        <div class="dropdown-panel absolute {{ $groupKey === 'entorno-virtual' ? 'right-0' : 'left-0' }} top-full z-50 mt-3 w-80 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl">
                            @foreach ($menuSections as $subgroup => $pages)
                                @if ($subgroup)
                                    <p class="px-3 pb-2 pt-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-copper">{{ $subgroup }}</p>
                                @endif
                                @foreach ($pages as $navigationPage)
                                    <a class="block rounded-xl px-3 py-2.5 hover:bg-slate-50 hover:text-primary-hover" href="{{ route('public.pages.show', ['slug' => $navigationPage->slug]) }}">{{ $navigationPage->title }}</a>
                                @endforeach
                            @endforeach
                        </div>
                    </details>
                @endif
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 xl:flex">
            <a class="rounded-full bg-amber-400 px-5 py-3 text-sm font-extrabold text-white transition hover:bg-primary-hover" href="{{ route('public.pages.show', ['slug' => 'admision-2027-i']) }}">
                Admisión 2027-I
            </a>
        </div>

        <button
            class="grid size-11 place-items-center rounded-xl border border-slate-200 text-jesal-950 xl:hidden"
            type="button"
            aria-label="Abrir menú"
            aria-expanded="false"
            aria-controls="mobile-menu"
            data-menu-trigger
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-5 py-6 xl:hidden" aria-label="Menú móvil" data-mobile-menu>
        <div class="mx-auto grid max-w-7xl gap-x-10 gap-y-7 sm:grid-cols-2">
            @foreach (\App\Models\ContentPage::MENU_GROUPS as $groupKey => $groupLabel)
                @php($menuSections = $navigationGroups->get($groupKey))
                @if ($menuSections && $menuSections->flatten(1)->isNotEmpty())
                    <section>
                        <h2 class="px-3 text-xs font-extrabold uppercase tracking-[0.16em] text-copper">{{ $groupLabel }}</h2>
                        @foreach ($menuSections as $subgroup => $pages)
                            @if ($subgroup)
                                <h3 class="px-3 pt-4 text-sm font-bold text-jesal-950">{{ $subgroup }}</h3>
                            @endif
                            <div class="mt-2 grid">
                                @foreach ($pages as $navigationPage)
                                    <a class="rounded-xl px-3 py-2.5 font-semibold text-slate-700 hover:bg-slate-50" href="{{ route('public.pages.show', ['slug' => $navigationPage->slug]) }}">{{ $navigationPage->title }}</a>
                                @endforeach
                            </div>
                        @endforeach
                    </section>
                @endif
            @endforeach
        </div>
    </nav>
</header>
