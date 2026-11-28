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

        return back()->with('success', 'Thanks! Scalehaven will follow up within one business day.');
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
            'husbandry-consult' => [
                'title' => 'Husbandry Consult',
                'summary' => 'Species-fit review with heating, humidity, and diet notes for your home.',
                'body' => 'Scalehaven starts with your room conditions and experience level so the animal you take home matches the care you can sustain.',
                'image' => 'https://images.unsplash.com/photo-1534567153574-2b121cfaebad?auto=format&fit=crop&w=1600&q=80',
            ],
            'bioactive-build' => [
                'title' => 'Bioactive Build',
                'summary' => 'Layered substrate, drainage, plants, and clean-up crews sized to the enclosure.',
                'body' => 'We build bioactive systems that hold humidity without turning anaerobic in Austin heat — drainage and plant choices matter.',
                'image' => 'https://images.unsplash.com/photo-1504450874802-0ba2bcd9b5ae?auto=format&fit=crop&w=1600&q=80',
            ],
            'feeder-program' => [
                'title' => 'Feeder Program',
                'summary' => 'Scheduled feeder insects or rodents with freshness logs and pickup windows.',
                'body' => 'Feeder subscriptions keep nutrition consistent. Lots are tracked so you know what arrived and when.',
                'image' => 'https://images.unsplash.com/photo-1610621010730-d123017ee821?auto=format&fit=crop&w=1600&q=80',
            ],
            'adoption-match' => [
                'title' => 'Adoption Match',
                'summary' => 'Guided matching for snakes, lizards, and chelonians already in shop care.',
                'body' => 'We share temperament and husbandry notes before you commit — impulse buys are not the Scalehaven model.',
                'image' => 'https://images.unsplash.com/photo-1555169062-012bdfc1b5f9?auto=format&fit=crop&w=1600&q=80',
            ],
            'enclosure-upgrade' => [
                'title' => 'Enclosure Upgrade',
                'summary' => 'Lighting, heating, and hide refreshes for animals outgrowing starter kits.',
                'body' => 'Upgrades are scoped against the species\' adult needs so you are not buying twice in six months.',
                'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=80',
            ],
            'special-order' => [
                'title' => 'Special Order Sourcing',
                'summary' => 'Vendor-sourced animals and hard goods with deposit invoices and ETA tracking.',
                'body' => 'Special orders live on the ERP job so deposits, arrival dates, and quarantine status stay clear.',
                'image' => 'https://images.unsplash.com/photo-1425082661705-1834bfd06f66?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
