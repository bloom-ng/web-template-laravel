<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactEntry;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        ContactEntry::create($validated);

        return back()->with('success', 'Thank you for your message. We will be in touch shortly!');
    }
}
