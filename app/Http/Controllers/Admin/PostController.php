<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $items = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('items'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Add your validation rules here based on fillable
        ]);

        Post::create($request->only(['title', 'slug', 'excerpt', 'content', 'image', 'published_at']));

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $posts)
    {
        // Fix for resource route parameter binding if it differs from model name convention
        $item = $posts; 
        return view('admin.posts.edit', compact('item'));
    }

    public function update(Request $request, Post $id)
    {
        // $id might be the model instance if route model binding is working standardly
        // But for resource routes, it's often easiest to just use findOrFail if binding is tricky dynamically
        $item = $id;
        
        $item->update($request->only(['title', 'slug', 'excerpt', 'content', 'image', 'published_at']));

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $id)
    {
        $id->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }
}