<?php

namespace App\Http\Controllers\Admin\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Project\StoreTestimonialRequest;
use App\Models\Project\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::with('project')->latest()->paginate(10);

        return view('admin.projects.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        $projects = \App\Models\Project\Project::pluck('title', 'id');

        return view('admin.projects.testimonials.create', compact('projects'));
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('testimonials', 'public');
            }

            Testimonial::create($data);

            return redirect()->route('admin.projects.testimonials.index')
                ->with('success', 'Testimonial created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Testimonial $testimonial): View
    {
        $projects = \App\Models\Project\Project::pluck('title', 'id');

        return view('admin.projects.testimonials.edit', compact('testimonial', 'projects'));
    }

    public function update(StoreTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($testimonial->image) {
                    Storage::disk('public')->delete($testimonial->image);
                }
                $data['image'] = $request->file('image')->store('testimonials', 'public');
            }

            $testimonial->update($data);

            return redirect()->route('admin.projects.testimonials.index')
                ->with('success', 'Testimonial updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        if ($testimonial->image) {
            Storage::disk('public')->delete($testimonial->image);
        }

        $testimonial->delete();

        return redirect()->route('admin.projects.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }
}
