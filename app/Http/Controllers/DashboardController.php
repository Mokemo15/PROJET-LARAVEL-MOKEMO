<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    // Dashboard home
    public function index()
    {
        $stats = [
            'posts'      => Post::count(),
            'published'  => Post::published()->count(),
            'categories' => Category::count(),
            'comments'   => Comment::count(),
            'users'      => User::count(),
        ];

        $recentPosts = Post::with(['user', 'category', 'comments'])
            ->latest()
            ->take(5)
            ->get();

        $recentComments = Comment::with(['user', 'post'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentPosts', 'recentComments'));
    }

    // Articles CRUD
    public function articles(Request $request)
    {
        $query = Post::with(['user', 'category', 'comments']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            $request->status === 'published'
                ? $query->published()
                : $query->whereNull('published_at');
        }

        $posts = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('dashboard.articles', compact('posts', 'categories'));
    }

    public function storePost(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'published_at'=> 'nullable|date',
        ]);

        $data['slug']    = Str::slug($data['title']) . '-' . uniqid();
        $data['user_id'] = auth()->id();

        Post::create($data);

        return redirect()->route('dashboard.articles')->with('success', 'Article créé avec succès !');
    }

    public function updatePost(Request $request, Post $post)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'published_at'=> 'nullable|date',
        ]);

        $post->update($data);

        return redirect()->route('dashboard.articles')->with('success', 'Article mis à jour !');
    }

    public function destroyPost(Post $post)
    {
        $post->delete();
        return redirect()->route('dashboard.articles')->with('success', 'Article supprimé.');
    }

    // Catégories CRUD
    public function categories()
    {
        $categories = Category::withCount('posts')->latest()->get();
        return view('dashboard.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100|unique:categories,name']);
        $data['slug'] = Str::slug($data['name']);
        Category::create($data);
        return redirect()->route('dashboard.categories')->with('success', 'Catégorie créée !');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate(['name' => 'required|string|max:100|unique:categories,name,' . $category->id]);
        $data['slug'] = Str::slug($data['name']);
        $category->update($data);
        return redirect()->route('dashboard.categories')->with('success', 'Catégorie mise à jour !');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('dashboard.categories')->with('success', 'Catégorie supprimée.');
    }

    // Commentaires
    public function comments(Request $request)
    {
        $query = Comment::with(['user', 'post']);

        if ($request->filled('search')) {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        $comments = $query->latest()->paginate(20)->withQueryString();
        $stats = [
            'total' => Comment::count(),
        ];

        return view('dashboard.comments', compact('comments', 'stats'));
    }

    public function destroyComment(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('dashboard.comments')->with('success', 'Commentaire supprimé.');
    }

    // Utilisateurs
    public function users(Request $request)
    {
        $query = User::withCount(['posts', 'comments']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('dashboard.users', compact('users'));
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('dashboard.users')->with('success', 'Utilisateur supprimé.');
    }
}
