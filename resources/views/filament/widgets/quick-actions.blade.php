<div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
    <div class="border-b border-gray-100 px-6 py-5 dark:border-white/10">
        <h2 class="text-base font-bold text-gray-950 dark:text-white">Accesos rápidos</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Crea y administra el contenido principal del sitio.</p>
    </div>
    <div class="grid gap-3 p-6 sm:grid-cols-2 lg:grid-cols-4">
        <a class="rounded-xl border border-gray-200 p-5 transition hover:border-amber-400 hover:bg-amber-50 dark:border-white/10 dark:hover:bg-white/5" href="{{ \App\Filament\Resources\Announcements\AnnouncementResource::getUrl('create') }}">
            <span class="text-sm font-bold text-gray-950 dark:text-white">Nueva publicación</span>
            <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Noticia, convocatoria o logro</span>
        </a>
        <a class="rounded-xl border border-gray-200 p-5 transition hover:border-amber-400 hover:bg-amber-50 dark:border-white/10 dark:hover:bg-white/5" href="{{ \App\Filament\Resources\ContentPages\ContentPageResource::getUrl('create') }}">
            <span class="text-sm font-bold text-gray-950 dark:text-white">Nueva página</span>
            <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Información institucional</span>
        </a>
        <a class="rounded-xl border border-gray-200 p-5 transition hover:border-amber-400 hover:bg-amber-50 dark:border-white/10 dark:hover:bg-white/5" href="{{ \App\Filament\Resources\StudentAchievements\StudentAchievementResource::getUrl('create') }}">
            <span class="text-sm font-bold text-gray-950 dark:text-white">Nuevo logro</span>
            <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Estudiante, puntaje o ingreso</span>
        </a>
        <a class="rounded-xl border border-gray-200 p-5 transition hover:border-amber-400 hover:bg-amber-50 dark:border-white/10 dark:hover:bg-white/5" href="{{ \App\Filament\Resources\VirtualDeskRequests\VirtualDeskRequestResource::getUrl('index') }}">
            <span class="text-sm font-bold text-gray-950 dark:text-white">Ver expedientes</span>
            <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Mesa de partes virtual</span>
        </a>
    </div>
</div>
