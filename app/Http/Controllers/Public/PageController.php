<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\ContactInquiryMail;
use App\Models\Service\Service;
use App\Models\Project\Project;
use App\Models\Project\Client;
use App\Models\Project\Partner;
use App\Models\Project\Testimonial;
use App\Models\Company\Award;
use App\Models\Company\Recognition;
use App\Models\Cms\Article;
use App\Models\Cms\CaseStudy;
use App\Models\Gallery\GalleryItem;
use App\Models\Faq\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::latest()->take(6)->get();
        $projects = Project::latest()->take(6)->get();
        $clients = Client::latest()->get();
        $partners = Partner::latest()->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        $awards = Award::latest()->take(8)->get();
        $recognitions = Recognition::latest()->take(6)->get();
        $articles = Article::latest()->take(3)->get();
        $caseStudies = CaseStudy::with(['project.client', 'service'])
            ->where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('public.home', compact(
            'services', 'projects', 'clients', 'partners', 
            'testimonials', 'awards', 'recognitions', 'articles',
            'caseStudies'
        ));
    }

    public function aboutUs(Request $request)
    {
        $awards = Award::latest()->paginate(8, ['*'], 'awards_page')->withQueryString();
        $recognitions = Recognition::latest()->get();
        $clients = Client::latest()->get();
        $partners = Partner::latest()->get();
        $faqCategories = $this->faqCategories(['general']);

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'galleries' => [
                    'awards' => view('public.company.partials.awards-grid', compact('awards'))->render(),
                ],
            ]);
        }

        return view('public.company.about_us', compact('awards', 'recognitions', 'clients', 'partners', 'faqCategories'));
    }

    public function testimonials(Request $request)
    {
        $testimonials = Testimonial::latest()->paginate(6);
        $awards = Award::latest()->paginate(8, ['*'], 'awards_page')->withQueryString();
        $partners = Partner::latest()->get();
        $recognitions = Recognition::paginate(6, ['*'], 'recognition_page')->withQueryString();
        $clients = Client::latest()->get();

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'galleries' => [
                    'testimonials-main' => view('public.testimonial.partials.galleries', ['bgtActive' => 'main', 'testimonials' => $testimonials])->render(),
                    'testimonials-awards' => view('public.testimonial.partials.galleries', ['bgtActive' => 'awards', 'awards' => $awards])->render(),
                    'testimonials-recognitions' => view('public.testimonial.partials.galleries', ['bgtActive' => 'recognitions', 'recognitions' => $recognitions])->render(),
                ],
            ]);
        }

        return view('public.testimonial.testimonials', compact('testimonials', 'awards', 'partners', 'recognitions', 'clients'));
    }

    public function blog(Request $request)
    {
        $articles = Article::with('author')->latest()->paginate(6);

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'galleries' => [
                    'blog' => view('public.blog.partials.grid', compact('articles'))->render(),
                ],
            ]);
        }

        return view('public.blog.blog', compact('articles'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->input('s', $request->input('keyword', '')));

        $articles = Article::with('author')
            ->search($term)
            ->latest()
            ->paginate(6)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'term' => $term,
                'total' => $articles->total(),
                'galleries' => [
                    'search-results' => view('public.blog.partials.grid', compact('articles'))->render(),
                ],
            ]);
        }

        return view('public.search-results', compact('articles', 'term'));
    }

    public function article($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('public.blog.article', compact('article'));
    }

    public function caseStudies(Request $request)
    {
        $caseStudies = CaseStudy::with(['project.client', 'project.city', 'service'])
            ->where('is_published', true)
            ->latest()
            ->paginate(6);

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'galleries' => [
                    'case-studies' => view('public.case-studies.partials.grid', compact('caseStudies'))->render(),
                ],
            ]);
        }

        return view('public.case-studies.index', compact('caseStudies'));
    }

    public function caseStudy($slug)
    {
        $caseStudy = CaseStudy::with(['project.client', 'project.city', 'service'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $previousCaseStudy = CaseStudy::where('is_published', true)
            ->where('id', '<', $caseStudy->id)
            ->latest('id')
            ->first();

        $nextCaseStudy = CaseStudy::where('is_published', true)
            ->where('id', '>', $caseStudy->id)
            ->oldest('id')
            ->first();

        return view('public.case-studies.show', compact('caseStudy', 'previousCaseStudy', 'nextCaseStudy'));
    }

    public function contactUs()
    {
        $services = Service::orderBy('name')->get();
        $faqCategories = $this->faqCategories(['general']);
        return view('public.enquiry.contact_us', compact('services', 'faqCategories'));
    }

    public function storeLead(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'service' => 'nullable|string|max:255',
            'channel' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
            'others' => 'nullable|string|max:255',
        ]);

        $message = $validated['message'];
        if (!empty($validated['others'])) {
            $message .= "\n\nOther details: " . $validated['others'];
        }

        \App\Models\Lead\Lead::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'service_requested' => $validated['service'] ?? null,
            'channel' => $validated['channel'] ?? null,
            'message' => $message,
            'status' => 'New',
        ]);

        $recipient = env('CONTACT_FORM_RECIPIENT', config('mail.from.address'));

        try {
            Mail::to($recipient)->send(new ContactInquiryMail([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'] ?? null,
                'company_name' => $validated['company_name'] ?? null,
                'job_title' => $validated['job_title'] ?? null,
                'service' => $validated['service'] ?? null,
                'channel' => $validated['channel'] ?? null,
                'message' => $message,
                'others' => $validated['others'] ?? null,
            ]));
        } catch (\Throwable $e) {
            \Log::warning('Contact form email could not be sent.', [
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Thank you for contacting us! We will get back to you shortly.');
    }

    public function careers()
    {
        $faqCategories = $this->faqCategories(['careers']);
        return view('public.enquiry.careers', compact('faqCategories'));
    }

    public function gallery(Request $request)
    {
        $awards = Recognition::latest()->paginate(6, ['*'], 'awards_page')->withQueryString();
        $our_excellence = Award::latest()->paginate(6, ['*'], 'excellence_page')->withQueryString();

        $sites_visits = GalleryItem::where('event_type', 'Site Visits & Field Operations')->latest()->paginate(6, ['*'], 'visits_page')->withQueryString();
        $conferences = GalleryItem::where('event_type', 'BGT Executives at Conferences')->latest()->paginate(6, ['*'], 'conferences_page')->withQueryString();
        $base_visits = GalleryItem::where('event_type', 'BGT Base Visit Highlights')->latest()->paginate(6, ['*'], 'base_visits_page')->withQueryString();
        $hand_shakes = GalleryItem::where('event_type', 'Celebrating Distinction')->latest()->paginate(6, ['*'], 'distinction_page')->withQueryString();

        if ($request->ajax()) {
            $galleries = [];
            foreach ([
                'excellence' => $our_excellence,
                'awards' => $awards,
                'visits' => $sites_visits,
                'conferences' => $conferences,
                'base_visits' => $base_visits,
                'distinction' => $hand_shakes,
            ] as $category => $paginator) {
                $galleries[$category] = view('public.gallery.partials.items-pagination', [
                    'bgtItems' => $paginator,
                    'bgtPaginator' => $paginator,
                    'bgtCategory' => $category,
                ])->render();
            }

            return response()->json(['ok' => true, 'galleries' => $galleries]);
        }

        return view('public.gallery.gallery', compact(
            'awards', 'our_excellence', 'sites_visits', 'conferences', 'base_visits', 'hand_shakes'
        ));
    }

    public function project($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        return view('public.project.project', compact('project'));
    }

    public function service(Request $request, $slug)
    {
        $service = Service::with('processes')->where('slug', $slug)->firstOrFail();
        $service_processes = $service->processes;
        $recognitions = Recognition::latest()->paginate(6, ['*'], 'recognition_page')->withQueryString();
        $sites_visits = GalleryItem::where('event_type', 'Site Visits & Field Operations')->latest()->paginate(6, ['*'], 'site_visits_page')->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'galleries' => [
                    'service-recognitions' => view('public.service.partials.galleries', ['bgtActive' => 'recognitions', 'recognitions' => $recognitions])->render(),
                    'service-sites' => view('public.service.partials.galleries', ['bgtActive' => 'sites', 'sites_visits' => $sites_visits])->render(),
                ],
            ]);
        }

        return view('public.service.service', compact('service', 'service_processes', 'recognitions', 'sites_visits'));
    }

    public function products(Request $request)
    {
        $services = Service::latest()->paginate(8);
        $faqCategories = $this->faqCategories(['our-services']);

        if ($request->ajax()) {
            return response()->json([
                'ok' => true,
                'galleries' => [
                    'products' => view('public.service.partials.products-grid', compact('services'))->render(),
                ],
            ]);
        }

        return view('public.service.products', compact('services', 'faqCategories'));
    }

    public function awardShow(Award $award)
    {
        $awards = Award::latest()->take(4)->get();
        return view('public.award.show', compact('award', 'awards'));
    }

    private function faqCategories(array $slugs)
    {
        return FaqCategory::with('questions')
            ->whereIn('slug', $slugs)
            ->orderBy('id')
            ->get();
    }
}
