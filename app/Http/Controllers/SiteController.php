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

        return back()->with('success', 'Thanks! Sparkweld Works will follow up within one business day.');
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
            'laser-plasma-cut' => [
                'title' => 'Laser / Plasma Cutting',
                'summary' => 'Nest-optimized plate and sheet cutting with traveler notes.',
                'body' => 'Sparkweld logs material thickness, nest file, and heat lot on every cut job.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'mig-tig-weld' => [
                'title' => 'MIG / TIG Welding',
                'summary' => 'Production and repair welding with WPS references.',
                'body' => 'Weld jobs store procedure notes so QC can verify against the traveler.',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112c4e5190?auto=format&fit=crop&w=1600&q=80',
            ],
            'brake-forming' => [
                'title' => 'Brake Forming',
                'summary' => 'Precision bends with angle checks before weld-up.',
                'body' => 'Brake tickets include bend sequences so formed parts match drawings.',
                'image' => 'https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1600&q=80',
            ],
            'structural-assembly' => [
                'title' => 'Structural Assemblies',
                'summary' => 'Frames and brackets built to print with bolt kits.',
                'body' => 'Assembly jobs track hardware lists and fit checks before crate.',
                'image' => 'https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1600&q=80',
            ],
            'powder-coat-coord' => [
                'title' => 'Powder Coat Coordination',
                'summary' => 'Finish vendor handoffs with color and hang notes.',
                'body' => 'Coat jobs reserve vendor windows so paint does not stall ship dates.',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1600&q=80',
            ],
            'rush-repair' => [
                'title' => 'Rush Repair Fab',
                'summary' => 'Same-week repair pieces when plant downtime is costly.',
                'body' => 'Rush tickets jump the queue with clear overtime and material holds.',
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
