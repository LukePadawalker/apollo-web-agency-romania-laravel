<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Message;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function blog(Request $request)
    {
        $query = Post::with('category')->latest();

        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $posts = $query->paginate(9);
        $categories = Category::all();
        $featuredPosts = Post::where('is_featured', true)->take(3)->get();

        return view('blog.index', compact('posts', 'categories', 'featuredPosts'));
    }

    public function post(Post $post)
    {
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    public function portfolio()
    {
        $projects = Project::latest()->get();
        return view('portfolio', compact('projects'));
    }

    public function project(Project $project)
    {
        $relatedProjects = Project::where('id', '!=', $project->id)
            ->take(3)
            ->get();

        return view('portfolio.show', compact('project', 'relatedProjects'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Message::create($validated);

        return back()->with('success', 'Mesajul a fost trimis cu succes!');
    }
}
