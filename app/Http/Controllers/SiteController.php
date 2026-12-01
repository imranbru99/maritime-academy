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

        return back()->with('success', 'Thanks! Tideforge will follow up within one business day.');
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
            'maritime-academy-admissions' => [
                'title' => 'Maritime Academy Admissions',
                'summary' => 'Maritime Academy Admissions intake with ERP tracking.',
                'body' => 'Tideforge maritime academy admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1544551763-5a46f3f2d4d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'deck-engine-degree-tracks' => [
                'title' => 'Deck & Engine Degree Tracks',
                'summary' => 'Deck & Engine Degree Tracks intake with ERP tracking.',
                'body' => 'Tideforge deck & engine degree tracks desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1558981403-c5f91a2c0788?auto=format&fit=crop&w=1600&q=80',
            ],
            'ship-simulator-labs' => [
                'title' => 'Ship Simulator Labs',
                'summary' => 'Ship Simulator Labs intake with ERP tracking.',
                'body' => 'Tideforge ship simulator labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1569263979107-4b3f31173572?auto=format&fit=crop&w=1600&q=80',
            ],
            'coast-guard-credential-desk' => [
                'title' => 'Coast Guard Credential Desk',
                'summary' => 'Coast Guard Credential Desk intake with ERP tracking.',
                'body' => 'Tideforge coast guard credential desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1600&q=80',
            ],
            'campus-housing-registrar' => [
                'title' => 'Campus Housing & Registrar',
                'summary' => 'Campus Housing & Registrar intake with ERP tracking.',
                'body' => 'Tideforge campus housing & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-maritime-education' => [
                'title' => 'Continuing Maritime Education',
                'summary' => 'Continuing Maritime Education intake with ERP tracking.',
                'body' => 'Tideforge continuing maritime education desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1493246333633-7042fe66d3fe?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
