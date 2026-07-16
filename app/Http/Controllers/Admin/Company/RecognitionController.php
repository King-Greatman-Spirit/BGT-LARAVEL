<?php

namespace App\Http\Controllers\Admin\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Company\StoreRecognitionRequest;
use App\Models\Company\Recognition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RecognitionController extends Controller
{
    public function index(): View
    {
        $recognitions = Recognition::latest()->paginate(10);

        return view('admin.company.recognitions.index', compact('recognitions'));
    }

    public function create(): View
    {
        return view('admin.company.recognitions.create');
    }

    public function store(StoreRecognitionRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('recognitions', 'public');
            }

            Recognition::create($data);

            return redirect()->route('admin.company.recognitions.index')
                ->with('success', 'Recognition created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Recognition $recognition): View
    {
        return view('admin.company.recognitions.edit', compact('recognition'));
    }

    public function update(StoreRecognitionRequest $request, Recognition $recognition): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($recognition->image) {
                    Storage::disk('public')->delete($recognition->image);
                }
                $data['image'] = $request->file('image')->store('recognitions', 'public');
            }

            $recognition->update($data);

            return redirect()->route('admin.company.recognitions.index')
                ->with('success', 'Recognition updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Recognition $recognition): RedirectResponse
    {
        if ($recognition->image) {
            Storage::disk('public')->delete($recognition->image);
        }

        $recognition->delete();

        return redirect()->route('admin.company.recognitions.index')
            ->with('success', 'Recognition deleted successfully.');
    }
}
