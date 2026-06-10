<?php

namespace App\Http\Controllers\Admin\Faq;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Faq\StoreFaqQuestionRequest;
use App\Models\Faq\FaqQuestion;
use Illuminate\Http\RedirectResponse;

class FaqQuestionController extends Controller
{
    public function store(StoreFaqQuestionRequest $request): RedirectResponse
    {
        $maxOrder = FaqQuestion::where('category_id', $request->category_id)->max('order');

        FaqQuestion::create([
            'category_id' => $request->category_id,
            'question' => $request->question,
            'answer' => $request->answer,
            'order' => ($maxOrder ?? 0) + 1,
        ]);

        return redirect()->route('admin.faq.index')
            ->with('success', 'FAQ question created successfully.');
    }

    public function update(StoreFaqQuestionRequest $request, FaqQuestion $faqQuestion): RedirectResponse
    {
        $faqQuestion->update($request->validated());

        return redirect()->route('admin.faq.index')
            ->with('success', 'FAQ question updated successfully.');
    }

    public function destroy(FaqQuestion $faqQuestion): RedirectResponse
    {
        $faqQuestion->delete();

        return redirect()->route('admin.faq.index')
            ->with('success', 'FAQ question deleted successfully.');
    }
}
