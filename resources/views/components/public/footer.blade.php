<footer class="bg-jesal-950 pb-24 text-white xl:pb-10">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <a class="inline-flex items-center gap-3" href="{{ route('home') }}">
                <img class="h-12 w-16 object-contain" src="{{ asset('images/jesal-logo.png') }}" alt="Logotipo I.E.P. JESAL" width="64" height="49">
                <span>
                    <span class="block text-sm font-extrabold tracking-wide">I.E.P. JESÚS EL SALVADOR</span>
                    <span class="mt-1 block text-xs text-white/60">Curahuasi · Apurímac</span>
                </span>
            </a>
            <p class="mt-5 max-w-md text-sm leading-7 text-white/70">
                Formación en valores, acompañamiento personalizado y educación de calidad con exigencia para Inicial, Primaria y Secundaria.
            </p>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-[0.16em] text-amber-300">Explora</h2>
            <ul class="mt-4 grid gap-3 text-sm text-white/75">
                <li><a class="transition hover:text-white" href="{{ route('public.pages.show', ['slug' => 'historia']) }}">Nosotros</a></li>
                <li><a class="transition hover:text-white" href="{{ route('public.pages.show', ['slug' => 'programa-de-estudios']) }}">Procesos académicos</a></li>
                <li><a class="transition hover:text-white" href="{{ route('home') }}#vida-escolar">Noticias y logros</a></li>
                <li><a class="transition hover:text-white" href="{{ route('public.pages.show', ['slug' => 'biblioteca-virtual']) }}">Biblioteca virtual</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-[0.16em] text-amber-300">Informes</h2>
            <address class="mt-4 grid gap-3 text-sm not-italic leading-6 text-white/75">
                <p>Jr. Amancaes Mz. J Lote #4<br>Detrás del Mercado John F. Kennedy<br>Curahuasi</p>
                <a class="transition hover:text-white" href="tel:+51992123985">992 123 985</a>
                <a class="transition hover:text-white" href="tel:+51906928177">906 928 177</a>
                <a class="font-semibold text-white transition hover:text-amber-300" href="https://maps.google.com/?q=Jr.%20Amancaes%20Mz.%20J%20Lote%204%20Curahuasi">Ver ubicación en el mapa</a>
            </address>
        </div>
    </div>
    <div class="mx-auto max-w-7xl border-t border-white/10 px-5 pt-5 text-xs text-white/50">
        © {{ date('Y') }} I.E.P. JESAL · Jesús el Salvador
    </div>
</footer>
