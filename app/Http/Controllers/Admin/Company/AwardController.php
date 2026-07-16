<?php

namespace App\Http\Controllers\Admin\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Company\StoreAwardRequest;
use App\Models\Company\Award;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AwardController extends Controller
{
    public function index(): View
    {
        $awards = Award::latest()->paginate(10);

        return view('admin.company.awards.index', compact('awards'));
    }

    public function create(): View
    {
        return view('admin.company.awards.create');
    }

    public function store(StoreAwardRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('awards', 'public');
            }

            Award::create($data);

            return redirect()->route('admin.company.awards.index')
                ->with('success', 'Award created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Award $award): View
    {
        return view('admin.company.awards.edit', compact('award'));
    }

    public function update(StoreAwardRequest $request, Award $award): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($award->image) {
                    Storage::disk('public')->delete($award->image);
                }
                $data['image'] = $request->file('image')->store('awards', 'public');
            }

            $award->update($data);

            return redirect()->route('admin.company.awards.index')
                ->with('success', 'Award updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Award $award): RedirectResponse
    {
        if ($award->image) {
            Storage::disk('public')->delete($award->image);
        }

        $award->delete();

        return redirect()->route('admin.company.awards.index')
            ->with('success', 'Award deleted successfully.');
    }
}
