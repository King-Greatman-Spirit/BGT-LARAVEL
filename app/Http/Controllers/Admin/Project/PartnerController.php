<?php

namespace App\Http\Controllers\Admin\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Project\StorePartnerRequest;
use App\Models\Project\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::latest()->paginate(10);

        return view('admin.projects.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.projects.partners.create');
    }

    public function store(StorePartnerRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('partners', 'public');
            }

            Partner::create($data);

            return redirect()->route('admin.projects.partners.index')
                ->with('success', 'Partner created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Partner $partner): View
    {
        return view('admin.projects.partners.edit', compact('partner'));
    }

    public function update(StorePartnerRequest $request, Partner $partner): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('logo')) {
                if ($partner->logo) {
                    Storage::disk('public')->delete($partner->logo);
                }
                $data['logo'] = $request->file('logo')->store('partners', 'public');
            }

            $partner->update($data);

            return redirect()->route('admin.projects.partners.index')
                ->with('success', 'Partner updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.projects.partners.index')
            ->with('success', 'Partner deleted successfully.');
    }
}
