<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Page;
use App\Models\Post;
use App\Models\Slider;
use App\Models\Unit;
use App\Services\SmartPortalClient;
use Illuminate\View\View;

class FoundationController extends Controller
{
    public function home(SmartPortalClient $smart): View
    {
        $currentUnit = app('currentUnit');
        $units = Unit::query()->where('is_active', true)->orderBy('sort_order')->get();
        $sliders = Slider::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('unit_id', $currentUnit->id)->orWhereNull('unit_id'))
            ->orderBy('sort_order')
            ->get();

        $announcements = Announcement::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('unit_id', $currentUnit->id)->orWhere('is_global', true))
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->take(5)
            ->get();

        $posts = Post::query()
            ->with(['category', 'unit'])
            ->where('status', 'published')
            ->latest('published_at')
            ->take(6)
            ->get();

        $albums = Album::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $sambutan = Page::query()->where('slug', 'sambutan')->first();

        return view('portal.foundation-home', [
            'currentUnit' => $currentUnit,
            'units' => $units,
            'sliders' => $sliders,
            'announcements' => $announcements,
            'posts' => $posts,
            'albums' => $albums,
            'sambutan' => $sambutan,
            'smartSummary' => $smart->summary(),
            'smartPortalUrl' => $smart->portalUrl(),
            'smartLoginUrl' => $smart->loginUrl(),
        ]);
    }

    public function units(): View
    {
        $currentUnit = app('currentUnit');
        $units = Unit::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('portal.units', compact('currentUnit', 'units'));
    }
}
