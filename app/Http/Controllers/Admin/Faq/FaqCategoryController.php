<?php

namespace App\Http\Controllers\Admin\Faq;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Faq\StoreFaqCategoryRequest;
use App\Models\Faq\FaqCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FaqCategoryController extends Controller
{
    public function index(): View
    {
        $categories = FaqCategory::with('questions')->orderBy('id')->get();

        return view('admin.faq.index', compact('categories'));
    }

    public function store(StoreFaqCategoryRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

            FaqCategory::create($data);

            return redirect()->route('admin.faq.index')
                ->with('success', 'FAQ category created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function update(StoreFaqCategoryRequest $request, FaqCategory $faqCategory): RedirectResponse
    {
        try {

            $data = $request->validated();

            $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

            $faqCategory->update($data);

            return redirect()->route('admin.faq.index')
                ->with('success', 'FAQ category updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(FaqCategory $faqCategory): RedirectResponse
    {
        $faqCategory->questions()->delete();
        $faqCategory->delete();

        return redirect()->route('admin.faq.index')
            ->with('success', 'FAQ category and its questions deleted successfully.');
    }
}
