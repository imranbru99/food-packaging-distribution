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

        return back()->with('success', 'Thanks! Cratewell will follow up within one business day.');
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
            'primary-packaging' => [
                'title' => 'Primary Packaging',
                'summary' => 'Fill, seal, and label with lot tracking.',
                'body' => 'We match materials to product moisture and shelf life — then log every lot on the ticket.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80',
            ],
            'case-packing' => [
                'title' => 'Case Packing',
                'summary' => 'Secondary cases built for stack strength and scan labels.',
                'body' => 'Cases survive real docks when pack patterns and void fill are on the job sheet.',
                'image' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80',
            ],
            'cold-chain-distribution' => [
                'title' => 'Cold-Chain Distribution',
                'summary' => 'Refrigerated routes with temp checkpoints.',
                'body' => 'Dispatch tickets include temp bands and exception notes so buyers see what happened, not only the ETA.',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80',
            ],
            'cross-dock' => [
                'title' => 'Cross-Dock',
                'summary' => 'Short-hold staging between inbound and outbound.',
                'body' => 'Cross-dock windows are paced so product does not babysit the floor overnight without a plan.',
                'image' => 'https://images.unsplash.com/photo-1605745343702-59b3f5ba7d00?auto=format&fit=crop&w=1600&q=80',
            ],
            'retail-ready-kits' => [
                'title' => 'Retail-Ready Kits',
                'summary' => 'Store-facing packs with display inserts.',
                'body' => 'Kits include shelf talkers and count sheets so merchandisers waste less labor.',
                'image' => 'https://images.unsplash.com/photo-1578574577317-ba3b5a4f4d8c?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-fulfillment' => [
                'title' => 'Wholesale Fulfillment',
                'summary' => 'Pick-pack for multi-SKU wholesale orders.',
                'body' => 'Fulfillment tickets reconcile picks to invoices before the truck leaves.',
                'image' => 'https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
