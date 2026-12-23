<nav class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 px-2 pb-[max(env(safe-area-inset-bottom),0.5rem)] pt-2 shadow-[0_-8px_24px_rgba(13,18,48,0.08)] backdrop-blur xl:hidden" aria-label="Accesos rápidos">
    <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">
        <a class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 text-[10px] font-semibold text-jesal-950" href="{{ route('home') }}">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z" /></svg>
            Inicio
        </a>
        <a class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 text-[10px] font-semibold text-slate-600" href="{{ route('public.pages.show', ['slug' => 'admision-2027-i']) }}">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Zm7 0v5h5M8 13h8m-8 4h8" /></svg>
            Admisión
        </a>
        <a class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 text-[10px] font-semibold text-slate-600" href="{{ route('public.pages.show', ['slug' => 'mesa-de-partes-virtual']) }}">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h8m-8 4h5m-8 6 3-3" /></svg>
            Mesa
        </a>
        <a class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 text-[10px] font-semibold text-slate-600" href="{{ route('public.pages.show', ['slug' => 'biblioteca-virtual']) }}">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5v-12ZM4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8m-8 4h6" /></svg>
            Biblioteca
        </a>
        <button class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 text-[10px] font-semibold text-slate-600" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu" data-menu-trigger>
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="5" cy="12" r="1" /><circle cx="12" cy="12" r="1" /><circle cx="19" cy="12" r="1" /><path stroke-linecap="round" d="M5 18h14M5 6h14" /></svg>
            Menú
        </button>
    </div>
</nav>
