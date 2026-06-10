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
        $articles = Article::with('author')->withCount('paragraphs')->latest()->paginate(10);

        return view('admin.cms.blog.index', compact('articles'));
    }

    public function create(): View
    {
        $authors = Author::pluck('name', 'id');

        return view('admin.cms.blog.create', compact('authors'));
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blog', 'public');
        }

        $article = Article::create($data);

        if ($request->has('paragraphs')) {
            foreach ($request->input('paragraphs') as $index => $paraData) {
                $article->paragraphs()->create([
                    'paragraph_content' => $paraData['paragraph_content'],
                    'order' => $paraData['order'] ?? $index,
                ]);
            }
        }

        return redirect()->route('admin.cms.blog.edit', $article)
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(Article $post): View
    {
        $post->load('paragraphs');
        $authors = Author::pluck('name', 'id');

        return view('admin.cms.blog.edit', compact('post', 'authors'));
    }

    public function update(StoreArticleRequest $request, Article $post): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('blog', 'public');
        }

        $post->update($data);

        $keptIds = [];

        if ($request->has('paragraphs')) {
            foreach ($request->input('paragraphs') as $index => $paraData) {
                if (!empty($paraData['id'])) {
                    $existing = $post->paragraphs()->find($paraData['id']);
                    if ($existing) {
                        $existing->update([
                            'paragraph_content' => $paraData['paragraph_content'],
                            'order' => $paraData['order'] ?? $index,
                        ]);
                        $keptIds[] = $existing->id;
                        continue;
                    }
                }

                $new = $post->paragraphs()->create([
                    'paragraph_content' => $paraData['paragraph_content'],
                    'order' => $paraData['order'] ?? $index,
                ]);
                $keptIds[] = $new->id;
            }
        }

        $post->paragraphs()->whereNotIn('id', $keptIds)->delete();

        return redirect()->route('admin.cms.blog.edit', $post)
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Article $post): RedirectResponse
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->paragraphs()->delete();
        $post->delete();

        return redirect()->route('admin.cms.blog.index')
            ->with('success', 'Blog post deleted successfully.');
    }
}
