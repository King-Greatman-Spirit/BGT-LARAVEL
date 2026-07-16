<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Cms\StoreArticleRequest;
use App\Models\Cms\Article;
use App\Models\Cms\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with('author')->latest()->paginate(10);

        return view('admin.cms.blog.index', compact('articles'));
    }

    public function create(): View
    {
        $authors = Author::pluck('name', 'id');

        return view('admin.cms.blog.create', compact('authors'));
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('blog', 'public');
            }

            if (isset($data['content'])) {
                $data['content'] = clean($data['content']);
            }

            $article = Article::create($data);

            return redirect()->route('admin.cms.blog.edit', $article)
                ->with('success', 'Blog post created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Article $post): View
    {
        $authors = Author::pluck('name', 'id');

        return view('admin.cms.blog.edit', compact('post', 'authors'));
    }

    public function update(StoreArticleRequest $request, Article $post): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($post->image) {
                    Storage::disk('public')->delete($post->image);
                }
                $data['image'] = $request->file('image')->store('blog', 'public');
            }

            if (isset($data['content'])) {
                $data['content'] = clean($data['content']);
            }

            $post->update($data);

            return redirect()->route('admin.cms.blog.edit', $post)
                ->with('success', 'Blog post updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Article $post): RedirectResponse
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.cms.blog.index')
            ->with('success', 'Blog post deleted successfully.');
    }
}
