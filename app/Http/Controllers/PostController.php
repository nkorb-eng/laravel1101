<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    // READ POSTS
    public function index()
    {
        $posts = Post::latest()->get();

        return view('posts.index', compact('posts'));
    }

    // CREATE POST
    public function store(Request $request)
    {
        if (!session('userid')) {
            return redirect('/signup');
        }

        Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => session('userid')
        ]);

        return redirect('/posts');
    }

    // UPDATE POST
    public function update(Request $request, int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return redirect('/posts');
        }

        $post->update([
            'title' => $request->title,
            'body' => $request->body
        ]);

        return redirect('/posts');
    }

    // DELETE POST
    public function destroy(int $id)
    {
        $post = Post::find($id);

        if ($post) {
            $post->delete();
        }

        return redirect('/posts');
    }
}