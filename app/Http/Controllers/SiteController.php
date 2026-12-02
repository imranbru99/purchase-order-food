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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Purchase Order Food',
                'category' => 'Restaurant',
                'blurb' => 'Purchase order number, Vendor, Needed by, PO state, Ticket, Table',
                'body' => 'Copperdesk records Purchase Order Food for Purchase Order Food in Berlin.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Purchase Order Food',
                'category' => 'Restaurant',
                'blurb' => 'Guest, Favourite dish, Usual covers, Guest note, Customer since, Priority',
                'body' => 'Copperdesk records Accounts · Purchase Order Food for Purchase Order Food in Berlin.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Copperdesk',
                'category' => 'Restaurant',
                'blurb' => 'Money record, Due, Paid, Reference, Approved, Money note',
                'body' => 'Copperdesk records Money · Copperdesk for Purchase Order Food in Berlin.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Berlin',
                'category' => 'Restaurant',
                'blurb' => 'Person, Hourly rate, Skill, Crew note, Emergency contact, Language',
                'body' => 'Copperdesk records Crew · Berlin for Purchase Order Food in Berlin.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Purchase Order Food',
                'category' => 'Restaurant',
                'blurb' => 'Supplier, Last cost, Lead days, Quality ok, Tax number, Currency',
                'body' => 'Copperdesk records Suppliers · Purchase Order Food for Purchase Order Food in Berlin.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Copperdesk',
                'category' => 'Restaurant',
                'blurb' => 'Entry, Location, What happened, File reference, Cost impact, Extra note',
                'body' => 'Copperdesk records Diary · Copperdesk for Purchase Order Food in Berlin.',
                'image' => '',
            ],
        ];
    }
}
