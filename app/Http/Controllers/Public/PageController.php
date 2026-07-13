<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Project\Project;
use App\Models\Project\Client;
use App\Models\Project\Partner;
use App\Models\Project\Testimonial;
use App\Models\Company\Award;
use App\Models\Company\Recognition;
use App\Models\Cms\Article;
use App\Models\Gallery\GalleryItem;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::latest()->take(6)->get();
        $projects = Project::latest()->take(6)->get();
        $clients = Client::latest()->get();
        $partners = Partner::latest()->get();
        $testimonials = Testimonial::latest()->get();
        $awards = Award::latest()->get();
        $recognitions = Recognition::latest()->get();
        $articles = Article::latest()->take(3)->get();
        
        return view('public.home', compact(
            'services', 'projects', 'clients', 'partners', 
            'testimonials', 'awards', 'recognitions', 'articles'
        ));
    }

    public function aboutUs()
    {
        $awards = Award::latest()->get();
        $recognitions = Recognition::latest()->get();
        return view('public.company.about_us', compact('awards', 'recognitions'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::latest()->paginate(9);
        $awards = Award::latest()->get();
        $partners = Partner::latest()->get();
        $recognitions = Recognition::latest()->get();
        $clients = Client::latest()->get();

        return view('public.testimonial.testimonials', compact('testimonials', 'awards', 'partners', 'recognitions', 'clients'));
    }

    public function blog()
    {
        $articles = Article::latest()->paginate(10);
        return view('public.blog.blog', compact('articles'));
    }

    public function article($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('public.blog.article', compact('article'));
    }

    public function contactUs()
    {
        return view('public.enquiry.contact_us');
    }

    public function careers()
    {
        return view('public.enquiry.careers');
    }

    public function gallery()
    {
        $recognitions = GalleryItem::where('event_type', 'Industry Awards & Recognitions')->latest()->get();
        $awards = GalleryItem::where('event_type', 'Celebrating Our Excellence')->latest()->get();
        
        $sites_visits = GalleryItem::where('event_type', 'Site Visits & Field Operations')->latest()->get();
        $conferences = GalleryItem::where('event_type', 'BGT Executives at Conferences')->latest()->get();
        $base_visits = GalleryItem::where('event_type', 'BGT Base Visit Highlights')->latest()->get();
        $hand_shakes = GalleryItem::where('event_type', 'Celebrating Distinction')->latest()->get();

        return view('public.gallery.gallery', compact(
            'recognitions', 'awards', 'sites_visits', 'conferences', 'base_visits', 'hand_shakes'
        ));
    }

    public function project($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        return view('public.project.project', compact('project'));
    }

    public function service($slug)
    {
        $service = Service::with('processes')->where('slug', $slug)->firstOrFail();
        $service_processes = $service->processes;
        $recognitions = Recognition::latest()->get();
        $sites_visits = GalleryItem::where('event_type', 'site-visit')->latest()->get();

        return view('public.service.service', compact('service', 'service_processes', 'recognitions', 'sites_visits'));
    }

    public function products()
    {
        $services = Service::latest()->get();
        return view('public.service.products', compact('services'));
    }
}
