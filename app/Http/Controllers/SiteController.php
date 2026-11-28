<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Tempergrove will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'tasting-flight' => [
                'title' => 'Chocolate Tasting Flight',
                'summary' => 'Guided flights with origin cards and preference notes.',
                'body' => 'Tempergrove captures flight votes so wholesale and gift picks match what guests liked.',
                'image' => 'https://images.unsplash.com/photo-1511381939415-e44015466834?auto=format&fit=crop&w=1600&q=80',
            ],
            'origin-bar-run' => [
                'title' => 'Origin Bar Production',
                'summary' => 'Single-origin bar runs with lot codes and roast notes.',
                'body' => 'Each run logs bean lot, temper curve, and wrap batch on one job.',
                'image' => 'https://images.unsplash.com/photo-1606312619070-d48b4cbc43fd?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-mold' => [
                'title' => 'Custom Mold Order',
                'summary' => 'Logo and shape molds for events and corporate gifts.',
                'body' => 'Mold jobs reserve tooling and confirm piece counts before pour day.',
                'image' => 'https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=1600&q=80',
            ],
            'bonbon-box' => [
                'title' => 'Bonbon Assortment Box',
                'summary' => 'Filled bonbon boxes with seasonal centers.',
                'body' => 'Bonbon boxes list fillings and chill guidance on every label.',
                'image' => 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-carton' => [
                'title' => 'Wholesale Bar Carton',
                'summary' => 'Retail cartons with lot codes for shops and cafes.',
                'body' => 'Wholesale partners get reorder reminders tied to carton inventory.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80',
            ],
            'cafe-partnership' => [
                'title' => 'Cafe Partnership Pack',
                'summary' => 'Hot-chocolate and pastry chocolate packs for cafes.',
                'body' => 'Partnership packs include usage notes so baristas know melt points.',
                'image' => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
