<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $articles = Article::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.article.index', compact('articles', 'search'));
    }

    public function create(MediaLibraryService $media): View
    {
        return view('admin.article.create', [
            'article' => new Article,
            'mediaImages' => $media->images(),
        ]);
    }

    public function show(Article $article): View
    {
        return view('admin.article.show', compact('article'));
    }

    public function edit(Article $article, MediaLibraryService $media): View
    {
        return view('admin.article.edit', [
            'article' => $article,
            'mediaImages' => $media->images(),
        ]);
    }

    public function store(Request $request, MediaLibraryService $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('articles', 'slug')],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);
        $data['image'] = $media->validatePath($data['image'] ?? null, 'image');

        Article::query()->create($data);

        return to_route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function update(Request $request, Article $article, MediaLibraryService $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('articles', 'slug')->ignore($article)],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);
        $previousImage = $article->image;
        $data['image'] = $media->validatePath($data['image'] ?? null, 'image');

        $article->update($data);
        $media->deleteUnmanagedIfUnreferenced($previousImage);

        return to_route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article, MediaLibraryService $media): RedirectResponse
    {
        $image = $article->image;
        $article->delete();
        $media->deleteUnmanagedIfUnreferenced($image);

        return to_route('admin.articles.index')->with('success', 'Article deleted successfully.');
    }
}
