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

        return back()->with('success', 'Thanks! Heelcraft will follow up within one business day.');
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
            'puppy-manners' => [
                'title' => 'Puppy Manners',
                'summary' => 'Early socialization, crate comfort, and name-response foundations for young dogs.',
                'body' => 'Heelcraft puppy blocks emphasize short, positive drills and household routines so manners transfer beyond the classroom.',
                'image' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1600&q=80',
            ],
            'basic-obedience' => [
                'title' => 'Basic Obedience',
                'summary' => 'Heel, sit-stay, recall, and leash manners for everyday Austin walks.',
                'body' => 'Obedience tracks build reliable cues with homework logged on the student record so progress is visible week to week.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'reactivity-coaching' => [
                'title' => 'Reactivity Coaching',
                'summary' => 'Structured plans for leash frustration and trigger stacking with careful thresholds.',
                'body' => 'We coach handlers on distance, timing, and management tools — never flooding a dog past what they can process.',
                'image' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'sport-foundations' => [
                'title' => 'Sport Foundations',
                'summary' => 'Intro to rally, scent, or agility foundations for dogs with drive to work.',
                'body' => 'Sport tracks focus on engagement and handler mechanics before competition environments.',
                'image' => 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-lesson' => [
                'title' => 'Private Lesson',
                'summary' => 'One-on-one coaching tailored to household goals and schedule constraints.',
                'body' => 'Private lessons suit dogs who need quieter learning spaces or custom skill stacks.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'board-train-eval' => [
                'title' => 'Board & Train Eval',
                'summary' => 'Assessment for immersion training candidacy with clear expectations.',
                'body' => 'Board-and-train starts with an honest eval — not every dog or household is a fit, and Heelcraft says so early.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
