<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ContentPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentPageController extends Controller
{
    private const ANNOUNCEMENT_PAGE_CATEGORIES = [
        'convocatorias' => 'convocatoria',
        'talleres' => 'taller',
        'convenios' => 'convenio',
        'logros-estudiantes' => 'logro',
    ];

    private const PAGE_TITLES = [
        'historia' => 'Nuestra historia',
        'organigrama' => 'Organigrama',
        'vision-mision' => 'Visión y misión',
        'directorio' => 'Directorio',
        'mensaje-directora' => 'Mensaje de la directora',
        'por-que-elegirnos' => 'Por qué elegirnos',
        'programa-de-estudios' => 'Programa de estudios',
        'admision-2027-i' => 'Admisión 2027-I',
        'matricula' => 'Matrícula',
        'reglamento-institucional' => 'Reglamento institucional',
        'manual-procesos-academicos' => 'Manual de procesos académicos',
        'convocatorias' => 'Convocatorias',
        'talleres' => 'Talleres',
        'convenios' => 'Convenios',
        'logros-estudiantes' => 'Seguimiento a egresados – Logros de estudiantes',
        'mesa-de-partes-virtual' => 'Mesa de partes virtual',
        'biblioteca-virtual' => 'Biblioteca virtual',
    ];

    public function __invoke(string $slug): View|RedirectResponse
    {
        if ($slug === 'mesa-de-partes-virtual') {
            return redirect()->route('public.virtual-desk.create');
        }

        $page = ContentPage::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        $fallbackTitle = self::PAGE_TITLES[$slug] ?? (string) $page?->getAttribute('title');

        abort_unless($fallbackTitle !== '', 404);

        $announcements = collect();
        $isAnnouncementListing = isset(self::ANNOUNCEMENT_PAGE_CATEGORIES[$slug]);

        if ($isAnnouncementListing) {
            $announcements = Announcement::query()
                ->where('category', self::ANNOUNCEMENT_PAGE_CATEGORIES[$slug])
                ->where('is_published', true)
                ->where(function (Builder $query): void {
                    $query->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                })
                ->orderByDesc('published_at')
                ->get();
        }

        return view('public.pages.show', [
            'page' => $page,
            'fallbackTitle' => $fallbackTitle,
            'isPlaceholder' => $page === null,
            'announcements' => $announcements,
            'isAnnouncementListing' => $isAnnouncementListing,
        ]);
    }
}
