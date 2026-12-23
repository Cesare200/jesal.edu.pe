<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function __invoke(string $slug): View
    {
        $announcement = Announcement::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->firstOrFail();

        return view('public.announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
