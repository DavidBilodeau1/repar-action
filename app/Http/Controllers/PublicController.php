<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ReparAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    /**
     * Display upcoming events
     */
    public function index()
    {
        $upcomingEvents = ReparAction::upcoming()->get();

        return view('public.index', compact('upcomingEvents'));
    }

    /**
     * Show the item submission form
     */
    public function create()
    {
        $categories = Category::all();

        return view('public.submit', compact('categories'));
    }

    /**
     * Store a submitted item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email|max:255',
            'client_phone' => 'nullable|string|max:20',
            'photos.*' => 'nullable|image|max:5120', // 5MB max per image
        ]);

        // Handle photo uploads
        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('items', 'public');
                $photos[] = $path;
            }
        }

        $validated['photos'] = $photos;
        $validated['status'] = 'pending';
        $validated['is_approved'] = false;

        Item::create($validated);

        return redirect()->route('public.index')
            ->with('success', __('app.item_submitted'));
    }
}
