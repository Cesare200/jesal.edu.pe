<?php

namespace App\Filament\Widgets;

use App\Models\Announcement;
use App\Models\ContentPage;
use App\Models\StudentAchievement;
use App\Models\VirtualDeskRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Resumen del sitio';

    protected ?string $description = 'Información actualizada de las publicaciones y solicitudes.';

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Publicaciones', Announcement::count())
                ->description(Announcement::where('is_published', true)->count().' publicadas')
                ->color('success')
                ->icon('heroicon-o-newspaper'),
            Stat::make('Páginas institucionales', ContentPage::count())
                ->description(ContentPage::where('is_published', true)->count().' publicadas')
                ->color('info')
                ->icon('heroicon-o-document-text'),
            Stat::make('Logros estudiantiles', StudentAchievement::count())
                ->description(StudentAchievement::where('is_published', true)->count().' publicados')
                ->color('warning')
                ->icon('heroicon-o-academic-cap'),
            Stat::make('Expedientes', VirtualDeskRequest::count())
                ->description(VirtualDeskRequest::whereIn('status', ['received', 'in_progress'])->count().' pendientes')
                ->color('danger')
                ->icon('heroicon-o-inbox-stack'),
        ];
    }
}
