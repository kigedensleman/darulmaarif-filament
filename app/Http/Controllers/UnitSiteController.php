<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Services\SmartPortalClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitSiteController extends Controller
{
    public function home(SmartPortalClient $smart): View
    {
        $unit = app('currentUnit');

        $announcements = Announcement::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('unit_id', $unit->id)->orWhere('is_global', true))
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->take(5)
            ->get();

        $posts = Post::query()
            ->with('category')
            ->where('status', 'published')
            ->where(fn ($q) => $q->where('unit_id', $unit->id)->orWhere('is_global', true))
            ->latest('published_at')
            ->take(6)
            ->get();

        $albums = Album::query()
            ->withCount('items')
            ->where('status', 'published')
            ->where('unit_id', $unit->id)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $pages = Page::query()
            ->where('status', 'published')
            ->where('unit_id', $unit->id)
            ->orderBy('menu_order')
            ->get();

        return view('portal.unit-home', [
            'currentUnit' => $unit,
            'announcements' => $announcements,
            'posts' => $posts,
            'albums' => $albums,
            'pages' => $pages,
            'smartPortalUrl' => $smart->portalUrl($unit->smart_unit_code),
        ]);
    }

    public function page(string $slug): View
    {
        $unit = app('currentUnit');
        $page = Page::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where(function ($q) use ($unit) {
                $q->where('unit_id', $unit->id);

                if ($unit->scope === 'foundation') {
                    $q->orWhereNull('unit_id');
                }
            })
            ->firstOrFail();

        return view('portal.page', ['currentUnit' => $unit, 'page' => $page]);
    }

    public function posts(): View
    {
        $unit = app('currentUnit');
        $posts = Post::query()
            ->with('category')
            ->where('status', 'published')
            ->when($unit->scope === 'unit', function ($q) use ($unit) {
                $q->where(fn ($sub) => $sub->where('unit_id', $unit->id)->orWhere('is_global', true));
            })
            ->latest('published_at')
            ->paginate(9);

        return view('portal.posts', ['currentUnit' => $unit, 'posts' => $posts]);
    }

    public function postShow(string $slug): View
    {
        $unit = app('currentUnit');
        $post = Post::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where(function ($q) use ($unit) {
                $q->where('unit_id', $unit->id)
                    ->orWhere('is_global', true);

                if ($unit->scope === 'foundation') {
                    $q->orWhereNull('unit_id');
                }
            })
            ->firstOrFail();

        $post->increment('views');

        return view('portal.post-show', ['currentUnit' => $unit, 'post' => $post]);
    }

    public function gallery(): View
    {
        $unit = app('currentUnit');
        $albums = Album::query()
            ->with('items')
            ->where('status', 'published')
            ->when($unit->scope === 'unit', fn ($q) => $q->where('unit_id', $unit->id))
            ->orderBy('sort_order')
            ->get();

        return view('portal.gallery', ['currentUnit' => $unit, 'albums' => $albums]);
    }

    public function contactForm(): View
    {
        $unit = app('currentUnit');

        return view('portal.contact', ['currentUnit' => $unit]);
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $unit = app('currentUnit');
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Message::create([
            ...$validated,
            'unit_id' => $unit->id,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Pesan Anda telah terkirim. Terima kasih.');
    }
}
