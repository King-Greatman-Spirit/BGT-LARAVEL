<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Cms\StoreCaseStudyRequest;
use App\Models\Cms\CaseStudy;
use App\Models\Project\Project;
use App\Models\Service\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(): View
    {
        $caseStudies = CaseStudy::with(['project.client', 'service'])->latest()->get();

        return view('admin.cms.case-studies.index', compact('caseStudies'));
    }

    public function create(): View
    {
        $projects = Project::pluck('title', 'id');
        $services = Service::pluck('name', 'id');

        return view('admin.cms.case-studies.create', compact('projects', 'services'));
    }

    public function store(StoreCaseStudyRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('case-studies', 'r2');
            }

            if (isset($data['content'])) {
                $data['content'] = clean($data['content']);
            }

            $caseStudy = CaseStudy::create($data);

            return redirect()->route('admin.cms.case-studies.edit', $caseStudy)
                ->with('success', 'Case study created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(CaseStudy $caseStudy): View
    {
        $projects = Project::pluck('title', 'id');
        $services = Service::pluck('name', 'id');

        return view('admin.cms.case-studies.edit', compact('caseStudy', 'projects', 'services'));
    }

    public function update(StoreCaseStudyRequest $request, CaseStudy $caseStudy): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('cover_image')) {
                if ($caseStudy->cover_image) {
                    Storage::disk('r2')->delete($caseStudy->cover_image);
                }
                $data['cover_image'] = $request->file('cover_image')->store('case-studies', 'r2');
            }

            if (isset($data['content'])) {
                $data['content'] = clean($data['content']);
            }

            $caseStudy->update($data);

            return redirect()->route('admin.cms.case-studies.edit', $caseStudy)
                ->with('success', 'Case study updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(CaseStudy $caseStudy): RedirectResponse
    {
        if ($caseStudy->cover_image) {
            Storage::disk('r2')->delete($caseStudy->cover_image);
        }
        $caseStudy->delete();

        return redirect()->route('admin.cms.case-studies.index')
            ->with('success', 'Case study deleted successfully.');
    }
}
