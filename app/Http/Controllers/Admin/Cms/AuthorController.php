<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Cms\StoreAuthorRequest;
use App\Models\Cms\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::withCount('articles')->latest()->paginate(10);

        return view('admin.cms.authors.index', compact('authors'));
    }

    public function create(): View
    {
        $users = \App\Models\User::pluck('email', 'id');

        return view('admin.cms.authors.create', compact('users'));
    }

    public function store(StoreAuthorRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('authors', 'public');
            }

            Author::create($data);

            return redirect()->route('admin.cms.authors.index')
                ->with('success', 'Author created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Author $author): View
    {
        $users = \App\Models\User::pluck('email', 'id');

        return view('admin.cms.authors.edit', compact('author', 'users'));
    }

    public function update(StoreAuthorRequest $request, Author $author): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($author->image) {
                    Storage::disk('public')->delete($author->image);
                }
                $data['image'] = $request->file('image')->store('authors', 'public');
            }

            $author->update($data);

            return redirect()->route('admin.cms.authors.index')
                ->with('success', 'Author updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Author $author): RedirectResponse
    {
        if ($author->image) {
            Storage::disk('public')->delete($author->image);
        }

        $author->delete();

        return redirect()->route('admin.cms.authors.index')
            ->with('success', 'Author deleted successfully.');
    }
}
