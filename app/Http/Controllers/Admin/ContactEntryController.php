<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEntry;
use Illuminate\Http\Request;

class ContactEntryController extends Controller
{
    public function index()
    {
        $items = ContactEntry::latest()->paginate(10);
        return view('admin.contact-entries.index', compact('items'));
    }

    public function create()
    {
        return view('admin.contact-entries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Add your validation rules here based on fillable
        ]);

        ContactEntry::create($request->only(['name', 'email', 'message']));

        return redirect()->route('admin.contact-entries.index')->with('success', 'ContactEntry created successfully.');
    }

    public function edit(ContactEntry $contact-entries)
    {
        // Fix for resource route parameter binding if it differs from model name convention
        $item = $contact-entries;
        return view('admin.contact-entries.edit', compact('item'));
    }

    public function update(Request $request, ContactEntry $id)
    {
        // $id might be the model instance if route model binding is working standardly
        // But for resource routes, it's often easiest to just use findOrFail if binding is tricky dynamically
        $item = $id;

        $item->update($request->only(['name', 'email', 'message']));

        return redirect()->route('admin.contact-entries.index')->with('success', 'ContactEntry updated successfully.');
    }

    public function destroy(ContactEntry $id)
    {
        $id->delete();
        return redirect()->route('admin.contact-entries.index')->with('success', 'ContactEntry deleted successfully.');
    }
}
