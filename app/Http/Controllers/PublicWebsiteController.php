<?php

namespace App\Http\Controllers;

use App\Modules\Hotels\Models\Hotel;
use App\Modules\Leads\Enums\LeadSource;
use App\Modules\Leads\Services\LeadService;
use App\Modules\Packages\Models\TourPackage;
use App\Modules\Umrah\Models\UmrahPackage;
use App\Modules\Visa\Models\VisaCountry;
use App\Modules\Visa\Models\VisaType;
use App\Modules\Website\Models\Banner;
use App\Modules\Website\Models\BlogCategory;
use App\Modules\Website\Models\BlogPost;
use App\Modules\Website\Models\CmsPage;
use App\Modules\Website\Models\Faq;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\NewsletterSubscriber;
use App\Modules\Website\Models\Testimonial;
use App\Modules\Website\Services\CaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicWebsiteController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'heroBanners' => Banner::query()->where('position', 'hero')->where('is_active', true)->orderBy('sort_order')->get(),
            'umrahPackages' => UmrahPackage::query()->where('status', 'published')->orderByDesc('is_featured')->take(3)->get(),
            'tourPackages' => TourPackage::query()->where('status', 'published')->orderByDesc('is_featured')->take(4)->get(),
            'visaCountries' => VisaCountry::query()->with(['country', 'visaType'])->where('is_active', true)->orderByDesc('is_featured')->take(6)->get(),
            'testimonials' => Testimonial::query()->where('is_active', true)->orderByDesc('is_featured')->take(6)->get(),
            'galleryItems' => GalleryItem::query()->where('is_active', true)->orderBy('sort_order')->take(6)->get(),
            'latestPosts' => BlogPost::query()->with(['category', 'author'])->where('is_published', true)->latest('published_at')->take(3)->get(),
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->take(5)->get(),
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'testimonials' => Testimonial::query()->where('is_active', true)->take(3)->get(),
        ]);
    }

    public function umrahIndex(Request $request): View
    {
        $query = UmrahPackage::query()->where('status', 'published')->with(['groups' => fn ($q) => $q->where('status', 'open')]);

        if ($request->filled('season')) {
            $query->where('season', 'like', '%'.$request->string('season').'%');
        }
        if ($request->filled('stars')) {
            $query->where('makkah_hotel_stars', (int) $request->input('stars'));
        }
        if ($request->filled('max_price')) {
            $query->where('price_quad', '<=', (float) $request->input('max_price'));
        }

        return view('public.umrah.index', [
            'packages' => $query->orderByDesc('is_featured')->get(),
        ]);
    }

    public function umrahShow(string $slug): View
    {
        $package = UmrahPackage::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with(['groups' => fn ($q) => $q->where('status', 'open')->orderBy('departure_date')])
            ->firstOrFail();

        return view('public.umrah.show', ['package' => $package]);
    }

    public function umrahGuide(): View
    {
        return view('public.umrah.guide', [
            'faqs' => Faq::query()->where('category', 'umrah')->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function toursIndex(Request $request): View
    {
        $query = TourPackage::query()->where('status', 'published')->with('country');

        if ($request->filled('category') && $request->input('category') !== 'all') {
            $query->where('category', (string) $request->input('category'));
        }
        if ($request->filled('q')) {
            $term = (string) $request->input('q');
            $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('destination_text', 'like', "%{$term}%"));
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('price_per_person'),
            'price_desc' => $query->orderByDesc('price_per_person'),
            'duration' => $query->orderBy('duration_days'),
            default => $query->orderByDesc('is_featured'),
        };

        return view('public.tours.index', [
            'packages' => $query->get(),
            'activeCategory' => (string) $request->input('category', 'all'),
        ]);
    }

    public function toursShow(string $slug): View
    {
        $package = TourPackage::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with(['country', 'itineraryDays', 'departures' => fn ($q) => $q->where('departure_date', '>=', now()->toDateString())])
            ->firstOrFail();

        return view('public.tours.show', ['package' => $package]);
    }

    public function visaIndex(Request $request): View
    {
        $query = VisaCountry::query()->with(['country', 'visaType'])->where('is_active', true);

        if ($request->filled('q')) {
            $term = (string) $request->input('q');
            $query->whereHas('country', fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('name_bn', 'like', "%{$term}%"));
        }

        return view('public.visa.index', [
            'visaCountries' => $query->orderByDesc('is_featured')->get(),
            'visaTypes' => VisaType::query()->where('is_active', true)->get(),
            'activeType' => null,
        ]);
    }

    public function visaByType(string $typeSlug): View
    {
        $type = VisaType::query()->where('slug', $typeSlug)->where('is_active', true)->firstOrFail();

        return view('public.visa.index', [
            'visaCountries' => VisaCountry::query()->with(['country', 'visaType'])->where('visa_type_id', $type->id)->where('is_active', true)->get(),
            'visaTypes' => VisaType::query()->where('is_active', true)->get(),
            'activeType' => $type,
        ]);
    }

    public function visaShow(string $slug): View
    {
        $visa = VisaCountry::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['country', 'visaType', 'checklistTemplates'])
            ->firstOrFail();

        return view('public.visa.show', ['visa' => $visa]);
    }

    public function hotels(): View
    {
        return view('public.hotels', [
            'hotels' => Hotel::query()->with('country')->where('is_active', true)->orderByDesc('is_featured')->get(),
        ]);
    }

    public function airTicket(): View
    {
        return view('public.air-ticket');
    }

    public function blogIndex(Request $request): View
    {
        $query = BlogPost::query()->with(['category', 'author'])->where('is_published', true)->latest('published_at');

        if ($request->filled('category')) {
            $catSlug = (string) $request->input('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug));
        }
        if ($request->filled('q')) {
            $term = (string) $request->input('q');
            $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('excerpt', 'like', "%{$term}%"));
        }

        return view('public.blog.index', [
            'posts' => $query->paginate(9),
            'categories' => BlogCategory::query()->withCount('posts')->get(),
        ]);
    }

    public function blogShow(string $slug): View
    {
        $post = BlogPost::query()->with(['category', 'author'])->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related = BlogPost::query()->where('is_published', true)->whereKeyNot($post->id)->latest('published_at')->take(3)->get();

        return view('public.blog.show', ['post' => $post, 'related' => $related]);
    }

    public function gallery(): View
    {
        return view('public.gallery', [
            'items' => GalleryItem::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function testimonials(): View
    {
        return view('public.testimonials', [
            'testimonials' => Testimonial::query()->where('is_active', true)->latest()->get(),
        ]);
    }

    public function faq(): View
    {
        return view('public.faq', [
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->get()->groupBy('category'),
        ]);
    }

    public function offers(): View
    {
        return view('public.offers', [
            'promos' => Banner::query()->where('position', 'promo')->where('is_active', true)->orderBy('sort_order')->get(),
            'umrah' => UmrahPackage::query()->where('status', 'published')->where('is_featured', true)->get(),
            'tours' => TourPackage::query()->where('status', 'published')->where('is_featured', true)->get(),
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function legalPage(string $slug): View
    {
        $page = CmsPage::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.legal', ['page' => $page]);
    }

    public function submitInquiry(Request $request, LeadService $leadService, CaptchaService $captcha): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:150'],
            'interested_service' => ['required', 'string', 'in:umrah,visa,tour_package,hotel,air_ticket_inquiry,other'],
            'destination' => ['nullable', 'string', 'max:150'],
            'travel_date' => ['nullable', 'date'],
            'travelers_count' => ['nullable', 'integer', 'min:1', 'max:100'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! $captcha->verify($request)) {
            return back()->withErrors(['captcha' => 'Spam/bot verification failed.'])->withInput();
        }

        $lead = $leadService->createLead([
            ...$validated,
            'whatsapp' => $validated['phone'],
            'source' => LeadSource::WEBSITE->value,
        ]);

        return back()->with('inquiry_success', "Thank you, {$lead->name}! Your inquiry ({$lead->lead_code}) has been received. Our Dhaka travel desk will reach out shortly.");
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        NewsletterSubscriber::query()->firstOrCreate(
            ['email' => strtolower($validated['email'])],
            ['locale' => app()->getLocale(), 'subscribed_at' => now()]
        );

        return back()->with('newsletter_success', 'Subscribed! You will receive our latest Umrah & holiday offers.');
    }

    public function sitemap(): Response
    {
        $urls = [
            url('/'), url('/about'), url('/umrah'), url('/umrah-guide'),
            url('/tours'), url('/visa'), url('/hotels'), url('/air-ticket'),
            url('/track'), url('/blog'), url('/gallery'), url('/testimonials'),
            url('/faq'), url('/offers'), url('/contact'),
            url('/privacy-policy'), url('/terms'), url('/refund-policy'),
        ];

        foreach (UmrahPackage::query()->where('status', 'published')->pluck('slug') as $slug) {
            $urls[] = url("/umrah/{$slug}");
        }
        foreach (TourPackage::query()->where('status', 'published')->pluck('slug') as $slug) {
            $urls[] = url("/tours/{$slug}");
        }
        foreach (VisaCountry::query()->where('is_active', true)->pluck('slug') as $slug) {
            $urls[] = url("/visa/{$slug}");
        }
        foreach (BlogPost::query()->where('is_published', true)->pluck('slug') as $slug) {
            $urls[] = url("/blog/{$slug}");
        }

        return response()->view('public.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /account\nDisallow: /vault\nSitemap: ".url('/sitemap.xml')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
