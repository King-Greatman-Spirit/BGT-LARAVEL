<?php

namespace App\Http\Controllers\Admin\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Project\StoreProjectRequest;
use App\Models\Geography\City;
use App\Models\Geography\Country;
use App\Models\Project\Client;
use App\Models\Project\Project;
use App\Models\Project\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::with('client', 'city.state.country')->latest()->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        $clients = Client::pluck('name', 'id');
        $countries = Country::with('states.cities')->get();

        return view('admin.projects.create', compact('clients', 'countries'));
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            $project = Project::create($data);

            if ($request->hasFile('images')) {
                $featuredIndex = $request->input('featured_image_index');

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('projects', 'public');

                    $project->images()->create([
                        'image' => $path,
                        'is_feature' => $index === (int) $featuredIndex,
                    ]);
                }
            }

            return redirect()->route('admin.projects.edit', $project)
                ->with('success', 'Project created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Project $project): View
    {
        $project->load('images', 'client', 'city.state.country');

        $clients = Client::pluck('name', 'id');
        $countries = Country::with('states.cities')->get();

        return view('admin.projects.edit', compact('project', 'clients', 'countries'));
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        try {

            $data = $request->validated();

            $project->update($data);

            if ($request->hasFile('images')) {
                $featuredIndex = $request->input('featured_image_index');

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('projects', 'public');

                    $project->images()->create([
                        'image' => $path,
                        'is_feature' => $index === (int) $featuredIndex,
                    ]);
                }
            }

            return redirect()->route('admin.projects.edit', $project)
                ->with('success', 'Project updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->images()->delete();
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function destroyImage(Request $request, ProjectImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Project image deleted successfully.');
    }
}
