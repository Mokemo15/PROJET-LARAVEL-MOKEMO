<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Page d'accueil
    public function index()
    {
        $posts = Post::with(['user', 'category', 'comments'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();

        $categories = Category::withCount(['posts' => fn($q) => $q->published()])->get();

        $featuredPost = $posts->first();
        $recentPosts = $posts->skip(1);

        $stats = [
            'posts'      => Post::published()->count(),
            'categories' => $categories->count(),
            'comments'   => Comment::count(),
        ];

        return view('posts.index', compact('posts', 'categories', 'featuredPost', 'recentPosts', 'stats'));
    }

    // Liste de tous les articles
    public function articles(Request $request)
    {
        $query = Post::with(['user', 'category', 'comments'])->published();

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        $sort = $request->get('sort', 'recent');
        match ($sort) {
            'oldest'   => $query->oldest('published_at'),
            'comments' => $query->withCount('comments')->orderByDesc('comments_count'),
            default    => $query->latest('published_at'),
        };

        $posts = $query->paginate(10)->withQueryString();
        $categories = Category::withCount(['posts' => fn($q) => $q->published()])->get();
        $totalPosts = Post::published()->count();

        return view('posts.articles', compact('posts', 'categories', 'totalPosts', 'sort'));
    }

    // Détail d'un article
    public function show(Post $post)
    {
        if (!$post->isPublished()) {
            abort(404);
        }

        $post->load(['user', 'category', 'comments.user']);

        $relatedPosts = Post::with(['user', 'category'])
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $categories = Category::withCount(['posts' => fn($q) => $q->published()])->get();

        return view('posts.show', compact('post', 'relatedPosts', 'categories'));
    }

    // Liste des catégories publiques
    public function categories()
    {
        $categories = Category::with(['posts' => function ($q) {
            $q->published()->with(['user', 'comments'])->latest('published_at')->take(5);
        }])->withCount(['posts' => fn($q) => $q->published()])->get();

        return view('posts.categories', compact('categories'));
    }

    // À propos
    public function about()
    {
        return view('posts.about');
    }
}
